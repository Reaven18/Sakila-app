<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="icon" href="{{ asset('img/Logo.svg') }}" type="image/svg+xml"/>
    <link href="https://fonts.googleapis.com/css2?family=Nunito&display=swap" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <title>Inicio de sesión</title>
</head>
<body>
    <div class="principal-container-login">
        <div class="login-container">
            <form method="post" id="login-form" action="{{route('login')}}">
                @csrf
                <h1 class="title mb-50">Hola de nuevo</h1>
                    <label id="lbl-email" class="d-column gap-10 mb-10">Correo
                        <input type="email" id="email" name="email" placeholder="Ingresa tu correo">

                    </label>
                <div id="d-password" class="d-column gap-10 ">
                    <div class="d-row">
                        <label for="password">Contraseña</label>
                        <a class="login-link" href="{{url('/retrieve-pwd')}}" style="margin-left: auto;">
                            <small class="login-small">¿Olvidaste la contraseña?</small>
                        </a>
                    </div>
                    <input
                     type="password"
                     id="password"
                      name="password"
                       placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;">
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="remember-me" />
                    <label  for="remember-me"> Recordar Usuario</label>
                </div>
                <input class="login-btn bg-black-login w-100" type="submit" value="Iniciar">
                <button class="login-btn bg-white w-100">
                     <svg xmlns="http://www.w3.org/2000/svg" style="margin-right: 10px" xmlns:xlink="http://www.w3.org/1999/xlink" aria-hidden="true" role="img" class="iconify iconify--logos MuiBox-root css-0" width="0.98em" height="1em" viewBox="0 0 256 262">
                        <path fill="#4285F4" d="M255.878 133.451c0-10.734-.871-18.567-2.756-26.69H130.55v48.448h71.947c-1.45 12.04-9.283 30.172-26.69 42.356l-.244 1.622l38.755 30.023l2.685.268c24.659-22.774 38.875-56.282 38.875-96.027">
                        </path>
                        <path fill="#34A853" d="M130.55 261.1c35.248 0 64.839-11.605 86.453-31.622l-41.196-31.913c-11.024 7.688-25.82 13.055-45.257 13.055c-34.523 0-63.824-22.773-74.269-54.25l-1.531.13l-40.298 31.187l-.527 1.465C35.393 231.798 79.49 261.1 130.55 261.1">
                        </path>
                        <path fill="#FBBC05" d="M56.281 156.37c-2.756-8.123-4.351-16.827-4.351-25.82c0-8.994 1.595-17.697 4.206-25.82l-.073-1.73L15.26 71.312l-1.335.635C5.077 89.644 0 109.517 0 130.55s5.077 40.905 13.925 58.602z">
                        </path>
                        <path fill="#EB4335" d="M130.55 50.479c24.514 0 41.05 10.589 50.479 19.438l36.844-35.974C195.245 12.91 165.798 0 130.55 0C79.49 0 35.393 29.301 13.925 71.947l42.211 32.783c10.59-31.477 39.891-54.251 74.414-54.251">
                        </path>
                    </svg>
                    Inicia con google</button>
            </form>
            <div class="d-column-center">

                <p>¿Aún no tienes cuenta?</p>
                <a class="login-link" href="{{url('/register')}}">
                    <span class="login-span">Crear cuenta</span>
                </a>
            </div>
        </div>
        <div class="d-img-inicio ">
            <div class="d-sombra"></div>
        </div>
    </div>
    <script>
        $(document).ready(function()
        {
            if (localStorage.getItem("email"))
                {
                    $("#email").val(localStorage.getItem("email_login"));
                    $("#remember-me").prop("checked", true);
                }
        });
        $("#email").on("input", function()
        {
            localStorage.setItem("email_login", $(this).val());
        });
        $("#email, #password").on("animationend", function(e)
        {
            if(e.originalEvent.animationName === "color-error")
                {
                    $(this).removeClass("input-error");
                }
        });
        $("#login-form").on("submit", function(e) {
            e.preventDefault();
            $("small.error-small").remove();
            let valido = true;
            const correo = $("#email").val().trim();
            if (correo === "")
                {
                    $("#email").addClass("input-error");
                    $("#lbl-email").append('<small class="error-small" >Ingresa un correo.</small>');
                    valido = false;
                }
            else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(correo))
                {
                    $("#email").addClass("input-error");
                    $("#lbl-email").append('<small class="error-small" >Correo no válido.</small>');
                    valido = false;
                }
            if (valido)
                {
                    this.submit();
                }
            });
        </script>

</body>
</html>