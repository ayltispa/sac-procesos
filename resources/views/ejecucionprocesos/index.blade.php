@php

    $levelAmount = 'level';

    if (Auth::User()->level() >= 2) {
        $levelAmount = 'levels';

    }

@endphp
@extends('layouts.app')

@section('template_title')
    {{ Auth::user()->name }}'s' Ejecución Procesos
@endsection

@section('template_fastload_css')

@endsection

@section('content')


<div class="card">
    <div class="card-header @role('admin', true) bg-secondary text-white @endrole">

        Notificaciones y Ejecución Procesos

        @role('admin', true)
            <span class="pull-right badge badge-primary" style="margin-top:4px">
                Admin Access
            </span>
        @else
            <span class="pull-right badge badge-warning" style="margin-top:4px">
                User Access
            </span>
        @endrole
    </div>
    <div class="card-body table-responsive">
        <div class="row">
            <div class="col-md-4"></div>
            <div class="col-md-4">
                <div class="input-group mb-3">
                    <div class="input-group-prepend">
                        <label class="input-group-text" for="inputGroupSelect01">Procesos</label>
                    </div>
                    <select class="custom-select" name="procesos_select" id="procesos_select">
                        <option value="">Seleccionar...</option>
                        @if (session('id'))
                            @foreach ($archivos_proceso as $item)
                                <option value="{{$item->id}}" @if ($item->id == session('id')) selected="selected" @endif>{{$item->nombre_archivo}}</option>
                            @endforeach
                        @else
                            @foreach ($archivos_proceso as $item)
                                <option value="{{$item->id}}" @if ($item->id == 22) selected="selected" @endif>{{$item->nombre_archivo}}</option>
                            @endforeach
                        @endif

                    </select>
                </div>
                <div class="input-group mb-3">
                    <div class="input-group-prepend">
                      <span class="input-group-text" id="basic-addon1">Mes</span>
                    </div>
                    @if (session('fecha'))
                        <input type="text" class="span2 form-control" value="{{session('fecha')}}" data-date-format="mm/yy" id="month_picker">
                    @else
                        <input type="text" class="span2 form-control" value="{{date('m-Y')}}" data-date-format="mm/yy" id="month_picker">
                    @endif

                </div>
                <div class="form-group" align="center">
                    <button type="button" name="filter" id="filter" class="btn btn-info">Buscar</button>

                    <button type="button" name="reset" id="reset" class="btn btn-default">Reset</button>
                </div>
            </div>
        </div>
        <table id="ejecucion_procesos" class="table table-bordered">
            <thead class="thead-light">
                <tr>
                    <th>Ejecutar</th>
                    <th>Nombre archivo</th>
                    <th>Fecha archivo</th>
                    <th>Fecha ejecucion</th>
                    <th>Hora inico</th>
                    <th>Hora termino</th>
                    <th>Comentario</th>
                    <th>Error</th>
                    <th>Estado</th>
                    <th>Notificacion</th>
                </tr>
            </thead>
        </table>
    </div>
</div>

<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel">New message</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <form method="post" action=""  enctype="multipart/form-data" id="fromModal">
            <div class="modal-body">

                    {{ csrf_field() }}
                    {{ method_field('patch') }}

                <input type="hidden" name="nombre_archivo" id="nombre_archivo" value="">
                <div class="form-group">
                    <label for="fecha-name" class="col-form-label">Fecha:</label>
                    <input type="date" name="fecha_procesar" class="form-control" id="fecha_procesar">
                </div>
                <div class="form-group">
                    <label for="recipient-name" class="col-form-label">Ruta Origen:</label>
                    <input type="text" name="url_ruta_origen" class="form-control border-0" id="url_ruta_origen" readonly>
                <label for="file_rutaorigen"> o subir archivo</label>
                    <input type="file" name="file_ruta_origen" class="form-control-file" id="file_ruta_origen" >
                </div>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                <button type="submit" class="btn btn-primary" id="btn_procesar">Procesar</button>
            </div>
        </form>
      </div>
    </div>
  </div>
@endsection

@section('footer_scripts')
<script type="text/javascript" language="javascript" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
<script type="text/javascript" language="javascript" src="https://cdn.datatables.net/1.10.21/js/dataTables.bootstrap4.min.js"></script>

<script>
    $(function() {
        $('#v-pills-tab').find('a').each(function(){
            $(this).removeClass( "active" );
        })
        $( "#v-pills-ejecucionprocesos-tab" ).addClass( "nav-link active" );


        $("#month_picker").datepicker( {
            autoclose: true,
            format: "mm-yyyy",
            viewMode: "months",
            minViewMode: "months"

        });

        $('#month_picker').datepicker().on('changeDate', function(ev)
        {
            $('.datepicker').hide();
        });
    });

    $('#btn_procesar').click(function() {
        $('#btn_procesar').html('<span class="spinner-border spinner-border-sm mr-2" role="status" aria-hidden="true"></span>Procesando...').addClass('disabled');
    });

    $(document).ready(function() {

        var procesos_select = $('#procesos_select').val();
        var month_picker = $('#month_picker').val();

        if(procesos_select != '' &&  procesos_select != '')
        {
            $('#ejecucion_procesos').DataTable().destroy();
            fill_datatable(procesos_select, month_picker);
        }

        function fill_datatable(procesos_select = '', month_picker = '')
        {
            var dataTable = $('#ejecucion_procesos').DataTable({
                processing: true,
                serverSide: true,
                "scrollY": "400px",
                "paging": false,
                "searching": false,
                columnDefs: [
                    { width: '11%', targets: 2 },
                    { width: '11%', targets: 3 }
                ],
                fixedColumns: true,
                ajax:{
                    url: "{{ route('ejecucionprocesos.index') }}",
                    data:{procesos_select:procesos_select, month_picker:month_picker}
                },
                columns: [
                    {
                        data:'procesar',
                        name:'procesar',
                        "render": function (data, type, full, meta) {
                            if(data){
                                return '<button type="button" class="btn btn-primary" data-toggle="modal" data-target="#exampleModal" data-whatever="'+data+'">Procesar</button>';
                            }
                        }

                    },
                    {
                        data:'nombre_archivo',
                        name:'nombre_archivo'
                    },
                    {
                        data:'fecha_archivo',
                        name:'fecha_archivo'
                    },
                    {
                        data:'fecha_ejecucion',
                        name:'fecha_ejecucion'
                    },
                    {
                        data:'hora_inico',
                        name:'hora_inico'
                    },
                    {
                        data:'hora_termino',
                        name:'hora_termino'
                    },
                    {
                        data:'comentario',
                        name:'comentario'
                    }
                    ,
                    {
                        data:'error_asociado',
                        name:'error_asociado',
                        "render": function (data, type, full, meta) {
                            if(data){
                                return '<span data-toggle="tooltip" title="' + data + '">' + data.substring(0,50); + '</span>';
                            }
                            else{
                                return '<span> </span>';
                            }
                        }
                    }
                    ,
                    {
                        data:'estado',
                        name:'estado'
                    }
                    ,
                    {
                        data:'notificacion',
                        name:'notificacion'
                    }
                ],
                "order": [[ 2, "asc" ]]
            });
        }

        $('#exampleModal').on('show.bs.modal', function (event) {
            var button = $(event.relatedTarget) // Button that triggered the modal
            var recipient = button.data('whatever') // Extract info from data-* attributes
            // If necessary, you could initiate an AJAX request here (and then do the updating in a callback).
            // Update the modal's content. We'll use jQuery here, but you could use a data binding library or other methods instead.

            var idP = recipient.split('|')[0];

            var url = '{{ url("ejecucionprocesos", "id") }}';
            url = url.replace('id', idP);

            $('#fromModal').attr('action', url);


            var fechaP = recipient.split('|')[1];
            var rutap = recipient.split('|')[2];
            var nomP = recipient.split('|')[3];

            var modal = $(this)

            modal.find('.modal-title').text('Reprocesar: ' + nomP)
            modal.find('#url_ruta_origen').val(rutap)
            modal.find('#fecha_procesar').val(fechaP)
            modal.find('#nombre_archivo').val(nomP)

            })

        $('#filter').click(function(){
            var procesos_select = $('#procesos_select').val();
            var month_picker = $('#month_picker').val();

            if(procesos_select != '' &&  procesos_select != '')
            {
                $('#ejecucion_procesos').DataTable().destroy();
                fill_datatable(procesos_select, month_picker);
            }
            else
            {
                alert('Select Both filter option');
            }
        });

        $('#reset').click(function(){
            $('#procesos_select').val('');
            $('#month_picker').val('');
            $('#ejecucion_procesos').DataTable().destroy();
            fill_datatable();
        });
    });
</script>
@endsection
