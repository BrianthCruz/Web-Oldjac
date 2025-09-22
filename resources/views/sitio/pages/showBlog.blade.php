@extends('sitio.layout.principal')
@section('contenido')
    <div class="container my-lg-5 py-lg-5 my-3">
        <div class="mx-auto text-center mt-4 mt-lg-0 wow animate__animated animate__fadeIn">
            <div class="text-center col-lg-12 d-inline-flex justify-content-center mb-lg-5">
                <a href="{{route('blog')}}"><h5>Blogs</h5></a><h5 id="tittle">&nbsp;/&nbsp;{{$blog->categoria}}</h5>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12 mt-3 text-center wow animate__animated animate__fadeIn">
                <img src="{{asset('blogs/imagenes/'.$blog->imagen)}}" class="img-fluid" alt="...">
            </div>
            <div class="col-lg-12 mt-lg-5 mt-3 px-3 wow animate__animated animate__fadeIn">
                @if (App::getLocale() == 'en')
                    <h1>{{ $blog->tituloTraduccion }}</h1>
                @else
                    <h1>{{ $blog->titulo }}</h1>
                @endif
                @if(App::getLocale() == 'en')
                    <p>Categoría: {{ $blog->categoriaTraduccion }}</p>
                @else
                    <p>Categoría: {{ $blog->categoria }}</p>
                @endif
                <div class="container px-lg-4 pt-lg-4">
                    @if (App::getLocale() == 'en')
                        <p>{!! nl2br(e($blog->textoTraduccion)) !!}</p>
                    @else
                        <p>{!! nl2br(e($blog->texto)) !!}</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <style>
        a{
            color:var(--bs-heading-color);
        }
        a:hover{
            color: #85B726;
        }
        #tittle{
            color: #575757;
        }
    </style>
@endsection
