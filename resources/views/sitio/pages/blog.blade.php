@extends('sitio.layout.principal')
@section('custom_css')
    <style>
        header.masthead {
            position: relative;
            width: 100%;
            height: 45.57vw;
            max-height: 875px;
            padding-top: 10vh;
            padding-bottom: 6vh;
            text-align: center;
            color: #fff;
            background-image: url("../assets/img/blogsBanner2.png");
            background-repeat: no-repeat;
            background-attachment: scroll;
            background-position: center center;
            background-size: cover;
        }
    </style>
@endsection

@section('contenido')
    <div class="container">
        <div class="m-auto my-lg-5 my-4 py-lg-5 py-4 text-center">
            <h1>Blogs</h1>
        </div>
        <div class="row mb-lg-5 pb-lg-5">
            @php
                use Illuminate\Support\Str;
            @endphp
            @foreach($blog as $item)

                <div class="row mb-3 m-auto wow animate__animated animate__fadeIn">
                    <div class="col-lg-4 m-auto">
                        <img src="{{asset('blogs/imagenes/'.$item->imagen)}}" class="img-fluid" alt="...">
                    </div>
                    <div class="col-lg-8 p-lg-4 p-3">
                        @if (App::getLocale() == 'en')
                            <h2>{{ $item->tituloTraduccion }}</h2>
                            <h4 class="mt-4">{{trans('blog.category')}}: {{ $item->categoriaTraduccion }}</h4>
                            <p id="texto">{{ Str::limit($item->textoTraduccion, 300) }}</p>
                        @else
                            <h2>{{ $item->titulo }}</h2>
                            <h4 class="mt-2">{{trans('blog.category')}}: {{$item->categoria}}</h4>
                            <p id="texto">{{ Str::limit($item->texto, 300) }}</p>
                        @endif
                        <div class="text-center mt-4">
                            <a type="button" id="blog" class="btn btn-primary" href="{{ route('blog.mostrar', $item->id) }}" >{{trans('blog.readMore')}}</a>
                        </div>
                    </div>
                </div>

                <style>
                    @media (max-width: 768px) {
                        #texto {
                            max-height: 100px;
                            overflow: hidden;
                            text-overflow: ellipsis;
                        }
                    }
                </style>
            @endforeach
            <div class="col-auto mx-auto">
                    {{ $blog->setPath(route('blog'))->appends(Request::except('page'))->render('pagination::bootstrap-4')}}
            </div>
        </div>
    </div>

@endsection


