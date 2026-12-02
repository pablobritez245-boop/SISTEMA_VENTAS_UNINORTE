
<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="utf-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <meta name="description" content="Sistema de Ventas">

    <meta name="author" content="Sistema de Ventas">

    <title>Iniciar sesión | Sistema de Ventas</title>

    <!-- Font Awesome -->
    <link
        href="../../public/lib/font-awesome/css/font-awesome.css"
        rel="stylesheet">

    <!-- Ionicons -->
    <link
        href="../../public/lib/Ionicons/css/ionicons.css"
        rel="stylesheet">

    <!-- Bracket CSS -->
    <link
        rel="stylesheet"
        href="../../public/css/bracket.css">

</head>

<body>

    <div class="d-flex align-items-center justify-content-center bg-br-primary ht-100v">

        <div class="login-wrapper wd-300 wd-xs-350 pd-25 pd-xs-40 bg-white rounded shadow-base">

            <!-- LOGO -->
            <div class="signin-logo tx-center tx-28 tx-bold tx-inverse">

                <span class="tx-normal">[</span>
                Sistema de Ventas
                <span class="tx-normal">]</span>

            </div>

            <!-- DESCRIPCIÓN -->
            <div class="tx-center mg-b-60">
                Inicie sesión para continuar
            </div>


            <!-- FORMULARIO LOGIN -->
            <form
                id="login_form"
                action="../../controller/login.php?op=login"
                method="POST">

                <!-- MENSAJES -->
                <div
                    id="login_mensaje"
                    class="alert alert-danger d-none"
                    role="alert"
                    aria-live="polite">
                </div>


                <!-- USUARIO -->
                <div class="form-group">

                    <input
                        type="text"
                        id="usu_sesion"
                        name="usu_sesion"
                        class="form-control"
                        placeholder="Ingrese su nombre de usuario"
                        maxlength="150"
                        required
                        autocomplete="username">

                </div>


                <!-- CONTRASEÑA -->
                <div class="form-group">

                    <input
                        type="password"
                        id="usu_clave"
                        name="usu_clave"
                        class="form-control"
                        placeholder="Ingrese su contraseña"
                        required
                        autocomplete="current-password">

                </div>


                <!-- BOTÓN INGRESAR -->
                <button
                    type="submit"
                    id="btnLogin"
                    class="btn btn-info btn-block">

                    Iniciar sesión

                </button>

            </form>

        </div>

    </div>


    <!-- JAVASCRIPT -->
    <script src="../../public/lib/jquery/jquery.js"></script>

    <script src="../../public/lib/popper.js/popper.js"></script>

    <script src="../../public/lib/bootstrap/bootstrap.js"></script>

    <!-- Login JS -->
    <script src="login.js"></script>

</body>

</html>
