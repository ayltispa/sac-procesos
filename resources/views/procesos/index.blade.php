@php

    $levelAmount = 'level';

    if (Auth::User()->level() >= 2) {
        $levelAmount = 'levels';

    }

@endphp
@extends('layouts.app')

@section('template_title')
    {{ Auth::user()->name }}'s' Procesos
@endsection

@section('template_fastload_css')

@endsection

@section('content')


<div class="card">
    <div class="card-header @role('admin', true) bg-secondary text-white @endrole">

        Procesos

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
        <table id="tbl_crud_proceso" class="table table-bordered">
            <thead class="thead-light">
                <tr>
                    <th>#</th>
                    <th>Nombre Prceso</th>
                    <th style="max-width: 435px">Ruta Origen</th>
                    <th>Ruta Destino</th>
                    <th>Activo</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($procesos as $proc)
                <tr>
                    <td>{{$loop->iteration}}</td>
                    <td>{{$proc->nombre_archivo}}</td>
                    <td style="max-width: 435px">{{$proc->ruta_origen}}</td>
                    <td>{{$proc->ruta_destino}}</td>
                    <td>
                        @if ($proc->activo)
                            <svg class="bi bi-check-circle" width="1em" height="1em" viewBox="0 0 16 16" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" d="M8 15A7 7 0 1 0 8 1a7 7 0 0 0 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"></path>
                                <path fill-rule="evenodd" d="M10.97 4.97a.75.75 0 0 1 1.071 1.05l-3.992 4.99a.75.75 0 0 1-1.08.02L4.324 8.384a.75.75 0 1 1 1.06-1.06l2.094 2.093 3.473-4.425a.236.236 0 0 1 .02-.022z"></path>
                            </svg>
                        @else
                            <svg class="bi bi-x-circle-fill" width="1em" height="1em" viewBox="0 0 16 16" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-4.146-3.146a.5.5 0 0 0-.708-.708L8 7.293 4.854 4.146a.5.5 0 1 0-.708.708L7.293 8l-3.147 3.146a.5.5 0 0 0 .708.708L8 8.707l3.146 3.147a.5.5 0 0 0 .708-.708L8.707 8l3.147-3.146z"/>
                            </svg>
                        @endif
                    </td>
                    <td>
                        <div class="btn-group" role="group">
                            <button id="btnGroupDrop1" type="button" class="btn btn-secondary dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                Acción
                            </button>
                            <div class="dropdown-menu" aria-labelledby="btnGroupDrop1">
                                <a class="dropdown-item" href="{{url('procesos/'.$proc->id)}}">Ver</a>
                                <a class="dropdown-item" href="{{url('procesos/'.$proc->id.'/edit')}}">Editar</a>
                            </div>
                          </div>
                    </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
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
        $( "#v-pills-procesos-tab" ).addClass( "nav-link active" );
    });

    $(document).ready(function() {
        $('#tbl_crud_proceso').DataTable();
    } );
</script>
@endsection
