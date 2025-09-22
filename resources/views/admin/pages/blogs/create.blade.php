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
    <div class="col-auto p-lg-4 py-2">
        <div class="col-auto card">
            <div class="card-body">
                <div class="table-responsive">
                    <div class="row p-1">
                        {!!Form::open(['route' => 'blog.upload', 'method' => 'post', 'enctype'=>'multipart/form-data']) !!}
                        <div class="col-12">
                            <fieldset>
                                <legend>Datos del blog</legend>
                                <div class="row">
                                    <div class="col-lg-6 col-sm-6 col-12">
                                        {!! Form::UTText('titulo', 'Titulo del blog', 'Titulo del blog a registrar', null, $errors, 250, true) !!}
                                    </div>
                                    <div class="col-lg-6 col-sm-6 col-12">
                                        {!! Form::UTList('categoria_id', 'Categoria del blog', 'Categoria del blog a registrar', $categoria, null, $errors, true) !!}
                                    </div>
                                    <div class="col-lg-12 col-sm-12 col-12 mt-2">
                                        {!! Form::UTTextArea('texto', 'Contenido del blog', 'Contenido del blog a registrar', null, $errors, 5000, true) !!}
                                    </div>
                                    <div class="col-lg-12 col-sm-12 col-12 my-2">
                                        {!! Form::UTFile('imagen', 'Imagen del blog', 'Imagen del blog a registrar', null, $errors, 250, true) !!}
                                    </div>
                                    <div class="col-auto my-2">
                                        <a type="button" href="{{route('blog.index')}}" class="btn btn-dark" title="Regresar vista principal"><i class="bi-arrow-left-circle me-2"></i>Volver</a>
                                        <button type="submit" class="btn btn-success" title="Registrar blog"><i class="bi-check-circle-fill me-2"></i>Guardar Blog</button>
                                    </div>
                                </div>
                            </fieldset>
                        </div>
                        {!! Form::close() !!}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function autoResize(textarea) {
            textarea.style.height = 'auto';
            textarea.style.height = textarea.scrollHeight + 'px';
        }

        // Optional: Adjust the textarea height on page load if it has initial content
        document.addEventListener('DOMContentLoaded', function() {
            const textareas = document.querySelectorAll('textarea[oninput="autoResize(this)"]');
            textareas.forEach(textarea => {
                autoResize(textarea);
            });
        });
    </script>
@endsection
