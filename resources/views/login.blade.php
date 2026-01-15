<?php
    header('Access-Control-Allow-Origin: *');
?>

<!DOCTYPE html>

<html lang="en" class="h-100">

<head>

    {{-- @include('include.meta-favicon') --}}

    <!-- Page Title Here -->
    <title>Sistema de Pagos</title>

    <!-- Template CSS -->
    @include('include.plugins-css')

    <!-- Datatable CSS -->
    @include('include.datatables-css')

    {{-- <link href="https://fonts.googleapis.com/css2?family=Material+Icons" rel="stylesheet"> --}}

    <style>
    body {
        margin: 0;
        padding: 0;
        font-family: Arial, sans-serif;

        background: linear-gradient(180deg, #081286, #b8b8b8);
        /* Aquí definimos dos gradientes lineales superpuestos. El primero va de azul oscuro (#081286) a azul plomo (#2C3E50),
           y el segundo va de azul plomo (#2C3E50) a naranja oscuro (#e67e22). */
        /* Aquí definimos el degradado con los colores azul oscuro (#1A237E) y naranja oscuro (#BF360C) */
        height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    #btn-login {
        background-color: #050c58;
    }
    #btn-login:hover {
        background-color: rgb(19, 16, 196);
    }
    </style>
</head>

<!-- <body class="">
    <center>
        <form class="" id="form" name="form" novalidate>
            @csrf

            <label for="username">Nombre de usuario</label>
            <br>
            <input type="text" id="username" name="username">
            <br><br>
            <label for="password">Contraseña</label>
            <br>
            <input type="password" id="password" name="password">
            <br><br>
            <button id="btn-login">Iniciar Sesión</button>
        </form>
    </center>
</body> -->

<body class="d-flex justify-content-center align-items-center vh-100">
    <form class="" id="form" name="form" novalidate>
    @csrf
        <div class="bg-white p-5 rounded-5 text-secondary shadow" style="width: 25rem">
            <div class="d-flex justify-content-center">
                <img src="images/silfersystem/logo-login.png" alt="login-icon" style="height: 6rem;" />
            </div>
            <br>
            <div class="text-center fs-3 fw-bold">Sistema de Pagos</div>
            <div class="input-group mt-4">
                <div class="input-group-text bg-light">
                    <i class="fa-solid fa-user fa-xl"></i>
                </div>
                <input id="username" name="username" class="form-control bg-light" type="text" placeholder="Ingrese su usuario" />
            </div><br>
            <div class="input-group mt-1">
                <div class="input-group-text bg-light">
                    <i class="fa fa-lock fa-xl"></i>
                </div>
                <input id="password" name="password" class="form-control bg-light" type="password" placeholder="Ingrese su contraseña" />
            </div>
            <button id="btn-login" type="submit" class="btn text-white w-100 mt-4 fw-semibold shadow-sm">
                Iniciar Sesión
            </button>
        </div>
    </form>
</body>

<!--**********************************
        Scripts
    ***********************************-->

<!-- Template JS -->
@include('include.plugins-js')

<!-- Datatable JS -->
@include('include.datatables-js')

<!-- Module Scripts -->
<script src="{{ asset('js/login/login.js') }}" type="module"></script>

</html>
