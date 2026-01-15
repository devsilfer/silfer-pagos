<!DOCTYPE html>
<html lang="es">

<head>
    
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- Page Title Here -->
    <title>Gestionar Contactos</title>
    
    <!-- Template CSS -->
    @include('include.plugins-css')
    
    <!-- Datatable CSS -->
    @include('include.datatables-css')
    
</head>

<body>
    @include('sidebar')
    
    <div class="p-2" style="margin-left: 14rem">
        <br><br><br>
        <div class="row">
            <!-- Column starts -->
            <div class="col-xl-12">
                <div class="bg-white border border-gray-200 rounded-lg shadow-md">
                    <!-- Encabezado -->
                    <div class="flex items-center justify-between p-3 border-b">
                        <h4 class="font-medium text-lg text-gray-800">Registro de información sobre Contactos</h4>
                            <div>
                                <button id="btnCreateModal1" type="button" class="btn btn-primary btn-sm m-1">
                                    + Nueva Persona
                                </button>
                                <button id="btnCreateModal2" type="button" class="btn btn-primary btn-sm m-1">
                                    + Nueva Empresa
                                </button>
                            </div>
                    </div>
                    <!-- Tabla -->
                    <div class="p-2">
                        <div role="toolbar" class="toolbar  bg">
                            <div class="saprat">
                                <div class="d-flex align-items-center">
                                    <ul class="nav nav-pills  " id="pills-tab" role="tablist">
                                        <!-- VISTA 1 -->
                                        <li class="nav-item btn-group" role="presentation">
                                            <button class="btn effect mx-2 nav-link active"
                                                id="dt-estudiantes-tab" data-bs-toggle="pill"
                                                data-bs-target="#dt-estudiantes" type="button"
                                                role="tab" aria-controls="dt-estudiantes"
                                                aria-selected="true">
                                                <i class="fas fa-list-ul me-1"></i>
                                                Personas
                                            </button>
                                        </li>
                                        <!-- VISTA 2 -->
                                        <li class="nav-item btn-group" role="presentation"
                                            id="modulemasive">
                                            <button class="btn  mx-2 effect nav-link"
                                                id="dt-egresados-tab" data-bs-toggle="pill"
                                                data-bs-target="#dt-egresados" type="button"
                                                role="tab" aria-controls="dt-egresados"
                                                aria-selected="false">
                                                <i class="fas fa-tags me-1"></i>
                                                Empresas
                                            </button>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="tab-content my-3" id="pills-tabContent">
                            <!-- VISTA 1 -->
                            <div class="tab-pane fade  show active px-3 mt-3" id="dt-estudiantes"
                                role="tabpanel" aria-labelledby="dt-estudiantes-tab">
                                <!-- /tab-content -->
                                <div class="tab-content" id="myTabContent-2">
                                    <div class="tab-pane fade show active" id="withoutSpace"
                                        role="tabpanel" aria-labelledby="home-tab-2">
                                        <div class="table-responsive">
                                            <table id="datatableGeneral_personas"
                                                class="table table-striped table-bordered table-sm display rounded-3"
                                                style="min-width:100%">
                                                <thead>
                                                    <tr>
                                                        {{-- <th class="text-center text-white p-2" style="background-color: #001431">#</th> --}}
                                                        <th class="text-center text-white p-2" style="background-color: #001431">Cliente?</th>
                                                        <th class="text-center text-white p-2" style="background-color: #001431">Identificación</th>
                                                        <th class="text-center text-white p-2" style="background-color: #001431">Nombres y apellidos</th>
                                                        <th class="text-center text-white p-2" style="background-color: #001431">Email</th>
                                                        <th class="text-center text-white p-2" style="background-color: #001431">Correo</th>
                                                        <th class="text-center text-white p-2" style="background-color: #001431">Ver Detalles</th>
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
                            <!-- VISTA 2 -->
                            <div class="tab-pane fade" id="dt-egresados" role="tabpanel"
                                aria-labelledby="dt-egresados-tab">
                                <!-- /tab-content -->
                                <div class="tab-content" id="myTabContent-2">
                                    <div class="tab-pane fade show active" id="withoutSpace"
                                        role="tabpanel" aria-labelledby="home-tab-2">
                                        <div class="table-responsive">
                                            <table id="datatableGeneral_empresas"
                                                class="table table-striped table-bordered table-sm display rounded-3"
                                                style="min-width:100%">
                                                <thead >
                                                    <tr>
                                                        {{-- <th class="text-center text-white p-2" style="background-color: #001431">#</th> --}}
                                                        <th class="text-center text-white p-2" style="background-color: #001431">Cliente?</th>
                                                        <th class="text-center text-white p-2" style="background-color: #001431">RUC</th>
                                                        <th class="text-center text-white p-2" style="background-color: #001431">Nombre de la_Empresa</th>
                                                        <th class="text-center text-white p-2" style="background-color: #001431">Abreviatura</th>
                                                        <th class="text-center text-white p-2" style="background-color: #001431">Email</th>
                                                        <th class="text-center text-white p-2" style="background-color: #001431">Ver Detalles</th>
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
                    </div>
                    <!-- /tab-content -->
                </div>
            </div>
            <!-- Column ends -->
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
            <div class="modal-dialog modal-dialog-center modal-lg">
                <div class="modal-content">
                    <!-- header -->
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="modalCreateUpdateLabel">Registrar nuevo contacto</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <!-- body -->
                    <div class="modal-body">
                        <div class="row">
                            <div class="row col-xl-12 m-0 p-0">
                                <!-- data -->
                                <input id="dt-contact_id" name="dt-contact_id" type="hidden">
                                <!-- data -->
                                <input id="dt-customer_id" name="dt-customer_id" type="hidden">
                                <!-- data -->
                                <input id="dt-is_company" name="dt-is_company" type="hidden">
                                <!-- data -->
                                <div class="col-xl-4 col-md-6 col-sm-6 col-12 mb-3" id="div-is_customer">
                                    <label for="dt-is_customer" class="form-label">Es cliente ?</label>
                                    <select id="dt-is_customer" name="dt-is_customer" class="default-select  form-control form-control-md border border-dark" required>
                                        <!-- combobox -->
                                        @include('include.combobox.bit')
                                    </select>
                                </div>
                                <!-- data -->
                                <div class="col-xl-4 col-md-6 col-sm-6 col-12 mb-3" id="div-vat">
                                    <label for="dt-vat" class="form-label">RUC</label>
                                    <input type="text" name="dt-vat" id="dt-vat" class="bg-gray-50 border border-gray-300 text-gray-900 text-md rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" required="">
                                </div>
                                <!-- data -->
                                <div class="col-xl-4 col-md-6 col-sm-6 col-12 mb-3" id="div-company_name">
                                    <label for="dt-company_name" class="form-label">Nombre Empresa</label>
                                    <input type="text" name="dt-company_name" id="dt-company_name" class="capitalize bg-gray-50 border border-gray-300 text-gray-900 text-md rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" required="">
                                </div>
                                <!-- data -->
                                <div class="col-xl-4 col-md-6 col-sm-6 col-12 mb-3" id="div-company_abbreviation">
                                    <label for="dt-company_abbreviation" class="form-label">Abreviatura</label>
                                    <input type="text" name="dt-company_abbreviation" id="dt-company_abbreviation" class="bg-gray-50 border border-gray-300 text-gray-900 text-md rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500">
                                </div>
                                <!-- data -->
                                <div class="col-xl-4 col-md-6 col-sm-6 col-12 mb-3" id="div-identification_type">
                                    <label for="dt-identification_type" class="form-label">Tipo de ID</label>
                                    <select id="dt-identification_type" name="dt-identification_type" class="default-select form-control form-control-md border border-dark" required>
                                        <!-- combobox -->
                                        @include('include.combobox.tipoidenti')
                                    </select>
                                </div>
                                <!-- data -->
                                <div class="col-xl-4 col-md-6 col-sm-6 col-12 mb-3" id="div-identification_number">
                                    <label for="dt-identification_number" class="form-label"># Identificación</label>
                                    <div class="input-group">
                                        <input type="number" name="dt-identification_number" id="dt-identification_number" class="bg-gray-50 border border-gray-300 text-gray-900 text-md rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" required="">
                                    </div>
                                </div>
                                <!-- data -->
                                <div class="col-xl-4 col-md-6 col-sm-6 col-12 mb-3" id="div-firstname">
                                    <label for="dt-firstname" class="form-label">Nombres</label>
                                    <input type="text" name="dt-firstname" id="dt-firstname" class="bg-gray-50 border border-gray-300 text-gray-900 text-md rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500">
                                    </div>
                                <!-- data -->
                                <div class="col-xl-4 col-md-6 col-sm-6 col-12 mb-3" id="div-lastname">
                                    <label for="dt-lastname" class="form-label">Apellidos</label>
                                    <input type="text" name="dt-lastname" id="dt-lastname" class="bg-gray-50 border border-gray-300 text-gray-900 text-md rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500">
                                </div>
                                <!-- data -->
                                <div class="col-xl-4 col-md-6 col-sm-6 col-12 mb-3" id="div-birthday">
                                    <label for="dt-birthday" class="form-label">Fecha de Nacimiento (Opcional)</label>
                                    <input type="date" name="dt-birthday" id="dt-birthday" class="bg-gray-50 border border-gray-300 text-gray-900 text-md rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500">
                                </div>
                                <!-- data -->
                                <div class="col-xl-4 col-md-6 col-sm-6 col-12 mb-3" id="div-genre">
                                    <label for="dt-genre" class="form-label">Género (Opcional)</label>
                                    <select id="dt-genre" name="dt-genre" class="default-select form-control form-control-md border border-dark">
                                        <!-- combobox -->
                                        @include('include.combobox.genre')
                                    </select>
                                </div>
                                <!-- data -->
                                <div class="col-xl-4 col-md-6 col-sm-6 col-12 mb-3">
                                    <label for="dt-email" class="form-label">Correo Electrónico (Opcional)</label>
                                    <input type="email" name="dt-email" id="dt-email" class="bg-gray-50 border border-gray-300 text-gray-900 text-md rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500">
                                </div>
                                <!-- data -->
                                <div class="col-xl-4 col-md-6 col-sm-6 col-12 mb-3">
                                    <label for="dt-phone1" class="form-label">Celular (Opcional)</label>
                                    <input type="text" name="dt-phone1" id="dt-phone1" class="bg-gray-50 border border-gray-300 text-gray-900 text-md rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500">
                                </div>
                                <div class="col-xl-4 col-md-6 col-sm-6 col-12 mb-3">
                                    <label for="dt-contact_mean_id" class="form-label">Medio de Contacto (Opcional)</label>
                                    <select id="dt-contact_mean_id" name="dt-contact_mean_id" class="form-control form-control-md border border-dark" data-live-search="true" required>
                                        <!-- combobox -->
                                    </select>
                                </div>
                                <!-- data -->
                                <div class="col-xl-4 col-md-6 col-sm-6 col-12 mb-3">
                                    <label for="dt-departamento" class="form-label">Departamento</label>
                                    <select id="dt-departamento" name="dt-departamento" class="form-control form-control-md border border-dark" data-live-search="true" required>
                                        <!-- combobox -->
                                        @include('include.combobox.departamento')
                                    </select>
                                </div>
                                <!-- data -->
                                <div class="col-xl-4 col-md-6 col-sm-6 col-12 mb-3">
                                    <label for="dt-provincia" class="form-label">Provincia</label>
                                    <select id="dt-provincia" name="dt-provincia"
                                        class="form-control form-control-md border border-dark" data-live-search="true" required>
                                        <!-- combobox dinamico -->
                                    </select>
                                </div>
                                <!-- data -->
                                <div class="col-xl-4 col-md-6 col-sm-6 col-12 mb-3">
                                    <label for="dt-distrito" class="form-label">Distrito</label>
                                    <select id="dt-distrito" name="dt-distrito"
                                        class="form-control form-control-md border border-dark" data-live-search="true" required>
                                        <!-- combobox dinamico -->
                                    </select>
                                </div>
                                <!-- data -->
                                <div class="col-xl-4 col-md-6 col-sm-6 col-12 mb-3">
                                    <label for="dt-address" class="form-label">Dirección (Opcional)</label>
                                    <input type="text" name="dt-address" id="dt-address" class="bg-gray-50 border border-gray-300 text-gray-900 text-md rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500">
                                </div>
                                <!-- data -->
                                <div class="col-xl-6 col-md-6 col-sm-6 col-12 mb-3">
                                    <label for="dt-description" class="form-label">Descripción (Opcional)</label>
                                    <textarea id="dt-description" name="dt-description" rows="3" class="block p-2.5 w-full text-sm text-gray-900 rounded-lg border border-gray-300 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- footer -->
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger  btn-sm light"
                            data-bs-dismiss="modal">Cerrar</button>
                        <button id="btnCreateUpdate" type="button" class="btn btn-primary btn-sm ">Guardar</button>
                    </div>
                </div>
            </div>
        </div>
    </form>


    <!-- Modal Para ver el detalle-->
    <div id="modalDetailPerson" class="modal fade" tabindex="-1" aria-labelledby="modalDetailLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-center modal-lg">
            <div class="modal-content">
                <div class="modal-header" style="background-color: #67baff">
                    <h1 class="modal-title fs-5" id="modalDetailLabel">Detalle del Servicio</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" style="background-color: #ffffff">
                    <div class="row">
                        <div class="row col-xl-12 m-0 p-0">
                            <!-- data -->
                            <div class="col-xl-6 col-md-6 col-sm-12 col-12 mb-3">
                                <label for="txt_person_1" class="form-label text-primary">Cliente</label>
                                <input id="txt_person_1" name="txt_person_1" type="text" class="form-control form-control-sm" readonly>
                            </div>
                            <!-- data -->
                            <div class="col-xl-6 col-md-6 col-sm-12 col-12 mb-3">
                                <label for="txt_person_2" class="form-label text-primary">Identificación</label>
                                <input id="txt_person_2" name="txt_person_2" type="text" class="form-control form-control-sm" readonly>
                            </div>
                            <!-- data -->
                            <div class="col-xl-6 col-md-6 col-sm-12 col-12 mb-3">
                                <label for="txt_person_3" class="form-label text-primary">Fecha de Nacimiento</label>
                                <input id="txt_person_3" name="txt_person_3" type="text" class="form-control form-control-sm" readonly>
                            </div>
                            <!-- data -->
                            <div class="col-xl-6 col-md-6 col-sm-12 col-12 mb-3">
                                <label for="txt_person_4" class="form-label text-primary">Género</label>
                                <input id="txt_person_4" name="txt_person_4" type="text" class="form-control form-control-sm" readonly>
                            </div>
                            <!-- data -->
                            <div class="col-xl-6 col-md-6 col-sm-12 col-12 mb-3">
                                <label for="txt_person_5" class="form-label text-primary">Correo Electrónico</label>
                                <input id="txt_person_5" name="txt_person_5" type="text" class="form-control form-control-sm" readonly>
                            </div>
                            <!-- data -->
                            <div class="col-xl-6 col-md-6 col-sm-12 col-12 mb-3">
                                <label for="txt_person_6" class="form-label text-primary">Celular</label>
                                <input id="txt_person_6" name="txt_person_6" type="text" class="form-control form-control-sm" readonly>
                            </div>
                            <!-- data -->
                            <div class="col-xl-6 col-md-6 col-sm-12 col-12 mb-3">
                                <label for="txt_person_7" class="form-label text-primary">Medios de Contacto</label>
                                <input id="txt_person_7" name="txt_person_7" type="text" class="form-control form-control-sm" readonly>
                            </div>
                            <!-- data -->
                            <div class="col-xl-6 col-md-6 col-sm-12 col-12 mb-3">
                                <label for="txt_person_8" class="form-label text-primary">Departamento</label>
                                <input id="txt_person_8" name="txt_person_8" type="text" class="form-control form-control-sm" readonly>
                            </div>
                            <!-- data -->
                            <div class="col-xl-6 col-md-6 col-sm-12 col-12 mb-3">
                                <label for="txt_person_9" class="form-label text-primary">Provincia</label>
                                <input id="txt_person_9" name="txt_person_9" type="text" class="form-control form-control-sm" readonly>
                            </div>
                            <!-- data -->
                            <div class="col-xl-6 col-md-6 col-sm-12 col-12 mb-3">
                                <label for="txt_person_10" class="form-label text-primary">Distrito</label>
                                <input id="txt_person_10" name="txt_person_10" type="text" class="form-control form-control-sm" readonly>
                            </div>
                            <!-- data -->
                            <div class="col-xl-6 col-md-6 col-sm-12 col-12 mb-3">
                                <label for="txt_person_11" class="form-label text-primary">Dirección</label>
                                <input id="txt_person_11" name="txt_person_11" type="text" class="form-control form-control-sm" readonly>
                            </div>
                            <!-- data -->
                            <div class="col-xl-6 col-md-6 col-sm-12 col-12 mb-3">
                                <label for="txt_person_12" class="form-label text-primary">Descripción</label>
                                <textarea id="txt_person_12" name="txt_person_12" type="text" class="form-control form-control-sm" readonly></textarea>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer" style="background-color: #67baff">
                    <button id="btnCloseModal" type="button" class="btn btn-danger  btn-sm light"
                        data-bs-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>


    <!-- Modal Para ver el detalle-->
    <div id="modalDetailCompany" class="modal fade" tabindex="-1" aria-labelledby="modalDetailLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-center modal-lg">
            <div class="modal-content">
                <div class="modal-header" style="background-color: #67baff">
                    <h1 class="modal-title fs-5" id="modalDetailLabel">Detalle del Servicio</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" style="background-color: #ffffff">
                    <div class="row">
                        <div class="row col-xl-12 m-0 p-0">
                            <!-- data -->
                            <div class="col-xl-6 col-md-6 col-sm-12 col-12 mb-3">
                                <label for="txt_company_1" class="form-label text-primary">RUC</label>
                                <input id="txt_company_1" name="txt_company_1" type="text" class="form-control form-control-sm" readonly>
                            </div>
                            <!-- data -->
                            <div class="col-xl-6 col-md-6 col-sm-12 col-12 mb-3">
                                <label for="txt_company_2" class="form-label text-primary">Empresa</label>
                                <input id="txt_company_2" name="txt_company_2" type="text" class="form-control form-control-sm" readonly>
                            </div>
                            <!-- data -->
                            <div class="col-xl-6 col-md-6 col-sm-12 col-12 mb-3">
                                <label for="txt_company_3" class="form-label text-primary">Abreviatura</label>
                                <input id="txt_company_3" name="txt_company_3" type="text" class="form-control form-control-sm" readonly>
                            </div>
                            <!-- data -->
                            <div class="col-xl-6 col-md-6 col-sm-12 col-12 mb-3">
                                <label for="txt_company_4" class="form-label text-primary">Correo Electrónico</label>
                                <input id="txt_company_4" name="txt_company_4" type="text" class="form-control form-control-sm" readonly>
                            </div>
                            <!-- data -->
                            <div class="col-xl-6 col-md-6 col-sm-12 col-12 mb-3">
                                <label for="txt_company_5" class="form-label text-primary">Celular</label>
                                <input id="txt_company_5" name="txt_company_5" type="text" class="form-control form-control-sm" readonly>
                            </div>
                            <!-- data -->
                            <div class="col-xl-6 col-md-6 col-sm-12 col-12 mb-3" style="display:none;">
                                <label for="txt_company_6" class="form-label text-primary">Identificación del Contacto</label>
                                <input id="txt_company_6" name="txt_company_6" type="text" class="form-control form-control-sm" readonly>
                            </div>
                            <!-- data -->
                            <div class="col-xl-6 col-md-6 col-sm-12 col-12 mb-3" style="display:none;">
                                <label for="txt_company_7" class="form-label text-primary">Nombre del Contacto</label>
                                <input id="txt_company_7" name="txt_company_7" type="text" class="form-control form-control-sm" readonly>
                            </div>
                            <!-- data -->
                            <div class="col-xl-6 col-md-6 col-sm-12 col-12 mb-3" style="display:none;">
                                <label for="txt_company_8" class="form-label text-primary">Medios de Contacto</label>
                                <input id="txt_company_8" name="txt_company_8" type="text" class="form-control form-control-sm" readonly>
                            </div>
                            <!-- data -->
                            <div class="col-xl-6 col-md-6 col-sm-12 col-12 mb-3">
                                <label for="txt_company_9" class="form-label text-primary">Departamento</label>
                                <input id="txt_company_9" name="txt_company_9" type="text" class="form-control form-control-sm" readonly>
                            </div>
                            <!-- data -->
                            <div class="col-xl-6 col-md-6 col-sm-12 col-12 mb-3">
                                <label for="txt_company_10" class="form-label text-primary">Provincia</label>
                                <input id="txt_company_10" name="txt_company_10" type="text" class="form-control form-control-sm" readonly>
                            </div>
                            <!-- data -->
                            <div class="col-xl-6 col-md-6 col-sm-12 col-12 mb-3">
                                <label for="txt_company_11" class="form-label text-primary">Distrito</label>
                                <input id="txt_company_11" name="txt_company_11" type="text" class="form-control form-control-sm" readonly>
                            </div>
                            <!-- data -->
                            <div class="col-xl-6 col-md-6 col-sm-12 col-12 mb-3">
                                <label for="txt_company_12" class="form-label text-primary">Dirección</label>
                                <input id="txt_company_12" name="txt_company_12" type="text" class="form-control form-control-sm" readonly>
                            </div>
                            <!-- data -->
                            <div class="col-xl-6 col-md-6 col-sm-12 col-12 mb-3">
                                <label for="txt_company_13" class="form-label text-primary">Descripción</label>
                                <textarea id="txt_company_13" name="txt_company_13" type="text" class="form-control form-control-sm" readonly></textarea>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer" style="background-color: #67baff">
                    <button id="btnCloseModal" type="button" class="btn btn-danger  btn-sm light"
                        data-bs-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>

<!--**********************************
        Scripts
    ***********************************-->

    <!-- Template JS -->
    @include('include.plugins-js')

    <!-- Datatable JS -->
    @include('include.datatables-js')

    <!-- Module Scripts -->
    <script src="{{ asset('js/modules/crm/contacts.js') }}" type="module"></script>
    <script src="{{ asset('js/combobox/ubigeo.js') }}"></script>

</body>

</html>
