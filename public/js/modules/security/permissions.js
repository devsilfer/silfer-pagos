import { checkStatus, parseJSON, returnMessage } from '../../global_functions/responses.js';

$(document).ready(function () {

    const tableName = "Permisos";
    const globalUrl = "/security/permissions/";

    // LISTAR DATATABLE
    var table = $('#datatableGeneral').DataTable({
        createdRow: function (row, data, index) {
            $(this).find('thead').first().addClass('table-primary');
            $(this).removeClass("dataTable");
        },
        order: [],
        ajax: {
            type: 'GET',
            url: globalUrl + 'list',
            complete: function(){
                $('td[rowspan]').each(function() {
                    // Aplica estilos CSS para centrar el texto verticalmente
                    $(this).css({
                        'vertical-align': 'middle',
                        'text-align': 'center' // Opcional: para centrar horizontalmente el texto
                    });
                });
            }
        },
        pageLength: 15, // numero de filas
        searching: true,
        dom: "Bfrtip",
        select: false,
        lengthChange: false,
        responsive: true,
        language: {
            search: 'Buscar',
            info: 'Mostrando _START_ a _END_ de _TOTAL_ Registros',
            zeroRecords: 'No hay registros para mostrar.',
            infoFiltered: '(Filtrados de _MAX_ Registros)',
            emptyTable: 'La tabla está vacia.',
            infoEmpty: 'No hay registros',
            paginate: {
                next: '<i class="fa-solid fa-angle-right"></i>',
                previous: '<i class="fa-solid fa-angle-left"></i>'
            }
        },
        buttons: [
            {
                extend: "copy", text: "Copiar",
                title: "Reporte de " + tableName,
                type: "button", orientation: "landscape",
                className: "btn btn-sm btn-arounded",
                exportOptions: {
                    columns: ":visible",
                    orthogonal: "print",
                },
            },
            {
                extend: "excel",
                title: "Reporte de " + tableName,
                type: "button", orientation: "landscape",
                className: "btn btn-sm btn-arounded",
                exportOptions: {
                    columns: ":visible",
                    orthogonal: "print"
                },
            },
            {
                extend: "pdf",
                title: "Reporte de " + tableName,
                type: "button", orientation: "landscape",
                className: "btn btn-sm btn-arounded ",
                exportOptions: {
                    columns: ":visible",
                    orthogonal: "print"
                },
            },
            {
                extend: "print",
                title: "Reporte de " + tableName,
                type: "button", orientation: "landscape",
                className: "btn btn-sm btn-arounded",
                exportOptions: {
                    columns: ":visible",
                    orthogonal: "print"
                },
            },
            {
                extend: "colvis",
                text: "Seleccionar celdas",
                title: "Reporte de " + tableName,
                type: "button", orientation: "landscape",
                className: "btn btn-sm btn-arounded",
                exportOptions: {
                    columns: ":visible",
                    orthogonal: "print"
                },
            },
        ],
        columns: [
            { data: "role_id", className: "text-center align-middle", name: 'first',
                render: function (data, type, all, meta) {
                    return "<h5>" + all.role_id + ". " + all.role_name + "</h5>"
                },
            },
            { data: "module_id", sortable: false, className: "text-center align-middle",
                render: function (data, type, all, meta) {
                    const iconMapping = {
                        "1": '<i class="fa fa-shield" aria-hidden="true"></i>',
                        "2": '<i class="fa fa-users" aria-hidden="true"></i>',
                        "3": '<i class="fa fa-book" aria-hidden="true"></i>',
                        "4": '<i class="fa fa-diagram-project" aria-hidden="true"></i>',
                        "5": '<i class="fa fa-gear" aria-hidden="true"></i>'
                    };
                    return iconMapping[all.module_id] ? iconMapping[all.module_id] + ' ' + all.module_name : all.module_name;
                },
            },
            { data: "status", sortable: false, className: "text-center align-middle",
                render: function (data, type, all, meta) {
                    if (all.status == "1") {
                        return `
                        <div class="d-flex justify-content-center">
                            <label class="inline-flex items-center cursor-pointer">
                                <input type="checkbox" value="" class="toggleBtn sr-only peer" data-permission_id="${all.permission_id}" checked>
                                <div class="relative w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 dark:peer-focus:ring-blue-800 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:w-5 after:h-5 after:transition-all dark:border-gray-600 peer-checked:bg-blue-600 dark:peer-checked:bg-blue-600"></div>
                            </label>
                        </div>
                        `;
                    } else {
                        return `
                        <div class="d-flex justify-content-center">
                            <label class="inline-flex items-center cursor-pointer">
                                <input type="checkbox" value="" class="toggleBtn sr-only peer" data-permission_id="${all.permission_id}">
                                <div class="relative w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 dark:peer-focus:ring-blue-800 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:w-5 after:h-5 after:transition-all dark:border-gray-600 peer-checked:bg-blue-600 dark:peer-checked:bg-blue-600"></div>
                            </label>
                        </div>
                        `;
                    }
                },
            },
        ],
        // order: [[0, 'asc']],
        rowsGroup: [
            'first:name',
        ],
    });


    // - - - - - - - - - - M O D A L S - - - - - - - - - -

    // UPDATE PERMISSION
    $("#datatableGeneral tbody").on("click", ".toggleBtn", function (e) {
        // Establecer datos
        let permission_id = $(this).data("permission_id");

        // update
        $('.toggleBtn').each(function() {
            $(this).attr('disabled', 'true');
        });

        const formData = new FormData(document.getElementById('formModal'));

        fetch(globalUrl + 'update/' + permission_id, {
            method: 'POST',
            body: formData
        })
            .then(checkStatus).then(parseJSON)
            .then(returnMessage)
            .then(() => {
                table.ajax.reload();
            })
            .catch(error => {
                console.error('Error:', error);
            })
            .finally(() => {
                $(this).attr('disabled', 'false');
            });


    });

});