@extends('admin.layout.principal')

@section('contenido')
    <div class="col-auto p-lg-4 py-2">
        <div class="col-auto card">
            <div class="card-body">
                <div class="row">
                    <div class="col-lg-12 col-sm-12 col-12 my-lg-4 my-3">
                        <a class="btn-primary-admin" title="Volver" href="{{route('mns.index')}}">
                            <i class="bi-arrow-left-circle me-2"></i>Volver
                        </a>
                    </div>
                    <div class="col-lg-12 col-sm-12 col-12">
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                <tr>
                                    <th>Fecha</th>
                                    <th>Nombre</th>
                                </tr>
                                <tr>
                                    <td>{{date_format(date_create($data->created_at), 'd/M/Y H:i')}}</td>
                                    <td>{{($data->nombre)}}</td>
                                </tr>
                                <tr>
                                    <th>Teléfono</th>
                                    <th>Correo electrónico</th>
                                </tr>
                                <tr>
                                    <td>{{($data->telefono)}}</td>
                                    <td>{{($data->email)}}</td>
                                </tr>

                                <tr>
                                    <th colspan="4">Mensaje</th>
                                </tr>
                                <tr>
                                    <td colspan="4">{{($data->mensaje)}}</td>
                                </tr>
                                </thead>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
