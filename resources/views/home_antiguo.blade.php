<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Pagos</title>

    <!-- Template CSS -->
    @include('include.plugins-css')

    <!-- Datatable CSS -->
    @include('include.datatables-css')
    <style>
        body {
            /* padding-top: 20px;
            padding-bottom: 20px; */
        }

        .container {
            max-width: 800px;
        }

        .section-title {
            margin-top: 30px;
            margin-bottom: 15px;
        }

        .list-unstyled li {
            padding: 8px 0;
        }
    </style>
</head>

<body>

    @include('sidebar')

    <main class="main">
        <div class="container">
            <button id="btn-logout" class="btn btn-danger mb-4">Cerrar Sesión</button>
            <hr>

            <h3 class="section-title"><i class="fa-solid fa-shield-halved fa-fade"></i> Seguridad</h3>
            <ul class="list-unstyled">
                <li>🔸<a href="{{ route('security.users.index') }}" class="text-dark">Gestionar Usuarios</a></li>
                <li>🔸<a href="{{ route('security.roles.index') }}" class="text-dark">Gestionar Roles</a></li>
                <li>🔸<a href="{{ route('security.permissions.index') }}" class="text-dark">Gestionar Permisos</a></li>
            </ul>

            <hr>

            <h3 class="section-title"><i class="fa-solid fa-address-book"></i> CRM</h3>
            <ul class="list-unstyled">
                <li>🔸<a href="{{ route('crm.contacts.index') }}" class="text-dark">Gestionar Contactos</a></li>
                <!-- <li><a href="#" class="text-dark">Gestionar Clientes</a></li> -->
            </ul>

            <hr>

            <h3 class="section-title"><i class="fa fa-book"></i> Investigación</h3>
            <ul class="list-unstyled">
                <li>🔸<a href="{{ route('investigation.services.index') }}" class="text-dark">Gestionar Servicios de
                        Investigación</a></li>
                <li>🔸<a href="{{ route('investigation.payments.index') }}" class="text-dark">Pagos</a></li>
                <li>🔸<a href="{{ route('investigation.payouts.index') }}" class="text-dark">Gastos</a></li>
                <li>🔸<a href="#" class="text-dark">Reportes</a></li>
            </ul>

            <hr>

            <h3 class="section-title"><i class="fa fa-diagram-project"></i> Proyectos</h3>
            <ul class="list-unstyled">
                <li>🔸<a href="{{ route('project.services.index') }}" class="text-dark">Gestionar Servicios de
                        Proyectos</a>
                </li>
                <li>🔸<a href="{{ route('project.payments.index') }}" class="text-dark">Pagos</a></li>
                <li>🔸<a href="#" class="text-dark">Gastos</a></li>
                <li>🔸<a href="#" class="text-dark">Reportes</a></li>
            </ul>

            <hr>

            <h3 class="section-title"><i class="fa-solid fa-gear fa-spin"></i> Configuración</h3>
            <ul class="list-unstyled">
                <li>🔸<a href="{{ route('configuration.careers.index') }}" class="text-dark">Carreras</a></li>
                <li>🔸<a href="{{ route('configuration.degrees.index') }}" class="text-dark">Grados</a></li>
                <li>🔸<a href="{{ route('configuration.institutions.index') }}" class="text-dark">Instituciones</a>
                </li>
                <li>🔸<a href="{{ route('configuration.institution_types.index') }}" class="text-dark">Tipos de
                        Institución</a></li>
                <li>🔸<a href="{{ route('configuration.investigation_types.index') }}" class="text-dark">Tipos de
                        Investigación</a></li>
                <li>🔸<a href="{{ route('configuration.payment_types.index') }}" class="text-dark">Tipos de Pago</a>
                </li>
                <li>🔸<a href="{{ route('configuration.payment_tags.index') }}" class="text-dark">Categorías de
                        Pago</a>
                </li>
                <li>🔸<a href="{{ route('configuration.currencies.index') }}" class="text-dark">Monedas</a></li>
                <li>🔸<a href="{{ route('configuration.service_statuses.index') }}" class="text-dark">Estados de
                        Servicio</a></li>
            </ul>
        </div>


        <form class="" id="form" name="form" novalidate>
            @csrf
        </form>
    </main>
</body>


<!--**********************************
        Scripts
    ***********************************-->

<!-- Template JS -->
@include('include.plugins-js')

<!-- Datatable JS -->
@include('include.datatables-js')

<!-- Module Scripts -->
<script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
<script src="{{ asset('js/global_functions/sidebar.js') }}"></script>

<script src="{{ asset('js/login/logout.js') }}" type="module"></script>



</html>
