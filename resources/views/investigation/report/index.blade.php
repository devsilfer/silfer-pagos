<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Page Title Here -->
    <title>Reportes de Investigación</title>

    <!-- Template CSS -->
    @include('include.plugins-css')

    <!-- Datatable CSS -->
    @include('include.datatables-css')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chartjs-chart-geo@4.3.0/build/index.umd.min.js"></script>

    <style>
        .highcharts-credits {
            display: none;
        }
    </style>

</head>

<body>
    @include('sidebar')

    <div class="p-2" style="margin-left: 14rem">
        <br><br><br>
        
        <div class="row">
            <!-- Column starts -->
            <div class="col-xl-12">
                <div class="row g-4">
                    <div class="col-xxl-4 col-xl-4 col-lg-4 col-md-12 col-sm-12 col-xs-12">
                        <div class="card">
                            <div class="card-body">
                                <h6 class="card-title text-secondary">Año</h6>
                                <select id="dt-year" name="dt-year"
                                    class="default-select form-control form-control-sm">
                                    <option selected disabled value="">Seleccione opción</option>
                                    <option value="2026">2026</option>
                                    <option value="2025">2025</option>
                                    <option value="2024">2024</option>
                                    <option value="2023">2023</option>
                                    <option value="2022">2022</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="col-xxl-4 col-xl-4 col-lg-4 col-md-12 col-sm-12 col-xs-12">
                        <div class="card">
                            <div class="card-body">
                                <h6 class="card-title text-secondary">Mes Inicio</h6>
                                <select id="dt-month1" name="dt-month1"
                                    class="default-select form-control form-control-sm">
                                    @include('include.combobox.months')
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="col-xxl-4 col-xl-4 col-lg-4 col-md-12 col-sm-12 col-xs-12">
                        <div class="card">
                            <div class="card-body">
                                <h6 class="card-title text-secondary">Mes Fin</h6>
                                <select id="dt-month2" name="dt-month2"
                                    class="default-select form-control form-control-sm">
                                    @include('include.combobox.months')
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                <br>
                {{-- ESTADISTICAS --}}
                <div class="row mb-4">
                    <div class="col-sm-12">
                        <div class="row g-4">
                            <div class="col-xxl-3 col-xl-3 col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="card">
                                    <div class="card-body">
                                        <h6 class="card-title text-secondary">Servicios</h6>
                                        <p class="card-text text-center fw-bold fs-2"><span
                                                id="total_investigations">--</span></p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xxl-3 col-xl-3 col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="card">
                                    <div class="card-body">
                                        <h6 class="card-title text-secondary">Clientes</h6>
                                        <p class="card-text text-center fw-bold fs-2"><span
                                                id="total_new_customers">--</span></p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xxl-3 col-xl-3 col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="card">
                                    <div class="card-body">
                                        <h6 class="card-title text-secondary">Ingresos</h6>
                                        <p class="card-text text-center fw-bold fs-2"><span
                                                id="total_investigation_sales">--</span>
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xxl-3 col-xl-3 col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="card">
                                    <div class="card-body">
                                        <h6 class="card-title text-secondary">Ganancia Neta</h6>
                                        <p class="card-text text-center fw-bold fs-2"><span id="total_net_profit">--</span>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- GRAFICOS --}}

                <div class="row row-cols-1 row-cols-md-2 g-4">

                    {{-- ROW 1 --}}
                    <div class="col-xxl-6 col-xl-6 col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <div class="card h-100">
                            <div class="card-body">
                                <h6 class="card-title text-secondary">Ingresos - Gastos - Ganancia Neta</h6>
                                <div id="chart_total"></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xxl-6 col-xl-6 col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <div class="card h-100">
                            <div class="card-body">
                                <h6 class="card-title text-secondary">Ingresos por Ubicación de los Clientes</h6>
                                <div id="container"></div>
                            </div>
                        </div>
                    </div>

                    {{-- ROW 2 --}}

                    <div class="col-xxl-6 col-xl-6 col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <div class="card">
                            <div class="card-body">
                                <h6 class="card-title text-secondary">Cantidad de Servicios</h6>
                                <div id="chart_services_number"></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xxl-6 col-xl-6 col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <div class="card">
                            <div class="card-body">
                                <h6 class="card-title text-secondary">Cantidad de Clientes</h6>
                                <div id="chart_customers_number"></div>
                            </div>
                        </div>
                    </div>

                    {{-- ROW 3 --}}
                    <div class="col-xxl-6 col-xl-6 col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <div class="card">
                            <div class="card-body">
                                <h6 class="card-title text-secondary">Ingresos por Categoria</h6>
                                <div id="chart_payments_per_type"></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xxl-6 col-xl-6 col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <div class="card">
                            <div class="card-body">
                                <h6 class="card-title text-secondary">Gastos por Categoria</h6>
                                <div id="chart_payouts_per_type"></div>
                            </div>
                        </div>
                    </div>

                    {{-- ROW 4 --}}
                    <div class="col-xxl-6 col-xl-6 col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <div class="card">
                            <div class="card-body">
                                <h6 class="card-title text-secondary">Ingresos por Carrera</h6>
                                <div id="chart_payments_per_career"></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xxl-6 col-xl-6 col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <div class="card">
                            <div class="card-body">
                                <h6 class="card-title text-secondary">Gastos por Carrera</h6>
                                <div id="chart_payouts_per_career"></div>
                            </div>
                        </div>
                    </div>
                </div>
        </div>
    </div>

    <footer>
        <!-- Footer content -->
    </footer>

    <form action="">
        @csrf
    </form>


    <!--**********************************
        Scripts
    ***********************************-->

    <!-- Template JS -->
    @include('include.plugins-js')

    <!-- Datatable JS -->
    @include('include.datatables-js')

    <!-- Sidebar JS -->
    <script src="{{ asset('js/global_functions/sidebar.js') }}"></script>

    <!-- Charts JS -->
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <script src="https://code.highcharts.com/maps/highmaps.js"></script>
    <script src="https://code.highcharts.com/maps/modules/exporting.js"></script>
    <script src="https://code.highcharts.com/modules/accessibility.js"></script>

    <!-- Module Scripts -->
    <script src="{{ asset('js/statistics/investigation.js') }}" type="module"></script>
    <script src="{{ asset('js/graphics/investigation.js') }}" type="module"></script>


</body>

</html>
