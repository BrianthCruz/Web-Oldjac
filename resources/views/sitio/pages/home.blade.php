@extends('sitio.layout.principal')

@section('contenido')
    <div class="container mb-5">
        <div class="row my-4 my-lg-5 py-lg-5 py-2 wow animate__animated animate__fadeIn">
            <div class="col-12 col-lg-6 text-center my-2 my-lg-auto py-lg-5"><h1 class="m-auto">{{trans('inicio.preguntaOldjac')}}<span class="color-primary">oldjac</span>?</h1></div>
            <div class="col-12 col-lg-6 text-center my-2 my-lg-auto py-lg-5">
                <p class="m-auto">
                    {{trans('inicio.porqueOldjac')}}
                </p></div>
        </div>

        <div class="color-primary-bg text-center py-lg-4 my-lg-5 py-4 px-2 wow animate__animated animate__fadeIn">
            <h2 class="white">{{trans('inicio.areas')}}</h2>
        </div>

        <div class="row my-4 pb-lg-5 mb-lg-5 wow animate__animated animate__fadeIn">
            <div class="col-lg-4 col-12 text-center my-2">
                <div class="col-12 my-2 p-4"><img class="img-fluid rounded-5" src="{{asset('assets/img/iconoSolar.png')}}" alt=""></div>
                <div class="col-12 my-2 px-2"><p>{{trans('inicio.descEtesla')}}</p></div>
                <div><a href="https://etesla.com.mx/" target="_blank" class="btn btn-primary">{{trans('inicio.sitio')}}</a></div>
            </div>
            <div class="col-lg-4 col-12 text-center my-2">
                <div class="col-12 my-2 p-4"><img class="img-fluid rounded-5" src="{{asset('assets/img/iconoAgro.png')}}" alt=""></div>
                <div class="col-12 my-2 px-2"><p>{{trans('inicio.descAgro')}}</p></div>
                <div><a href="https://granins.com/" target="_blank" class="btn btn-primary">{{trans('inicio.sitio')}}</a></div>
            </div>
            <div class="col-lg-4 col-12 text-center my-2">
                <div class="col-12 my-2 p-4"><img class="img-fluid rounded-5" src="{{asset('assets/img/iconoTecno.png')}}" alt=""></div>
                <div class="col-12 my-2 px-2"><p>{{trans('inicio.descTecno')}}</p></div>
            </div>
        </div>

        <div class="color-primary-bg text-center py-3 px-2 mb-lg-5 wow animate__animated animate__fadeIn">
            <div class="row">
                <div class="col-lg-10 text-center my-2 mx-auto">
                    <h2 class="text-center text-white">{{trans('inicio.ods')}}</h2>
                </div>
            </div>
        </div>

        <div class="row flex justify-content-center pt-lg-5 mt-lg-5 my-4">
            <div class="col-lg-6 text-center my-auto wow animate__animated animate__fadeIn">
                <p>{{trans('inicio.descripcionOds')}}
                </p>
            </div>
            <div class="col-lg-6 flex justify-content-center align-content-center wow animate__animated animate__fadeIn">
                <img src="{{asset('assets/img/agenda2030.jpg')}}" class="img-fluid" alt="imagen de la ods">
            </div>

            <div class="col-lg-10 col-12 text-center pt-lg-5 mt-lg-5 my-4 wow animate__animated animate__fadeIn">
                <h2 class="color-primary">{{trans('inicio.objetivosTitulo')}}</h2>
            </div>
            <div class="col-lg-12 col-12 wow animate__animated animate__fadeIn">
                <p class="text-center">{{trans('inicio.oldjacOds')}}</p>
                <ul>
                    <li class="mb-2">
                        {{trans('inicio.objetivoUno')}}
                    </li>
                    <li class="mb-2">
                        {{trans('inicio.objetivoDos')}}
                    </li>
                    <li >
                        {{trans('inicio.objetivoTres')}}
                    </li>
                </ul>
            </div>
        </div>
    </div>

@endsection
