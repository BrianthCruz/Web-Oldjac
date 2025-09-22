<header class="navbar navbar-dark sticky-top bg-dark flex-md-nowrap p-0 shadow">
    <a class="navbar-brand col-md-3 col-lg-2 me-0 px-3 fs-3" href="{{route('home')}}">Administrador Oldjac</a>
    <button class="navbar-toggler position-absolute d-md-none collapsed my-2" type="button" data-bs-toggle="collapse" data-bs-target="#sidebarMenu" aria-controls="sidebarMenu" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
    </button>
</header>
<nav id="sidebarMenu" class="col-md-3 col-lg-2 d-md-block bg-light sidebar mt-sm-0 collapse">
    <div class="position-sticky pt-3">
        <ul class="nav flex-column mt-3">
            <li class="nav-item fs-5">
                <a class="nav-link" aria-current="page" href="{{route('mns.index')}}">
                    <i class="bi-envelope-fill fs-5 mx-2"></i>
                    Mensajes
                </a>
            </li>
            <li class="nav-item fs-5">
                <a class="nav-link" href="{{route('blog.index')}}">
                    <i class="bi-textarea-t fs-5 mx-2"></i>
                    Blogs
                </a>
            </li>
            <li class="nav-item fs-5">
                <a class="nav-link" href="{{ route('logout') }}" onclick="event.preventDefault();
                    document.getElementById('logout-form').submit();">
                    <i class="bi-door-open-fill fs-5 mx-2"></i>
                    Cerrar sesión
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                        {{ csrf_field() }}
                    </form>

                </a>
            </li>
        </ul>
    </div>
</nav>
