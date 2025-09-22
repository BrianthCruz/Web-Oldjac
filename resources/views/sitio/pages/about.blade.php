@extends('sitio.layout.principal')

@section('contenido')

    <div class="container">
        <div class="text-center mt-lg-5 pt-lg-5 my-4 wow animate__animated animate__fadeIn">
            <h1 class="color-primary my-4">{{trans('about.historia')}}</h1>
            <p class="my-lg-4 py-lg-4 mx-lg-4 px-lg-4"><span class="color-primary">Oldjac</span> {{trans('about.parrafoHistoria')}}</p>
        </div>

        <div class="row flex justify-content-center">
            <div class="col-lg-5 p-lg-5 p-3 wow animate__animated animate__fadeIn">
                <img class="img-fluid rounded-circle" src="{{asset('assets/img/iconoMision.png')}}" alt="">
            </div>
            <div class="col-lg-6 my-lg-auto mb-4 text-center wow animate__animated animate__fadeIn">
                <h2 class="color-primary">{{trans('about.nuestraMision')}}</h2>
                <p>{{trans('about.mision')}}</p>
            </div>

            <div class="col-lg-5 p-lg-5 p-3 wow animate__animated animate__fadeIn">
                <img class="img-fluid rounded-circle" src="{{asset('assets/img/iconoVision.png')}}" alt="">
            </div>
            <div class="col-lg-6 my-lg-auto mb-4 text-center wow animate__animated animate__fadeIn">
                <h2 class="color-primary">{{trans('about.nuestraVision')}}</h2>
                <p>{{trans('about.vision')}}</p>
            </div>
        </div>

        <div class="row my-lg-4 py-lg-4 wow animate__animated animate__fadeIn flex justify-content-center">
            <div class="color-primary-bg text-center py-3 px-2 mb-lg-5">
                <h2 class="white">{{trans('about.socios')}}</h2>
            </div>
            <div class="col-lg-4 p-3">
                <a href="https://etesla.com.mx/" target="_blank">
                    <img class="img-fluid rounded" src="{{asset('assets/img/logoEtesla.png')}}" alt="">
                </a>
            </div>
            <div class="col-lg-4 p-3 text-center my-auto">
                <a href="https://granins.com/" target="_blank">
                    <img class="img-fluid" src="{{asset('assets/img/logoGranins.png')}}" alt="">
                </a>
            </div>
            <div class="col-lg-12 text-center my-lg-4 mb-5 mt-2">
                <a class="btn btn-primary" href="{{route('areas')}}">{{trans('about.conoceMas')}}</a>
            </div>
        </div>
    </div>

@endsection

@section('custom_css')
    <style>
        @if(App::getLocale() == 'en')
        header.masthead {
            position: relative;
            width: 100%;
            height: 45.57vw;
            max-height: 875px;
            padding-top: 10vh;
            padding-bottom: 6vh;
            text-align: center;
            color: #fff;
            background-image: url("../assets/img/aboutBanner.png");
            background-repeat: no-repeat;
            background-attachment: scroll;
            background-position: center center;
            background-size: cover;
        }
        @else
            header.masthead {
            position: relative;
            width: 100%;
            height: 45.57vw;
            max-height: 875px;
            padding-top: 10vh;
            padding-bottom: 6vh;
            text-align: center;
            color: #fff;
            background-image: url("../assets/img/conocenosBanner.png");
            background-repeat: no-repeat;
            background-attachment: scroll;
            background-position: center center;
            background-size: cover;
        }
        @endif
    </style>
@endsection
