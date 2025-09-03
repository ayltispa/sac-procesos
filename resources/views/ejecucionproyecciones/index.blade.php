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
                      <span class="input-group-text" id="basic-addon1">Año</span>
                    </div>
                    @if (session('anio'))
                        <input type="text" class="span2 form-control" value="{{session('anio')}}" id="year_picker">
                    @else
                        <input type="text" class="span2 form-control" value="{{date('Y')}}" id="year_picker">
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
                    <th>Fecha archivo</th>
                    <th>Fecha ejecucion</th>
                    <th>Error</th>
                    <th>Estado</th>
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
                    <input type="month"  name="month_picker_procesar" class="form-control" id="month_picker_procesar" value="" required >
                </div>
                <div class="form-group">
                    <label for="file_rutaorigen"> Subir archivo</label>
                    <input type="file" name="file_ruta_origen" class="form-control-file" id="file_ruta_origen" required>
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
        $( "#v-pills-ejecucionproyecciones-tab" ).addClass( "nav-link active" );


        $("#year_picker").yearpicker();

    });

    $('#btn_procesar').click(function() {
        if($("#file_ruta_origen")[0].files.length > 0){
            $('#btn_procesar').html('<span class="spinner-border spinner-border-sm mr-2" role="status" aria-hidden="true"></span>Procesando...').addClass('disabled');
        }
    });

    $(document).ready(function() {

        var year_picker = $('#year_picker').val();

        if(year_picker != '')
        {
            $('#ejecucion_procesos').DataTable().destroy();
            fill_datatable(year_picker);
        }

        function fill_datatable(year_picker = '')
        {
            var dataTable = $('#ejecucion_procesos').DataTable({
                processing: true,
                serverSide: true,
                "scrollY": "400px",
                "paging": false,
                "searching": false,
                columnDefs: [
                    { width: '15%', targets: 0 },
                    { width: '11%', targets: 1 },
                    { width: '11%', targets: 2 },
                    { width: '11%', targets: 4 }
                ],
                fixedColumns: true,
                ajax:{
                    url: "{{ route('ejecucionproyecciones.index') }}",
                    data:{year_picker:year_picker}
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
                        data:'fecha',
                        name:'fecha'
                    },
                    {
                        data:'fecha_ejecucion',
                        name:'fecha_ejecucion'
                    },
                    {
                        data:'error',
                        name:'error',
                        "render": function (data, type, full, meta) {
                            if(data){
                                return '<span data-toggle="tooltip" title="' + data + '">' + data.substring(0,100); + '</span>';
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
                ],
                "order": [[ 1, "asc" ]]
            });
        }

        $('#exampleModal').on('show.bs.modal', function (event) {

            var button = $(event.relatedTarget) // Button that triggered the modal
            var recipient = button.data('whatever') // Extract info from data-* attributes
            // If necessary, you could initiate an AJAX request here (and then do the updating in a callback).
            // Update the modal's content. We'll use jQuery here, but you could use a data binding library or other methods instead.

            if(recipient){
                var idP = recipient;

                var url = '{{ url("ejecucionproyecciones", "id") }}';
                url = url.replace('id', idP);

                $('#fromModal').attr('action', url);


                var fechaP = new Date(recipient + "-1" + " 00:00:00");
                //const month = fechaP.toLocaleString('default', { month: 'long' });
                var mes = fechaP.getMonth() + 1;
                var formattedMes = ("0" + mes).slice(-2);
                var fecha = fechaP.getFullYear() + "-" + formattedMes;
                var nomP = recipient.split('|')[1];

                var modal = $(this)

                modal.find('.modal-title').text('Reprocesar: Proyección')
                modal.find('#month_picker_procesar').val(fecha)
                modal.find('#nombre').val(nomP)
            }

        });

        $('#filter').click(function(){
            var year_picker = $('#year_picker').val();

            if(year_picker != '')
            {
                $('#ejecucion_procesos').DataTable().destroy();
                fill_datatable(year_picker);
            }
            else
            {
                alert('Select Both filter option');
            }
        });

        $('#reset').click(function(){
            $('#year_picker').val('');
            $('#ejecucion_procesos').DataTable().destroy();
            fill_datatable();
        });
    });
</script>
@endsection
