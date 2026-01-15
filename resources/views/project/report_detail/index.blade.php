<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Page Title Here -->
    <title>Gestionar Servicios de Proyectos</title>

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
            <!-- Columna Principal -->
            <div class="col-xl-12">
                <!-- Row -->
                <div class="row">
                    <div class="col-sm-3">
                        <div class="card">
                            <div class="card-body">
                                <div class="input-group ">
                                    <span class="input-group-text">Desde</span>
                                    <input id="dt-start_date" type="date" class="form-control">
                                </div><br>
                                <div class="input-group">
                                    <span class="input-group-text">Hasta</span>
                                    <input id="dt-due_date" type="date" class="form-control">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <div class="card">
                            <div class="card-body">
                                <div class="input-group">
                                    <label class="input-group-text" for="dt-project_type_id">Tipo</label>
                                    <select class="form-control border"  id="dt-project_type_id">
                                    
                                    </select>
                                </div>
                                <br>
                                <div class="input-group">
                                    <label class="input-group-text" for="dt-customer_id">Cliente</label>
                                    <select class="form-control border"  id="dt-customer_id">
                                        <option selected>Seleccionar</option>
                                        <option value="1">Cliente 1</option>
                                        <option value="2">Cliente 2</option>
                                        <option value="3">Cliente 3</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <div class="card">
                            <div class="card-body p-1">
                                <div class="rounded-4 pt-5 pb-5 position-relative">
                                    <p class="mb-0 position-absolute top-0 start-0">Total Pagos</p>
                                    <h3 id="total_payment" class="mb-0 text-center text-[25px]">S/ 0.00</h3>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <div class="card">
                            <div class="card-body p-1">
                                <div class="rounded-4 pt-5 pb-5 position-relative">
                                    <p class="mb-0 position-absolute top-0 start-0">Total Comisiones</p>
                                    <h3 id="total_payout" class="mb-0 text-center text-[25px]">S/ 0.00</h3>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <br>
                
                <!-- Row -->
                <div class="row">
                    <!-- Column starts -->
                    <div class="col-xl-12">
                        <div class="bg-white border border-gray-200 rounded-lg shadow-md">
                            <div class="flex items-center justify-between px-4 py-3 border-b bg-gray-50">
                                <div class="card-body p-1 text-center">
                                    <div class="rounded-4 pt-1 pb-1">
                                        <button id="btn-report_detail" class="btn btn-danger">Aplicar Filtros</button>
                                    </div>
                                </div>
                            </div>
                            <!-- Tabla -->
                            <div class="p-2">
                                <div class="table-responsive">
                                    <table id="datatableGeneral" class="table table-striped table-bordered display nowrap rounded-3 overflow-hidden" style="min-width:100%">
                                        <thead>
                                            <tr>
                                                <th class="text-center text-white p-2" style="background-color: #001431">#</th>
                                                <th class="text-center text-white p-2" style="background-color: #001431">Identificación</th>
                                                <th class="text-center text-white p-2" style="background-color: #001431">Nombre del Cliente</th>
                                                <th class="text-center text-white p-2" style="background-color: #001431">Fecha de Servicio</th>
                                                <th class="text-center text-white p-2" style="background-color: #001431">Fecha de Pago</th>
                                                <th class="text-center text-white p-2" style="background-color: #001431">Tipo de Proyecto</th>
                                                <th class="text-center text-white p-2" style="background-color: #001431">Pagado</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <!--  -->
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Column ends -->
                </div>
            </div>
            <!-- Fin Columna -->
        </div>
    </div>


    <form class="needs-validation" id="formModal">
        @csrf
    </form>
</body>

<!--**********************************
        Scripts
    ***********************************-->

<!-- Template JS -->
@include('include.plugins-js')

<!-- Datatable JS -->
@include('include.datatables-js')



<!-- Logout JS -->
<script src="{{ asset('js/login/logout.js') }}" type="module"></script>


<!-- Module Scripts -->
<script src="{{ asset('js/modules/project/report_details.js') }}" type="module"></script>

</html>

