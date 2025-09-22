@extends('admin.layout.principal')
@section('contenido')
    <div class="col-auto p-lg-4 py-2">
        <div class="col-auto card">
            <div class="card-body">
                <div class="row">
                    <div class="col-lg-12 col-sm-12 col-12 my-lg-4 my-3">
                        <a class="btn btn-dark" title="Volver" href="{{route('blog.index')}}">
                            <i class="bi-arrow-left-circle me-2"></i>Volver
                        </a>
                        <a class="btn btn-dark ms-1" title="Editar" href="{{route('blog.edit',$data->id)}}">
                            <i class="bi-pencil-fill me-2"></i>Editar
                        </a>
                    </div>
                    <div class="col-lg-12 col-sm-12 col-12">
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                <tr>
                                    <th colspan="4">Titulo</th>
                                </tr>
                                <tr>
                                    <td colspan="4">{{($data->titulo)}}</td>
                                </tr>
                                <tr>
                                    <th>Fecha de creación</th>
                                    <th>Categoria</th>
                                </tr>

                                <tr>
                                    <td>{{date_format(date_create($data->created_at), 'd/M/Y H:i')}}</td>
                                    <td>{{($data->categoria)}}</td>
                                </tr>
                                <tr>
                                    <th colspan="4">Contenido</th>
                                </tr>
                                <tr>
                                    <td colspan="4">{{($data->texto)}}</td>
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
