@extends('sitio.layout.principal')

@section('contenido')
    <div class="container">
        <div class="row text-center my-lg-4 py-lg-4 my-4 wow animate__animated animate__fadeIn">
            <div class="col-lg-4 col-12">
                <i class="bi bi-telephone-fill i-b"></i>
                <p>271-123-12-23</p>
            </div>
            <div class="col-lg-4 col-12">
                <i class="bi bi-geo-alt-fill i-b"></i>
                <p>C. Principal s/n, Col. Veracruz, Veracruz</p>
            </div>
            <div class="col-lg-4 col-12">
                <i class="bi bi-envelope-fill i-b"></i>
                <p>contacto@oldjac.com</p>
            </div>
        </div>

        <div class="color-primary-bg text-center py-3 px-2 mb-lg-5 wow animate__animated animate__fadeIn">
            <h2 class="white mb-0">{{trans('contact.contacto')}}</h2>
        </div>

        <div class="row pb-lg-4 mb-lg-4 wow animate__animated animate__fadeIn">
            <div class="col-12 text-center mt-4">
                <p>{{trans('contact.contactoMensaje')}}</p>
            </div>
            <div class="col-lg-4 col-12 flex-sm text-center">
                <div class="col-lg-12 col-6 flex my-lg-4">
                    <div class="col-lg-6 col-12 text-lg-end my-auto">
                        <a class="m-0 p-0 a-sme" href=""><i class="bi-facebook i-b"></i>
                    </div>
                    <div class="col-lg-6 my-auto mx-4 text-start text-hide">
                        Facebook</a>
                    </div>
                </div>

                <div class="col-lg-12 col-6 flex my-lg-4">
                    <div class="col-lg-6 col-12 text-lg-end my-auto">
                        <a class="m-0 p-0 a-sme" href=""><i class="bi-linkedin i-b"></i>
                    </div>
                    <div class="col-lg-6 my-auto mx-4 text-start text-hide">
                        Linkedin</a>
                    </div>
                </div>
            </div>
            <div class="col-lg-8">
                {!! Form::open(['route'=>'sendmessage', 'method'=>'post']) !!}

                @if(Session::has('status'))
                    <div class="col-md-12 alert-section">
                        <div class="alert alert-{{Session::get('status_type')}}" style="text-align: center; padding: 5px;">
                    <span style="font-size: 20px; font-weight: bold;">
                    {{Session::get('status')}}
                @php
                    Session::forget('status');
                @endphp
                </span>
                        </div>
                    </div>
                @endif

                    <div class="row flex mt-4">
                        <div class="col-lg-6 col-12 my-lg-2 mb-2">
                            <input type="text" class="form-control" name="nombre" id="nombre" oninput="this.value = this.value.replace(/[^a-zA-Z\s]/g, '');">
                            <label class="mt-1 mx-2" for="nombre">{{trans('contact.nombre')}}</label>
                        </div>
                        <div class="col-lg-6 col-12 my-lg-2 my-2">
                            <input type="text" class="form-control" name="apellido" id="apellido" oninput="this.value = this.value.replace(/[^a-zA-Z\s]/g, '');">
                            <label class="mt-1 mx-2" for="apellido">{{trans('contact.apellido')}}</label>
                        </div>
                        <div class="col-lg-6 col-12 my-lg-2 my-2">
                            <input type="text" class="form-control" name="telefono" id="telefono" oninput="this.value = this.value.replace(/[^0-9]/g, '');">
                            <label class="mt-1 mx-2" for="telefeno">{{trans('contact.telefono')}}</label>
                        </div>
                        <div class="col-lg-6 col-12 my-lg-2 my-2">
                            <input type="text" class="form-control" name="email" id="email" oninput="this.value = this.value.replace(/[^a-zA-Z0-9@._]/g, '');">
                            <label class="mt-1 mx-2" for="email">{{trans('contact.email')}}</label>
                        </div>
                        <div class="col-lg-6 col-12 my-lg-2 my-2">
                            <input type="text" class="form-control" name="empresa" id="empresa" oninput="this.value = this.value.replace(/[^a-zA-Z\s]/g, '');">
                            <label class="mt-1 mx-2" for="empresa">{{trans('contact.empresa')}}</label>
                        </div>
                        <div class="col-lg-6 col-12 my-lg-2 my-2">
                            <select class="form-control-list" name="estado" id="estado">
                                <option value="" selected disabled>{{trans('contact.inputEstado')}}</option>
                                <option value="Aguascalientes">Aguascalientes</option>
                                <option value="Baja California">Baja California</option>
                                <option value="Baja California Sur">Baja California Sur</option>
                                <option value="Campeche">Campeche</option>
                                <option value="Chiapas">Chiapas</option>
                                <option value="Chihuahua">Chihuahua</option>
                                <option value="Coahuila">Coahuila</option>
                                <option value="Colima">Colima</option>
                                <option value="Durango">Durango</option>
                                <option value="Estado de México">Estado de México</option>
                                <option value="Guanajuato">Guanajuato</option>
                                <option value="Guerrero">Guerrero</option>
                                <option value="Hidalgo">Hidalgo</option>
                                <option value="Jalisco">Jalisco</option>
                                <option value="Michoacán">Michoacán</option>
                                <option value="Morelos">Morelos</option>
                                <option value="Nayarit">Nayarit</option>
                                <option value="Nuevo León">Nuevo León</option>
                                <option value="Oaxaca">Oaxaca</option>
                                <option value="Puebla">Puebla</option>
                                <option value="Querétaro">Querétaro</option>
                                <option value="Quintana Roo">Quintana Roo</option>
                                <option value="San Luis Potosí">San Luis Potosí</option>
                                <option value="Sinaloa">Sinoloa</option>
                                <option value="Sonora">Sonora</option>
                                <option value="Tabasco">Tabasco</option>
                                <option value="Tamaulipas">Tamaulipas</option>
                                <option value="Tlaxcala">Tlaxcala</option>
                                <option value="Veracruz">Veracruz</option>
                                <option value="Yucatán">Yucatán</option>
                                <option value="Zacatecas">Zacatecas</option>
                            </select>
                            <label class="mt-1 mx-2" for="estado">{{trans('contact.estado')}}</label>
                        </div>
                        <div class="col-lg-12 col-12 my-lg-2 my-2">
                            <textarea type="text" class="form-control" name="mensaje" id="mensaje" rows="5"></textarea>
                            <label class="mt-1 mx-2" for="empresa">{{trans('contact.mensaje')}}</label>
                        </div>
                    </div>

                <div class="col-12 text-center mt-3 mb-5 mb-lg-0 mt-lg-0">
                    <button type="submit" class="btn-primary">{{trans('contact.enviarMensaje')}}</button>
                </div>

                {!! Form::close() !!}
            </div>
        </div>
    </div>

    <script>
        window.onload = function() {
            document.getElementById('estado').selectedIndex = 0;
            document.getElementById('nombre').value='';
            document.getElementById('apellido').value='';
            document.getElementById('mensaje').value='';
            document.getElementById('telefono').value='';
            document.getElementById('email').value='';
            document.getElementById('estado').value='';
        };
    </script>


@endsection

@section('custom_css')
    <style>
        @if(App::getLocale() == 'en')
        header.masthead {
            background-image: url("../assets/img/contactBanner.png");
        }
        @else
            header.masthead {
            background-image: url("../assets/img/contactoBanner.png");
        }
        @endif
    </style>
@endsection


