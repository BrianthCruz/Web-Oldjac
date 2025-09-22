@extends('admin.layout.principal')
@section('contenido')
    @if(Session::has('status'))
        <div class="col-md-12 alert-section pt-2">
            <div class="alert alert-{{Session::get('status_type')}}" style="text-align: center; padding: 5px; margin-bottom: 5px;">
            <span style="font-size: 20px; font-weight: bold;">
                {{Session::get('status')}}
                @php
                    Session::forget('status');
                @endphp
            </span>
            </div>
        </div>
    @endif
    <div class="col-auto pb-lg-4 px-lg-4 py-2">
        <div class="col-auto card">
            <div class="card-body">
                <div class="table-responsive">
                    <div class="row">
                        <div class="col-lg-7 col-sm-7 col-12 my-1 my-lg-0">
                            <h1>Blogs registrados</h1>
                            <h6>Total registros: {{$data->total()}} <br>
                                Página {{($data->total()==0)? '0' : $data->currentPage()}}
                                de {{$data->lastPage()}} <br>Registros por página
                                {{($data->total()==0) ? '0' : $data->perPage()}}</h6>
                        </div>
                        <div class="col-auto ms-auto my-auto">
                            <a class="btn btn-dark" href="{{route('blog.create')}}" title="Mostrar Blog"><i class="bi-plus fs-5 me-2"></i>Nuevo blog</a>
                        </div>
                    </div>
                    <table class="table table-striped">
                        <thead>
                        <tr>
                            <th scope="col">Titulo</th>
                            <th scope="col" class="text-hide">Categoría</th>
                            <th scope="col" class="text-hide">Fecha de creación</th>
                            <th scope="col">Acciones</th>
                        </tr>
                        </thead>
                        <tbody>
                        @php
                            use Illuminate\Support\Str;
                        @endphp
                        @foreach($data as $row)
                            <tr>
                                <td>{{ Str::limit($row->titulo, 35) }}</td>
                                <td class="text-hide">{{($row->categoria)}}</td>
                                <td class="text-hide">{{date_format(date_create($row->created_at), 'd/M/Y H:i')}}</td>
                                <td class="py-4 d-flex text-center">
                                    <a class="btn btn-dark mx-1" href="{{route('blog.show',$row->id)}}" title="Mostrar Blog"><i class="bi-eye fs-6"></i></a>
                                    <a class="btn btn-dark mx-1" href="{{route('blog.edit',$row->id)}}" title="Editar Blog"><i class="bi-pencil-fill fs-6"></i></a>
                                    <a class="btn btn-dark mx-1" href="{{route('blog.delete',$row->id)}}" title="Eliminar Blog"><i class="bi-trash-fill fs-6"></i></a>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                    {{ $data->setPath(route('blog.index'))->appends(Request::except('page'))->render('pagination::bootstrap-4')}}
                </div>
            </div>
        </div>
    </div>
@endsection
