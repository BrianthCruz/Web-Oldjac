<div class="container">
    <div class="row">
        <div class="col-lg-4 col-md-4 col-12 mt-lg-3">
            <a href="{{route('inicio')}}">
                <div class="w-50">
                    <img class="img-fluid my-3" src="{{asset('/assets/img/logo.png')}}" alt="">
                </div>
            </a>
                <div class="mx-lg-3 mx-2 my-2 my-lg-0">
                    <p class="text-start">{{trans('footer.descripcion')}}</p>
                </div>
        </div>
        <div class="col-lg-4 col-md-4 col-12">
            <div class="mx-lg-5 mx-2 my-lg-5 my-2">
                <h3 class="mx-auto color-primary">{{trans('footer.links')}}</h3>
                <ul class="list-unstyled">
                    <li class="list-unstyled"><a class="footer-link" href="{{route('home')}}">{{trans('menu.home')}}</a></li>
                    <li class="list-unstyled"><a class="footer-link" href="{{route('areas')}}">{{trans('menu.areas')}}</a></li>
                    <li class="list-unstyled"><a class="footer-link" href="{{route('about')}}">{{trans('menu.about')}}</a></li>
                    <li class="list-unstyled"><a class="footer-link" href="{{route('contact')}}">{{trans('menu.contact')}}</a></li>
                    <li class="list-unstyled"><a class="footer-link" href="{{route('blog')}}">{{trans('menu.blog')}}</a></li>
                </ul>
            </div>
        </div>
        <div class="col-lg-4 col-md-4 col-12">
            <div class="mx-lg-5 mx-2 mt-lg-5 my-2">
                <h3 class="color-primary">{{trans('footer.contact')}}</h3>
                <p class="m-0"><i class="bi bi-telephone-fill mx-2"></i>271-123-12-12</p>
                <p class="m-0"><i class="bi bi-envelope-fill mx-2"></i>contacto@oldjac.com</p>
                <p class="m-0"><i class="bi bi-geo-alt-fill mx-2"></i>Veracruz, Ver.</p>
                <p class="m-0"><i class="bi bi-clock-fill mx-2"></i>lunes-viernes: 9:00-18:00</p>
                <p class="m-0"><i class="bi bi-clock-fill mx-2"></i>lunes-viernes: 9:00-18:00</p>
            </div>
        </div>
    </div>
</div>
