@extends('admin.layout.principal')
@section('contenido')
    <div class="col-auto p-lg-4 py-2">
        <div class="col-auto card">
            <div class="card-body">
                    <div class="table-responsive">
                        <div class="row">
                            <div class="col-lg-7 col-sm-7 col-12 my-1 my-lg-0">
                                <h1>Mensajes registrados</h1>
                                <h6>Total registros: {{$data->total()}} <br>
                                    Página {{($data->total()==0)? '0' : $data->currentPage()}}
                                    de {{$data->lastPage()}} <br>Registros por página
                                    {{($data->total()==0) ? '0' : $data->perPage()}}</h6>
                            </div>
                        </div>
                        <table class="table table-striped">
                            <thead>
                            <tr>
                                <th>Fecha</th>
                                <th>Nombre</th>
                                <th class="text-hide">Teléfono</th>
                                <th class="text-hide">Correo electrónico</th>
                                <th>Acciones</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($data as $row)
                                <tr>
                                    <td>{{date_format(date_create($row->created_at), 'd/M/Y H:i')}}</td>
                                    <td>{{($row->nombre)}}</td>
                                    <td class="text-hide">{{($row->telefono)}}</td>
                                    <td class="text-hide">{{($row->email)}}</td>
                                    <td class="py-4"><a class="btn-primary-admin" href="{{route('mns.show',$row->id)}}" title="Mostrar mensaje"><i class="bi-eye fs-6"></i></a></td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                        {{ $data->setPath(route('mns.index'))->appends(Request::except('page'))->render('pagination::bootstrap-4')}}
                    </div>
                </div>
        </div>
    </div>
@endsection

