@extends('sitio.layout.principal')

@section('contenido')
    <div class="container">
        <div class="text-center mt-lg-5 pt-lg-5 mt-4 pt-4 wow animate__animated animate__fadeIn">
            <p class="m-0">{{trans('areas.introAreas')}}
            </p>
        </div>

        <div class="row my-lg-4 py-lg-4">
            <div class="col-lg-6 wow animate__animated animate__fadeIn">
                <img class="img-fluid rounded-circle p-5" src="{{asset('assets/img/iconoSolar.png')}}" alt="">
            </div>

            <div class="col-lg-6 text-center my-lg-auto p-2 mb-2 wow animate__animated animate__fadeIn">
                <h1 class="my-2 color-primary">{{trans('areas.energy')}}</h1>
                <p class="mx-lg-4"><span class="fs-4 color-primary">eTesla</span> {{trans('areas.energia')}}</p>
                <a class="btn btn-primary" href="https://etesla.com.mx/" target="_blank">{{trans('areas.sitio')}}</a>
            </div>

            <div class="color-primary-bg text-center py-3 px-2 mb-lg-5 wow animate__animated animate__fadeIn">
                <div class="row">
                    <div class="col-lg-12 text-center my-2">
                        <h2 class="text-white px-lg-5">{{trans('areas.fraseEnergia')}}</h2>
                    </div>
                </div>
            </div>

            <div class="col-lg-6 wow animate__animated animate__fadeIn">
                <img class="img-fluid p-5 rounded-circle" src="{{asset('assets/img/iconoAgro.png')}}" alt="">
            </div>

            <div class="col-lg-6 text-center my-lg-auto p-2 wow animate__animated animate__fadeIn">
                <h2 class="my-2 color-primary">Agro</h2>
                <p class="mx-lg-4"><span class="fs-4 color-primary">granINS</span> {{trans('areas.agro')}}</p>
                <a class="btn btn-primary" href="https://granins.com/" target="_blank">{{trans('areas.sitio')}}</a>
            </div>

            <div class="color-primary-bg text-center py-3 px-2 mb-lg-5 wow animate__animated animate__fadeIn">
                <div class="row">
                    <div class="col-lg-12 text-center my-2">
                        <h2 class="text-white px-lg-5">{{trans('areas.fraseAgro')}}</h2>
                    </div>
                </div>
            </div>

            <div class="col-lg-6 wow animate__animated animate__fadeIn">
                <img class="img-fluid p-5 rounded-circle" src="{{asset('assets/img/iconoTecno.png')}}" alt="">
            </div>

            <div class="col-lg-6 text-center my-lg-auto p-2 wow animate__animated animate__fadeIn">
                <h2 class="color-primary my-2">{{trans('areas.tecno')}}</h2>
                <p class="mx-lg-4"><span class="fs-4 color-primary">Oldjac</span> {{trans('areas.tecnologia')}}</p>

            </div>

            <div class="color-primary-bg text-center py-3 px-2 mb-lg-5 wow animate__animated animate__fadeIn">
                <div class="row">
                    <div class="col-lg-12 text-center my-2">
                        <h2 class="text-white">{{trans('areas.fraseTecno')}}</h2>
                    </div>
                </div>
            </div>

            <div class="text-center mt-lg-4 pt-lg-4 my-4 py-4 wow animate__animated animate__fadeIn">
                <h2>{{trans('areas.servicio')}}</h2>
                <button class="btn-primary mt-4">{{trans('areas.contacto')}}</button>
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
            background-image: url("../assets/img/areasBanner.png");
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
            background-image: url("../assets/img/areasBannerEs.png");
            background-repeat: no-repeat;
            background-attachment: scroll;
            background-position: center center;
            background-size: cover;
        }
        @endif
    </style>
@endsection
