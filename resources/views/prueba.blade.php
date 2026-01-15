<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Flowbite con DataTable</title>

    <!-- CSS de Flowbite y DataTables -->
    <link href="https://cdn.jsdelivr.net/npm/@flowbite/tailwindcss@1.6.5/dist/flowbite.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css" rel="stylesheet">
</head>

<body class="bg-gray-100">
    
    <div class="container mx-auto mt-10">
        <h1 class="text-2xl font-semibold text-gray-800 mb-6">Ejemplo de Flowbite con DataTables</h1>
        
        <div class="relative overflow-x-auto shadow-md sm:rounded-lg">
            <table id="datatableGeneral" class="w-full text-sm text-left text-gray-500">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                    <tr>
                        <th scope="col" class="px-6 py-3">#</th>
                        <th scope="col" class="px-6 py-3">Nombre</th>
                        <th scope="col" class="px-6 py-3">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Aquí se llenarán dinámicamente los datos -->
                </tbody>
            </table>
        </div>
    </div>
    
    <!-- JS de Flowbite y DataTables -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@flowbite/tailwindcss@1.6.5/dist/flowbite.min.js"></script>
    {{-- FontAwesome 6.5.1 --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/js/all.min.js"
    integrity="sha512-GWzVrcGlo0TxTRvz9ttioyYJ+Wwk9Ck0G81D+eO63BaqHaJ3YZX9wuqjwgfcV/MrB2PhaVX9DkYVhbFpStnqpQ=="
    crossorigin="anonymous" referrerpolicy="no-referrer"></script>


    <!-- Script personalizado -->
    <script src="datatable.js"></script>
    @vite(['resources/css/app.css','resources/js/app.js'])

    <script>
        $(document).ready(function () {
        
        const tableName = "Carreras";
        const globalUrl = "/configuration/careers/";
        
        // Inicializar DataTable
        var table = $('#datatableGeneral').DataTable({
            ajax: {
                type: 'GET',
                url: globalUrl + 'list',
            },
            columns: [
                {
                    data: null,
                    className: 'text-center',
                    render: function (data, type, row, meta) {
                        return meta.row + 1; // Índice de fila
                    }
                },
                { data: 'name', className: 'text-center' },
                {
                    data: 'id',
                    className: 'text-center',
                    render: function (data, type, row) {
                        return `
                            <div class="flex justify-center gap-2">
                                <button class="btnEdit text-blue-600 hover:underline" data-id="${data}"><i class="fas fa-pencil-alt"></i></button>
                                <button class="btnDelete text-red-600 hover:underline" data-id="${data}"><i class="fas fa-trash"></i></button>
                            </div>`;
                    }
                }
            ],
            language: {
                search: "Buscar:",
                lengthMenu: "Mostrar _MENU_ registros",
                info: "Mostrando _START_ a _END_ de _TOTAL_ registros",
                infoFiltered: "(filtrado de _MAX_ registros totales)",
                zeroRecords: "No se encontraron resultados",
                paginate: {
                    next: "Siguiente",
                    previous: "Anterior"
                }
            },
            pageLength: 10,
            responsive: true
        });
        
        // - - - - - - - - - - M O D A L S - - - - - - - - - -

        // CREATE MODAL
        $("#btnCreateModal").click(function () {
            // change value
            $("#btnCreateUpdate").val("Create");
            $("#btnCreateUpdate").html("Guardar");
            $("#modalCreateUpdateLabel").html("Registrar datos de la carrera");

            $("#modalCreateUpdate").modal("show");  // Mostrar el formulario

            Clearform();
        });


        // UPDATE MODAL
        $("#datatableGeneral tbody").on("click", ".editBtn", function (e) {
            // change value
            $("#btnCreateUpdate").val("Update");
            $("#btnCreateUpdate").text("Actualizar");
            $("#modalCreateUpdateLabel").text("Actualizar datos del rol");

            // Establecer datos
            $("#dt-career_id").val($(this).attr("data-career_id"));
            $("#dt-name").val($(this).attr("data-name"));

            $("#modalCreateUpdate").modal("show");  // Mostrar el formulario
        });


        // FUNCION CREATE O UPDATE
        let valbtn = "";
        let url = '';

        $("#btnCreateUpdate").on("click", function (e) {
            valbtn = $("#btnCreateUpdate").val()

            switch (valbtn) {
                case "Create":
                    url = globalUrl + 'store';
                    store_update(url);
                    break;
                case "Update":
                    url = globalUrl + 'update/' + $('#dt-career_id').val();
                    store_update(url);
                    break;
            }
        });

        // DELETE MODAL
        $("#datatableGeneral tbody").on("click", ".deleteBtn", function (e) {
            let career_id = $(this).attr("data-career_id");
            // confirmacion
            confirmation_sweetAlert("Deseas continuar?", "Se procederá a eliminar el registro de la base de datos", "warning")
                .then(function (isConfirm) {
                    if (isConfirm.value) {
                        // enviando el parametro de la data que se procede a delete
                        destroy(career_id);
                    } else {
                        console.log("Cancelado");
                    }
                });
        });


        // - - - - - - - - - - F U N C I O N E S - - - - - - - - - -

        function store_update(url) {
            $('#btnCreateUpdate').addClass('disabled');

            const formData = new FormData(document.getElementById('formModal'));

            fetch(url, {
                method: 'POST',
                body: formData
            })
                .then(checkStatus).then(parseJSON)
                .then(storeupdateMessage)
                .then(() => {
                    table.ajax.reload();
                })
                .catch(error => {
                    console.error('Error:', error);
                })
                .finally(() => {
                    setTimeout(function () { $('#btnCreateUpdate').removeClass('disabled'); }, 1000);
                });
        }


        function destroy(id) {
            fetch(globalUrl + 'destroy/' + id, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
                    'Content-Type': 'application/json'
                },
            })
                .then(checkStatus).then(parseJSON)
                .then(returnMessage)
                .then(() => {
                    table.ajax.reload();
                })
                .catch(error => {
                    console.error('Error:', error);
                });
        }


        // - - - - - - - - - - LIMPIAR CAMPOS - - - - - - - - - -
        function Clearform() {
            $("#dt-career_id").val("");
            $("#dt-name").val("");
        }
    });

    </script>
</body>

</html>
