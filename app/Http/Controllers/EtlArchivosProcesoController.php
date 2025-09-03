<?php

namespace App\Http\Controllers;

use App\etl_archivos_proceso;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EtlArchivosProcesoController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //

        $datos['procesos'] = etl_archivos_proceso::simplePaginate(100);
        return view('procesos.index', $datos);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
        return view('procesos.create');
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
        $datos= request()->except('_token');

        return response()->json($datos);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\etl_archivos_proceso  $etl_archivos_proceso
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $datosArchivosProceso = DB::table('etl_archivos_proceso')->find($id);
        $datosEtlProceso = DB::table('etl_proceso')->get();
        $datosPeriodicidad = DB::table('etl_periodicidad_proceso')->get();
        $datosTipoArchivo = DB::table('etl_tipo_archivo')->get();
        $datosFtp = DB::table('etl_credenciales_ftp_carpetas_compartidas')->find($datosArchivosProceso->etl_credenciales_ftp_carpetas_compartidas_id);

        return view('procesos.show', compact('datosArchivosProceso', 'datosEtlProceso' , 'datosPeriodicidad', 'datosTipoArchivo', 'datosFtp'));

    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\etl_archivos_proceso  $etl_archivos_proceso
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //

        $datosArchivosProceso = DB::table('etl_archivos_proceso')->find($id);
        $datosEtlProceso = DB::table('etl_proceso')->get();
        $datosPeriodicidad = DB::table('etl_periodicidad_proceso')->get();
        $datosTipoArchivo = DB::table('etl_tipo_archivo')->get();
        $datosFtp = DB::table('etl_credenciales_ftp_carpetas_compartidas')->find($datosArchivosProceso->etl_credenciales_ftp_carpetas_compartidas_id);

        return view('procesos.edit', compact('datosArchivosProceso', 'datosEtlProceso' , 'datosPeriodicidad', 'datosTipoArchivo', 'datosFtp'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\etl_archivos_proceso  $etl_archivos_proceso
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        if (!$request->has('comprimida')) {
            $datosProceso  = $request->request->add(['comprimida' => '0']);
        }
        if (!$request->has('ftp')) {
            $datosProceso  = $request->request->add(['ftp' => '0']);
        }
        if (!$request->has('acomulado')) {
            $datosProceso  = $request->request->add(['acomulado' => '0']);
        }
        if (!$request->has('activo')) {
            $datosProceso  = $request->request->add(['activo' => '0']);
        }
        if (!$request->has('archivo_diario')) {
            $datosProceso  = $request->request->add(['archivo_diario' => '0']);
        }

        $datosProceso = $request->except(['_token','_method', 'ftp_nombre']);

        DB::table('etl_archivos_proceso')->where('id','=', $id)->update($datosProceso);

        $datosArchivosProceso = DB::table('etl_archivos_proceso')->find($id);
        $datosEtlProceso = DB::table('etl_proceso')->get();
        $datosPeriodicidad = DB::table('etl_periodicidad_proceso')->get();
        $datosTipoArchivo = DB::table('etl_tipo_archivo')->get();
        $datosFtp = DB::table('etl_credenciales_ftp_carpetas_compartidas')->find($datosArchivosProceso->etl_credenciales_ftp_carpetas_compartidas_id);

        return redirect('procesos')->with('success', 'Datos se actualizaron correctamente.');

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\etl_archivos_proceso  $etl_archivos_proceso
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
        etl_archivos_proceso::destroy($id);

        return redirect('procesos');
    }
}
