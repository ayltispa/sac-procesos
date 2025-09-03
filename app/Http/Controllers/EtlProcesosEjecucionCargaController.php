<?php

namespace App\Http\Controllers;
use Symfony\Component\Process\Process;
use Symfony\Component\Process\Exception\ProcessFailedException;
use App\etl_procesos_ejecucion_carga;
use Illuminate\Foundation\Console\NotificationMakeCommand;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class EtlProcesosEjecucionCargaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        if(request()->ajax())
        {
            if(!empty($request->procesos_select))
            {
                $mes = explode('-', $request->month_picker)[0];
                $anio = explode('-', $request->month_picker)[1];
                $archivos_procesos_id = $request->procesos_select;

                            $data = DB::select("Select
                            tbl_procesos.id As id,
                            concat(tbl_procesos.id,'|', tbl_procesos.fecha_archivo ,'|', tbl_procesos.ruta_origen ,'|', tbl_procesos.nombre_archivo) as procesar,
                            tbl_procesos.nombre_archivo As nombre_archivo,
                            tbl_procesos.ruta_origen,
                            date_format(tbl_procesos.fecha_archivo, '%d-%m-%Y') As fecha_archivo,
                            procesos_ejecucion_carga.fecha_ejecucion,
                            procesos_ejecucion_carga.hora_inico,
                            procesos_ejecucion_carga.hora_termino,
                            procesos_ejecucion_carga.notificacion_procesos_ejecucion_carga_id,
                            procesos_ejecucion_carga.comentario,
                            procesos_ejecucion_carga.error_asociado,
                            procesos_ejecucion_carga.estado,
                            procesos_ejecucion_carga.notificacion
                        From
                            ((Select
                                bd_etl_procesos.etl_archivos_proceso.id As id,
                                bd_etl_procesos.etl_archivos_proceso.nombre_archivo As nombre_archivo,
                                bd_etl_procesos.etl_archivos_proceso.ruta_origen,
                                bd_etl_procesos.master_date.fecha As fecha_archivo,
                                bd_etl_procesos.master_date.mes As mes,
                                bd_etl_procesos.master_date.anio As anio
                            From
                                (bd_etl_procesos.master_date Cross Join
                                bd_etl_procesos.etl_archivos_proceso))) tbl_procesos Left Join
                            (Select
                max_procesos_ejecucion_carga.archivos_proceso_id,
                max_procesos_ejecucion_carga.fecha_ejecucion,
                max_procesos_ejecucion_carga.fecha_archivo_proceso,
                bd_etl_procesos.etl_procesos_ejecucion_carga.hora_inico,
                bd_etl_procesos.etl_procesos_ejecucion_carga.hora_termino,
                bd_etl_procesos.etl_procesos_ejecucion_carga.notificacion_procesos_ejecucion_carga_id,
                bd_etl_procesos.etl_notificacion_procesos_ejecucion_carga.comentario,
                bd_etl_procesos.etl_notificacion_procesos_ejecucion_carga.error_asociado,
                bd_etl_procesos.etl_notificacion_tipo.nombre As estado,
                bd_etl_procesos.etl_notificacion_tipo.comentario As notificacion
            From
                (Select
                    bd_etl_procesos.etl_procesos_ejecucion_carga.archivos_proceso_id,
                    Max(bd_etl_procesos.etl_procesos_ejecucion_carga.fecha_ejecucion) As fecha_ejecucion,
                    bd_etl_procesos.etl_procesos_ejecucion_carga.fecha_archivo_proceso,
                    Max(bd_etl_procesos.etl_procesos_ejecucion_carga.id_procesos_ejecucion_carga) As id_procesos_ejecucion_carga
                From
                    bd_etl_procesos.etl_procesos_ejecucion_carga
                Group By
                    bd_etl_procesos.etl_procesos_ejecucion_carga.archivos_proceso_id,
                    bd_etl_procesos.etl_procesos_ejecucion_carga.fecha_archivo_proceso) As max_procesos_ejecucion_carga Inner Join
                bd_etl_procesos.etl_procesos_ejecucion_carga On
                        bd_etl_procesos.etl_procesos_ejecucion_carga.id_procesos_ejecucion_carga =
                        max_procesos_ejecucion_carga.id_procesos_ejecucion_carga Left Join
                bd_etl_procesos.etl_notificacion_procesos_ejecucion_carga On
                        bd_etl_procesos.etl_procesos_ejecucion_carga.notificacion_procesos_ejecucion_carga_id =
                        bd_etl_procesos.etl_notificacion_procesos_ejecucion_carga.id Left Join
                bd_etl_procesos.etl_notificacion_tipo On
                        bd_etl_procesos.etl_notificacion_procesos_ejecucion_carga.notificacion_tipo_id =
                        bd_etl_procesos.etl_notificacion_tipo.id) procesos_ejecucion_carga On
                                    procesos_ejecucion_carga.archivos_proceso_id = tbl_procesos.id
                                    And procesos_ejecucion_carga.fecha_archivo_proceso = tbl_procesos.fecha_archivo
            Where
                tbl_procesos.id = $archivos_procesos_id And
                tbl_procesos.mes = $mes And
                tbl_procesos.anio = $anio
            Group By
                tbl_procesos.id,
                tbl_procesos.nombre_archivo,
                tbl_procesos.ruta_origen,
                tbl_procesos.fecha_archivo,
                procesos_ejecucion_carga.fecha_ejecucion,
                procesos_ejecucion_carga.hora_inico,
                procesos_ejecucion_carga.hora_termino,
                procesos_ejecucion_carga.notificacion_procesos_ejecucion_carga_id,
                procesos_ejecucion_carga.comentario,
                procesos_ejecucion_carga.error_asociado,
                procesos_ejecucion_carga.estado,
                procesos_ejecucion_carga.notificacion,
                tbl_procesos.mes,
                tbl_procesos.anio");
            }
            else
            {

                $mes = date('m');
                $anio = date('Y');

                $data = DB::select("Select
                            tbl_procesos.id As id,
                            concat(tbl_procesos.id,'|', tbl_procesos.fecha_archivo ,'|', tbl_procesos.ruta_origen ,'|', tbl_procesos.nombre_archivo) as procesar,
                            tbl_procesos.nombre_archivo As nombre_archivo,
                            tbl_procesos.ruta_origen,
                            date_format(tbl_procesos.fecha_archivo, '%d-%m-%Y') As fecha_archivo,
                            procesos_ejecucion_carga.fecha_ejecucion,
                            procesos_ejecucion_carga.hora_inico,
                            procesos_ejecucion_carga.hora_termino,
                            procesos_ejecucion_carga.notificacion_procesos_ejecucion_carga_id,
                            procesos_ejecucion_carga.comentario,
                            procesos_ejecucion_carga.error_asociado,
                            procesos_ejecucion_carga.estado,
                            procesos_ejecucion_carga.notificacion
                        From
                            ((Select
                                bd_etl_procesos.etl_archivos_proceso.id As id,
                                bd_etl_procesos.etl_archivos_proceso.nombre_archivo As nombre_archivo,
                                bd_etl_procesos.etl_archivos_proceso.ruta_origen,
                                bd_etl_procesos.master_date.fecha As fecha_archivo,
                                bd_etl_procesos.master_date.mes As mes,
                                bd_etl_procesos.master_date.anio As anio
                            From
                                (bd_etl_procesos.master_date Cross Join
                                bd_etl_procesos.etl_archivos_proceso))) tbl_procesos Left Join
                            (Select
                max_procesos_ejecucion_carga.archivos_proceso_id,
                max_procesos_ejecucion_carga.fecha_ejecucion,
                max_procesos_ejecucion_carga.fecha_archivo_proceso,
                bd_etl_procesos.etl_procesos_ejecucion_carga.hora_inico,
                bd_etl_procesos.etl_procesos_ejecucion_carga.hora_termino,
                bd_etl_procesos.etl_procesos_ejecucion_carga.notificacion_procesos_ejecucion_carga_id,
                bd_etl_procesos.etl_notificacion_procesos_ejecucion_carga.comentario,
                bd_etl_procesos.etl_notificacion_procesos_ejecucion_carga.error_asociado,
                bd_etl_procesos.etl_notificacion_tipo.nombre As estado,
                bd_etl_procesos.etl_notificacion_tipo.comentario As notificacion
            From
                (Select
                    bd_etl_procesos.etl_procesos_ejecucion_carga.archivos_proceso_id,
                    Max(bd_etl_procesos.etl_procesos_ejecucion_carga.fecha_ejecucion) As fecha_ejecucion,
                    bd_etl_procesos.etl_procesos_ejecucion_carga.fecha_archivo_proceso,
                    Max(bd_etl_procesos.etl_procesos_ejecucion_carga.id_procesos_ejecucion_carga) As id_procesos_ejecucion_carga
                From
                    bd_etl_procesos.etl_procesos_ejecucion_carga
                Group By
                    bd_etl_procesos.etl_procesos_ejecucion_carga.archivos_proceso_id,
                    bd_etl_procesos.etl_procesos_ejecucion_carga.fecha_archivo_proceso) As max_procesos_ejecucion_carga Inner Join
                bd_etl_procesos.etl_procesos_ejecucion_carga On
                        bd_etl_procesos.etl_procesos_ejecucion_carga.id_procesos_ejecucion_carga =
                        max_procesos_ejecucion_carga.id_procesos_ejecucion_carga Left Join
                bd_etl_procesos.etl_notificacion_procesos_ejecucion_carga On
                        bd_etl_procesos.etl_procesos_ejecucion_carga.notificacion_procesos_ejecucion_carga_id =
                        bd_etl_procesos.etl_notificacion_procesos_ejecucion_carga.id Left Join
                bd_etl_procesos.etl_notificacion_tipo On
                        bd_etl_procesos.etl_notificacion_procesos_ejecucion_carga.notificacion_tipo_id =
                        bd_etl_procesos.etl_notificacion_tipo.id) procesos_ejecucion_carga On
                                    procesos_ejecucion_carga.archivos_proceso_id = tbl_procesos.id
                                    And procesos_ejecucion_carga.fecha_archivo_proceso = tbl_procesos.fecha_archivo
            Where
                tbl_procesos.id = 22 And
                tbl_procesos.mes = $mes And
                tbl_procesos.anio = $anio
            Group By
                tbl_procesos.id,
                tbl_procesos.nombre_archivo,
                tbl_procesos.ruta_origen,
                tbl_procesos.fecha_archivo,
                procesos_ejecucion_carga.fecha_ejecucion,
                procesos_ejecucion_carga.hora_inico,
                procesos_ejecucion_carga.hora_termino,
                procesos_ejecucion_carga.notificacion_procesos_ejecucion_carga_id,
                procesos_ejecucion_carga.comentario,
                procesos_ejecucion_carga.error_asociado,
                procesos_ejecucion_carga.estado,
                procesos_ejecucion_carga.notificacion,
                tbl_procesos.mes,
                tbl_procesos.anio");
            }
            return datatables()->of($data)->make(true);
        }

        $archivos_proceso = DB::table('etl_archivos_proceso')
                ->select('id','nombre_archivo')
                ->orderBy('nombre_archivo', 'ASC')
                ->get();


            return view('ejecucionprocesos.index', compact('archivos_proceso'));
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
     * @param  \App\etl_procesos_ejecucion_carga  $etl_procesos_ejecucion_carga
     * @return \Illuminate\Http\Response
     */
    public function show(etl_procesos_ejecucion_carga $etl_procesos_ejecucion_carga)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\etl_procesos_ejecucion_carga  $etl_procesos_ejecucion_carga
     * @return \Illuminate\Http\Response
     */
    public function edit(etl_procesos_ejecucion_carga $etl_procesos_ejecucion_carga)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\etl_procesos_ejecucion_carga  $etl_procesos_ejecucion_carga
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
        $datos = $request->except('_token');

        $process = null;

        if($request->hasFile('file_ruta_origen')){

            $pathUrl = $request->file('file_ruta_origen')->storeAs('uploads', $request->file('file_ruta_origen')->getClientOriginalName());
            $file_ruta_origen = "C:/laragon/www/sac-procesos/storage/app/" .  $pathUrl;

            $process = new Process(["C:/Users/renat/AppData/Local/Programs/Python/Python38-32/python.exe", "C:/Users/renat/OneDrive/Documentos/Proyecto ETL/py_proyecto/App.py" , "$request->fecha_procesar", "$request->fecha_procesar","$request->nombre_archivo", "$file_ruta_origen"]);
        }
        else{
            $process = new Process(["C:/Users/renat/AppData/Local/Programs/Python/Python38-32/python.exe", "C:/Users/renat/OneDrive/Documentos/Proyecto ETL/py_proyecto/App.py" , "$request->fecha_procesar", "$request->fecha_procesar","$request->nombre_archivo"]);
        }

        $process->setTimeout(3600);
        $process->run();



        // executes after the command finishes
        if (!$process->isSuccessful()) {
            throw new ProcessFailedException($process);
        }
        else{
            $notificacion_tipo = DB::table('etl_notificacion_tipo')->find($process->getOutput());

            $mes = explode('-', $request->fecha_procesar)[1];
            $anio = explode('-', $request->fecha_procesar)[0];

            $datosProceso = new Request();

            $datosProceso->request->add(['mes' => $mes]);
            $datosProceso->request->add(['anio' => $anio]);
            $datosProceso->request->add(['id' => $id]);

            $archivos_proceso = DB::table('etl_archivos_proceso')
            ->select('id','nombre_archivo')
            ->orderBy('nombre_archivo', 'ASC')
            ->get();

            return redirect('ejecucionprocesos')
            ->with($notificacion_tipo->app_output, $notificacion_tipo->comentario)
            ->with('fecha', $mes.'-'.$anio)
            ->with('id', $id);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\etl_procesos_ejecucion_carga  $etl_procesos_ejecucion_carga
     * @return \Illuminate\Http\Response
     */
    public function destroy(etl_procesos_ejecucion_carga $etl_procesos_ejecucion_carga)
    {
        //
    }

    /**
     * Selecciona info para datatable.
     *
     * @return Illuminate\Support\Facades\DB::select
     */
    public static function dataTableF($month, $year, $procesos_select){

        $mes = $month;
        $anio = $year;
        $archivos_procesos_id = $procesos_select;

        $data = DB::select("Select
        tbl_procesos.id As id,
        concat(tbl_procesos.id,'|', tbl_procesos.fecha_archivo ,'|', tbl_procesos.ruta_origen ,'|', tbl_procesos.nombre_archivo) as procesar,
        tbl_procesos.nombre_archivo As nombre_archivo,
        tbl_procesos.ruta_origen,
        tbl_procesos.fecha_archivo As fecha_archivo,
        procesos_ejecucion_carga.fecha_ejecucion,
        procesos_ejecucion_carga.hora_inico,
        procesos_ejecucion_carga.hora_termino,
        procesos_ejecucion_carga.notificacion_procesos_ejecucion_carga_id,
        procesos_ejecucion_carga.comentario,
        procesos_ejecucion_carga.error_asociado,
        procesos_ejecucion_carga.estado,
        procesos_ejecucion_carga.notificacion
    From
        ((Select
             bd_etl_procesos.etl_archivos_proceso.id As id,
             bd_etl_procesos.etl_archivos_proceso.nombre_archivo As nombre_archivo,
             bd_etl_procesos.etl_archivos_proceso.ruta_origen,
             bd_etl_procesos.master_date.fecha As fecha_archivo,
             bd_etl_procesos.master_date.mes As mes,
             bd_etl_procesos.master_date.anio As anio
         From
             (bd_etl_procesos.master_date Cross Join
             bd_etl_procesos.etl_archivos_proceso))) tbl_procesos Left Join
        (Select
             max_procesos_ejecucion_carga.archivos_proceso_id,
             max_procesos_ejecucion_carga.fecha_ejecucion,
             max_procesos_ejecucion_carga.fecha_archivo_proceso,
             bd_etl_procesos.etl_procesos_ejecucion_carga.hora_inico,
             bd_etl_procesos.etl_procesos_ejecucion_carga.hora_termino,
             bd_etl_procesos.etl_procesos_ejecucion_carga.notificacion_procesos_ejecucion_carga_id,
             bd_etl_procesos.etl_notificacion_procesos_ejecucion_carga.comentario,
             bd_etl_procesos.etl_notificacion_procesos_ejecucion_carga.error_asociado,
             bd_etl_procesos.etl_notificacion_tipo.nombre As estado,
             bd_etl_procesos.etl_notificacion_tipo.comentario As notificacion
         From
             (Select
                  bd_etl_procesos.etl_procesos_ejecucion_carga.archivos_proceso_id,
                  Max(bd_etl_procesos.etl_procesos_ejecucion_carga.fecha_ejecucion) As fecha_ejecucion,
                  bd_etl_procesos.etl_procesos_ejecucion_carga.fecha_archivo_proceso,
                  Max(bd_etl_procesos.etl_procesos_ejecucion_carga.id_procesos_ejecucion_carga) As
                  id_procesos_ejecucion_carga
              From
                  bd_etl_procesos.etl_procesos_ejecucion_carga
              Group By
                  bd_etl_procesos.etl_procesos_ejecucion_carga.archivos_proceso_id,
                  bd_etl_procesos.etl_procesos_ejecucion_carga.fecha_archivo_proceso) As max_procesos_ejecucion_carga
             Inner Join
             bd_etl_procesos.etl_procesos_ejecucion_carga On
                     bd_etl_procesos.etl_procesos_ejecucion_carga.id_procesos_ejecucion_carga =
                     max_procesos_ejecucion_carga.id_procesos_ejecucion_carga Inner Join
             bd_etl_procesos.etl_notificacion_procesos_ejecucion_carga On
                     bd_etl_procesos.etl_procesos_ejecucion_carga.notificacion_procesos_ejecucion_carga_id =
                     bd_etl_procesos.etl_notificacion_procesos_ejecucion_carga.id Inner Join
             bd_etl_procesos.etl_notificacion_tipo On
                     bd_etl_procesos.etl_notificacion_procesos_ejecucion_carga.notificacion_tipo_id =
                     bd_etl_procesos.etl_notificacion_tipo.id) procesos_ejecucion_carga On
                procesos_ejecucion_carga.archivos_proceso_id = tbl_procesos.id
                And procesos_ejecucion_carga.fecha_archivo_proceso = tbl_procesos.fecha_archivo
    Where
        tbl_procesos.id = $archivos_procesos_id And
        tbl_procesos.mes = $mes And
        tbl_procesos.anio = $anio
    Group By
        tbl_procesos.id,
        tbl_procesos.nombre_archivo,
        tbl_procesos.ruta_origen,
        tbl_procesos.fecha_archivo,
        procesos_ejecucion_carga.fecha_ejecucion,
        procesos_ejecucion_carga.hora_inico,
        procesos_ejecucion_carga.hora_termino,
        procesos_ejecucion_carga.notificacion_procesos_ejecucion_carga_id,
        procesos_ejecucion_carga.comentario,
        procesos_ejecucion_carga.error_asociado,
        procesos_ejecucion_carga.estado,
        procesos_ejecucion_carga.notificacion,
        tbl_procesos.mes,
        tbl_procesos.anio");

        return $data;
    }
}
