<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- Page Title Here -->
    <title>Gestionar Permisos</title>

    <!-- Template CSS -->
    @include('include.plugins-css')

    <!-- Datatable CSS -->
    @include('include.datatables-css')

    {{-- <link rel="stylesheet" href="https://cdn.datatables.net/rowgroup/1.5.0/css/rowGroup.bootstrap5.css"> --}}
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
                    <div class="flex items-center justify-between px-4 py-3 border-b bg-gray-50">
                        <h4 class="font-medium text-lg text-gray-800">Registro de información sobre Permisos</h4>
                    </div>
                    <!-- Tabla -->
                    <div class="p-2">
                        <div class="table-responsive">
                            <table id="datatableGeneral"
                                class="table table-striped table-bordered display nowrap rounded-3 overflow-hidden"
                                style="min-width:100%">
                                <thead >
                                    <tr>
                                        <th class="text-center text-white p-2" style="background-color: #001431">Cargo</th>
                                        <th class="text-center text-white p-2" style="background-color: #001431">Módulo</th>
                                        <th class="text-center text-white p-2" style="background-color: #001431">Permiso</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!--  -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <!-- /tab-content -->
                </div>
            </div>
            <!-- Column ends -->
        </div>      
    </div>
    
    <!-- Modal -->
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

    <script src="https://cdn.rawgit.com/ashl1/datatables-rowsgroup/v1.0.0/dataTables.rowsGroup.js"></script>


    <!-- Module Scripts -->
    <script src="{{ asset('js/modules/security/permissions.js') }}" type="module"></script>

</html>
