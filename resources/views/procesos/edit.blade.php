@extends('layouts.app')

@section('template_title')
    {{ Auth::user()->name }}'s' Procesos
@endsection

@section('template_fastload_css')

@endsection

@section('content')


<div class="container">
<div class="card">
    <div class="card-header @role('admin', true) bg-secondary text-white @endrole">

        Editar Proceso

        <div class="pull-right">
            <a href="{{ url('/procesos') }}" class="btn btn-primary btn-sm" role="button" aria-pressed="true">Volver a Procesos</a>
        </div>

    </div>
    <div class="card-body">
        <form action="{{url('procesos/'.$datosArchivosProceso->id)}}" method="post">
            {{ csrf_field() }}
            {{ method_field('patch') }}
            <div class="form-group">
                <label for="nombre_archivo">{{'Nombre Archivo'}}</label>
                <input class="form-control" type="text" name="nombre_archivo" id="nombre_archivo" value="{{$datosArchivosProceso->nombre_archivo}}">
            </div>
            <div class="form-group">
                <label for="ruta_origen">{{'Ruta Origen'}}</label>
                <input class="form-control" type="text" name="ruta_origen" id="ruta_origen" value="{{$datosArchivosProceso->ruta_origen}}">
            </div>
            <div class="form-group">
                <label for="ruta_destino">{{'Ruta Destino'}}</label>
                <input class="form-control" type="text" name="ruta_destino" id="ruta_destino" value="{{$datosArchivosProceso->ruta_destino}}">
            </div>
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="comprimida" id="comprimida" value="{{$datosArchivosProceso->comprimida}}" @if ($datosArchivosProceso->comprimida) checked @endif>
                <label class="form-check-label" for="comprimida">{{'Comprimida'}}</label>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="ftp" id="ftp" value="{{$datosArchivosProceso->ftp}}" @if ($datosArchivosProceso->ftp) checked @endif>
                <label class="form-check-label" for="ftp">{{'Ftp'}}</label>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="acomulado" id="acomulado" value="{{$datosArchivosProceso->acomulado}}" @if ($datosArchivosProceso->acomulado) checked @endif>
                <label class="form-check-label" for="acomulado">{{'Acomulado'}}</label>
            </div>
            <p></p>
            <div class="form-group">
                <label for="comentarios">{{'Comentarios'}}</label>
                <textarea class="form-control" rows="3"  name="comentarios" id="comentarios" value="{{$datosArchivosProceso->comentarios}}"> </textarea>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="activo" id="activo" value="{{$datosArchivosProceso->activo}}" @if ($datosArchivosProceso->activo) checked @endif>
                <label class="form-check-label" for="activo">{{'Activo'}}</label>
            </div>
            <p></p>
            <div class="form-group">
                <label for="tipo_archivo_id">{{'Tipo Archivo'}}</label>
                <select class="form-control" name="tipo_archivo_id" id="tipo_archivo_id">
                    @foreach ($datosTipoArchivo as $item)
                        <option value="{{$item->id}}" @if ($datosArchivosProceso->tipo_archivo_id == $item->id) selected="selected" @endif>
                        tipo:  {{$item->nombre}}{{" -   "}}separador: {{$item->separador}}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label for="Nombre">{{'Periodicidad'}}</label>
                <select class="form-control" name="periodicidad_proceso_id" id="periodicidad_proceso_id">
                    @foreach ($datosPeriodicidad as $item)
                        <option value="{{$item->id}}" @if ($datosArchivosProceso->periodicidad_proceso_id == $item->id) selected="selected" @endif>
                            {{$item->nombre}}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label for="proceso_id">{{'Proceso'}}</label>
                <select class="form-control" type="text" name="proceso_id" id="proceso_id">
                    @foreach ($datosEtlProceso as $item)
                        <option value="{{$item->id}}" @if ($datosArchivosProceso->proceso_id == $item->id) selected="selected" @endif>
                            {{$item->nombre}}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label for="ftp_carpetas_compartidas">{{'Credenciales Ftp'}}</label>
                {!! Form::hidden('etl_credenciales_ftp_carpetas_compartidas_id', $datosArchivosProceso->etl_credenciales_ftp_carpetas_compartidas_id) !!}
                @if (!empty($datosFtp))
                    <input class="form-control disabled" type="text" name="ftp_nombre" id="ftp_nombre" value="{{$datosFtp->nombre}}">
                @else
                    <input class="form-control disabled" type="text" name="ftp_nombre" id="ftp_nombre" value="">
                @endif
            </div>
            <div class="form-group">
                <label for="fila_lectura">{{'Fila Lectura'}}</label>
                <input class="form-control" type="number" name="fila_lectura" id="fila_lectura" value="{{$datosArchivosProceso->fila_lectura}}">
            </div>
            <div class="form-group">
                <label for="hora_ejecucion">{{'Hora Ejecucion'}}</label>
                <input class="form-control" type="time" name="hora_ejecucion" id="hora_ejecucion" value="{{$datosArchivosProceso->hora_ejecucion}}">
            </div>
            <div class="form-group">
                <label for="reintentos">{{'Reintentos'}}</label>
                <input class="form-control" type="number" name="reintentos" id="reintentos" value="{{$datosArchivosProceso->reintentos}}">
            </div>
            <div class="form-group">
                <label for="horas_salto_reintento">{{'Horas salto reintento'}}</label>
                <input class="form-control" type="number" name="horas_salto_reintento" id="horas_salto_reintento" value="{{$datosArchivosProceso->horas_salto_reintento}}">
            </div>
            <div class="form-group">
                <label for="orden">{{'Orden'}}</label>
                <input class="form-control" type="number" name="orden" id="orden" value="{{$datosArchivosProceso->orden}}">
            </div>
            <div class="form-group">
                <label for="mes_desfase_atras">{{'Meses desfase atras'}}</label>
                <input class="form-control" type="number" name="mes_desfase_atras" id="mes_desfase_atras" value="{{$datosArchivosProceso->mes_desfase_atras}}">
            </div>
            <div class="form-group">
                <label for="dia_desfase_atras">{{'Dias desfase atras'}}</label>
                <input class="form-control" type="number" name="dia_desfase_atras" id="dia_desfase_atras" value="{{$datosArchivosProceso->dia_desfase_atras}}">
            </div>
            <div class="form-group">
                <label for="nombre_hoja">{{'Nombre hoja'}}</label>
                <input class="form-control" type="text" name="nombre_hoja" id="nombre_hoja" value="{{$datosArchivosProceso->nombre_hoja}}">
            </div>
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="archivo_diario" id="archivo_diario" value="{{$datosArchivosProceso->archivo_diario}}" @if ($datosArchivosProceso->archivo_diario) checked @endif>
                <label class="form-check-label" for="archivo_diario">{{'Es archivo diario'}}</label>
            </div>
            <p></p>
                <input type="submit" class="btn btn-primary btn-lg" value="Editar">
        </form>
    </div>
</div>
</div>


@endsection

@section('footer_scripts')

<script>
        $(function() {
            $('#v-pills-tab').find('a').each(function(){
                $(this).removeClass( "active" );
            })
            $( "#v-pills-procesos-tab" ).addClass( "nav-link active" );

            $('input:checkbox').on( 'click', function() {
                if( $(this).is(':checked') ){
                    // Hacer algo si el checkbox ha sido seleccionado
                    $(this).val(1);
                } else {
                    // Hacer algo si el checkbox ha sido deseleccionado
                    $(this).val(0);
                }
            });
        });

</script>
@endsection
