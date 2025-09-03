<?php

namespace App\Http\Controllers;

use Symfony\Component\Process\Process;
use Symfony\Component\Process\Exception\ProcessFailedException;
use App\EtlProcesosCargaProyecciones;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EtlProcesosCargaProyeccionesController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        if (request()->ajax()) {
            if (!empty($request->year_picker)) {
                $anio = $request->year_picker;

                $data = DB::select("Select
                concat(year(tbl_master_fechas.fmes),'-',month(tbl_master_fechas.fmes)) as procesar,
                date_format(tbl_master_fechas.fmes, '%m-%Y') As fecha,
                (select error from bd_trafico.proyecciones_log_ejecucion_carga where id = max(log_ejecucion_carga.id)) as error,
                Max(log_ejecucion_carga.fecha_ejecucion) As fecha_ejecucion,
                ifnull((select estado from bd_trafico.proyecciones_log_ejecucion_carga where id = max(log_ejecucion_carga.id)), 'NO CARGADO') as estado
                From
                        (Select Distinct
                        bd_trafico.proyecciones_master_date.anio,
                        bd_trafico.proyecciones_master_date.fmes
                        From
                        bd_trafico.proyecciones_master_date) As tbl_master_fechas Left Join bd_trafico.proyecciones_log_ejecucion_carga log_ejecucion_carga On
                        log_ejecucion_carga.fecha = tbl_master_fechas.fmes
                Where
                        tbl_master_fechas.anio = $anio
                Group By
                    tbl_master_fechas.fmes");
            } else {

                $anio = date('Y');

                $data = DB::select("Select
                concat(year(tbl_master_fechas.fmes),'-',month(tbl_master_fechas.fmes)) as procesar,
                date_format(tbl_master_fechas.fmes, '%m-%Y') As fecha,
                (select error from bd_trafico.proyecciones_log_ejecucion_carga where id = max(log_ejecucion_carga.id)) as error,
                Max(log_ejecucion_carga.fecha_ejecucion) As fecha_ejecucion,
                ifnull((select estado from bd_trafico.proyecciones_log_ejecucion_carga where id = max(log_ejecucion_carga.id)), 'NO CARGADO') as estado
                From
                        (Select Distinct
                        bd_trafico.proyecciones_master_date.anio,
                        bd_trafico.proyecciones_master_date.fmes
                        From
                        bd_trafico.proyecciones_master_date) As tbl_master_fechas Left Join bd_trafico.proyecciones_log_ejecucion_carga log_ejecucion_carga On
                        log_ejecucion_carga.fecha = tbl_master_fechas.fmes
                Where
                        tbl_master_fechas.anio = $anio
                Group By
                    tbl_master_fechas.fmes");
            }
            return datatables()->of($data)->make(true);
        }

        $tipos_proyecciones = DB::table('bd_trafico.proyecciones_tipo')
            ->select('id', 'nombre')
            ->distinct()
            ->get();


        return view('ejecucionproyecciones.index', compact('tipos_proyecciones'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\EtlProcesosCargaProyecciones  $etlProcesosCargaProyecciones
     * @return \Illuminate\Http\Response
     */
    public function show(EtlProcesosCargaProyecciones $etlProcesosCargaProyecciones)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\EtlProcesosCargaProyecciones  $etlProcesosCargaProyecciones
     * @return \Illuminate\Http\Response
     */
    public function edit(EtlProcesosCargaProyecciones $etlProcesosCargaProyecciones)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\EtlProcesosCargaProyecciones  $etlProcesosCargaProyecciones
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
        $datos = $request->except('_token');

        $process = null;

        if ($request->hasFile('file_ruta_origen')) {

            $pathUrl = $request->file('file_ruta_origen')->storeAs('uploads', $request->file('file_ruta_origen')->getClientOriginalName());
            $file_ruta_origen = "C:/laragon/www/sac-procesos/storage/app/" .  $pathUrl;

            $process = new Process(["C:/Users/renat/AppData/Local/Programs/Python/Python38-32/python.exe", "C:/Users/renat/OneDrive/Documentos/Proyecto ETL/py_proyeciones_app/App.py", "$request->month_picker_procesar", "$file_ruta_origen"]);
        }

        $process->setTimeout(3600);
        $process->run();



        // executes after the command finishes
        if (!$process->isSuccessful()) {
            throw new ProcessFailedException($process);
        } else {


            $notificacion_tipo = DB::table('bd_etl_procesos.etl_notificacion_tipo')->find($process->getOutput());

            $mes = explode('-', $request->month_picker_procesar)[1];
            $anio = explode('-', $request->month_picker_procesar)[0];

            $datosProceso = new Request();

            $datosProceso->request->add(['mes' => $mes]);
            $datosProceso->request->add(['anio' => $anio]);


            return redirect('ejecucionproyecciones')
                ->with($notificacion_tipo->app_output, $notificacion_tipo->comentario)
                ->with('fecha', $mes . '-' . $anio)
                ->with('anio', $anio);
        }
    }


    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\EtlProcesosCargaProyecciones  $etlProcesosCargaProyecciones
     * @return \Illuminate\Http\Response
     */
    public function destroy(EtlProcesosCargaProyecciones $etlProcesosCargaProyecciones)
    {
        //
    }
}
