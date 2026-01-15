<!DOCTYPE html>
<html lang="es">

<head>

    <!-- Page Title Here -->
    <title>Gestionar Usuarios</title>

    <!-- Template CSS -->
    @include('include.plugins-css')

    <!-- Datatable CSS -->
    @include('include.datatables-css')

</head>

<body>
    <br>
    <div id="main-wrapper">

        <div class="content-body">
            <!-- row -->
            <div class="container-fluid">
                <!-- Row -->
                <div class="row">
                    <div class="col-xl-12">
                        <div class="row">
                            <!-- Column starts -->
                            <div class="col-xl-12">
                                <div class="card" id="accordion-three">
                                    <div class="card-header flex-wrap px-3">
                                        <div>
                                            <h4 class="card-title">Registro de información sobre Usuarios</h4>
                                        </div>
                                        <button id="btnCreateModal" type="button" class="btn btn-primary btn-sm">
                                            + Nuevo Usuario
                                        </button>
                                    </div>
                                    <!-- /tab-content -->
                                    <div class="tab-content" id="myTabContent-2">
                                        <div class="tab-pane fade show active" id="withoutSpace" role="tabpanel"
                                            aria-labelledby="home-tab-2">
                                            <div class="table-responsive">
                                                <table id="datatableGeneral"
                                                    class="table table-striped table-bordered display nowrap rounded-3 overflow-hidden"
                                                    style="min-width:100%">
                                                    <thead >
                                                        <tr>
                                                            <th class="text-center text-white p-2" style="background-color: #001431">#</th>
                                                            <th class="text-center text-white p-2" style="background-color: #001431">Username</th>
                                                            <th class="text-center text-white p-2" style="background-color: #001431">Rol</th>
                                                            <th class="text-center text-white p-2" style="background-color: #001431">Email</th>
                                                            <th class="text-center text-white p-2" style="background-color: #001431">Estado</th>
                                                            <th class="text-center text-white p-2" style="background-color: #001431">Tipo</th>
                                                            <th class="text-center text-white p-2" style="background-color: #001431">Ver info</th>
                                                            <th class="text-center text-white p-2" style="background-color: #001431">Acciones</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <!--  -->
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- /tab-content -->
                                </div>
                            </div>
                            <!-- Column ends -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--**********************************
        Main wrapper end
    ***********************************-->

    <!-- Modal -->
    <form class="needs-validation" id="formModal">
        @csrf
        <div id="modalCreateUpdate" class="modal fade" tabindex="-1" aria-labelledby="modalCreateUpdateLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-center modal-xs">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="modalCreateUpdateLabel">Registrar nuevo Usuario</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="row col-xl-12 m-0 p-0">
                                <!-- data -->
                                <input id="dt-user_id" name="dt-user_id" type="hidden">
                                <!-- data -->
                                <div id="div-dt-contact_id" class="col-xl-12 col-md-12 col-sm-12 col-12 mb-3">
                                    <label for="dt-contact_id"
                                        class="col-sm-3 col-form-label text-primary">Contacto</label>
                                    <select id="dt-contact_id" name="dt-contact_id"
                                        class="default-select form-control form-control-sm" required>
                                    </select>
                                </div>
                                <!-- data -->
                                <div class="col-xl-12 col-md-12 col-sm-12 col-12 mb-3">
                                    <label for="dt-role_id" class="col-sm-3 col-form-label text-primary">Rol</label>
                                    <select id="dt-role_id" name="dt-role_id"
                                        class="default-select form-control form-control-sm" required>
                                    </select>
                                </div>
                                <!-- data -->
                                <div class="col-xl-12 col-md-12 col-sm-12 col-12 mb-3">
                                    <label for="dt-username" class="form-label text-primary">Nombre de Usuario</label>
                                    <input id="dt-username" name="dt-username" type="text"
                                        class="bg-gray-50 border border-gray-300 text-gray-900 text-md rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" required="">
                                </div>
                                <!-- data -->
                                <div id="div-dt-password"  class="col-xl-12 col-md-12 col-sm-12 col-12 mb-3">
                                    <label for="dt-password" class="form-label text-primary">Contraseña</label>
                                    <input id="dt-password" name="dt-password" type="password"
                                        class="bg-gray-50 border border-gray-300 text-gray-900 text-md rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" required="">
                                </div>
                                <!-- data -->
                                <div class="col-xl-12 col-md-12 col-sm-12 col-12 mb-3">
                                    <label for="dt-status" class="col-sm-3 col-form-label text-primary">Estado</label>
                                    <select id="dt-status" name="dt-status"
                                        class="default-select form-control form-control-sm" required>
                                        <option selected value="1">Activo</option>
                                        <option value="0">Inactivo</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button id="btnCloseModal" type="button" class="btn btn-danger  btn-sm light"
                            data-bs-dismiss="modal">Cerrar</button>
                        <button id="btnCreateUpdate" type="button" class="btn btn-primary btn-sm ">Guardar</button>
                    </div>
                </div>
            </div>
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
<script src="{{ asset('js/modules/security/users.js') }}" type="module"></script>
</html>
