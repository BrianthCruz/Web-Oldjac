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
                    </div>
                    {!! Form::open (['route' => ['blog.destroy', $data->id], 'method' => 'delete']) !!}
                    <div class="col-lg-12 col-sm-12 col-12">
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                <tr>
                                    <th>Fecha de creación</th>
                                    <th>Titulo</th>
                                    <th>Categoria</th>
                                </tr>
                                <td>{{date_format(date_create($data->created_at), 'd/M/Y H:i')}}</td>
                                <td>{{($data->titulo)}}</td>
                                <td>{{($data->categoria)}}</td>
                                <tr>
                                    <th colspan="4">Contenido</th>
                                </tr>
                                <tr>
                                    <td colspan="4">{{($data->texto)}}</td>
                                </tr>
                                </thead>
                            </table>
                        </div>
                        <div class="col-lg-4 text-center mx-auto">
                            <button type="submit" class="btn btn-danger" title="Eliminar Blog"><i class="fas bi-solid bi-check-circle me-2"></i>Eliminar blog</button>
                        </div>
                    </div>
                    {!!Form::close()!!}
                </div>
            </div>
        </div>
    </div>

@endsection
