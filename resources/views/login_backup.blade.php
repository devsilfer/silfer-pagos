<?php
header('Access-Control-Allow-Origin: *');
?>

<!DOCTYPE html>

<html lang="en" class="h-100">

<head>

    {{-- @include('include.meta-favicon') --}}

    <!-- Page Title Here -->
    <title>Silfer Payments</title>

    <!-- Template CSS -->
    @include('include.plugins-css')

    <!-- Datatable CSS -->
    @include('include.datatables-css')

    {{-- <link href="https://fonts.googleapis.com/css2?family=Material+Icons" rel="stylesheet"> --}}

</head>

<body class="">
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
