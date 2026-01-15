import { checkStatus, parseJSON, storeupdateMessage, returnMessage } from '../../global_functions/responses.js';
import { confirmation_sweetAlert } from '../../global_functions/notifications.js';

$(document).ready(function () {

    const tableName = "Estados de Servicio";
    const globalUrl = "/configuration/service_statuses/";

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
        },
        searching: true,
        dom: "Bfrtip",
        select: false,
        lengthChange: false,
        responsive: true,
        pageLength: 10,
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
            { data: null, className: "text-center align-middle", sortable: false,
                render: function (data, type, row, meta) {
                    return meta.row + 1;
                }
            },
            { data: 'name', className: "text-center align-middle" },
            { data: "color", className: "text-center align-middle", sortable: false,
                render: function (data, type, all, meta) {
                    return `
                        <div class="d-flex justify-content-center">
                            <input type="color" class="form-control form-control-color" value="${all.color}" disabled>
                        </div>
                    `;
                },
            },
            { data: "service_status_id", className: "text-center align-middle", sortable: false,
                render: function (data, type, all, meta) {
                    return `
                        <div class="d-flex justify-content-center">
                            <a href="javascript:void(0);" class="editBtn btn btn-warning shadow btn-xs sharp me-1"
                            data-service_status_id="${all.service_status_id}"
                            data-name="${all.name}"
                            data-color="${all.color}"
                            data-bs-placement="top"
                            title="Editar registro">
                            <i class="fas fa-pencil-alt"></i>
                            </a>
                            
                            <a href="javascript:void(0);" class="deleteBtn btn btn-danger shadow btn-xs sharp"
                            data-service_status_id="${all.service_status_id}"
                            data-bs-placement="top"
                            title="Eliminar registro">
                            <i class="fas fa-trash"></i>
                            </a>
                        </div>
                    `;
                },
            },
        ]
    });

    // Agregar una columna de números automáticos
    table.on('order.dt search.dt', function () {
        table.column(0, { search: 'applied', order: 'applied' }).nodes().each(function (cell, i) {
            cell.innerHTML = i + 1;
        });
    }).draw();

    // - - - - - - - - - - M O D A L S - - - - - - - - - -

    // CREATE MODAL
    $("#btnCreateModal").click(function () {
        // change value
        $("#btnCreateUpdate").val("Create");
        $("#btnCreateUpdate").html("Guardar");
        $("#modalCreateUpdateLabel").html("Registrar datos del rol");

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
        $("#dt-service_status_id").val($(this).attr("data-service_status_id"));
        $("#dt-name").val($(this).attr("data-name"));
        $("#dt-color").val($(this).attr("data-color"));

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
                url = globalUrl + 'update/' + $('#dt-service_status_id').val();
                store_update(url);
                break;
        }
    });

    // DELETE MODAL
    $("#datatableGeneral tbody").on("click", ".deleteBtn", function (e) {
        let service_status_id = $(this).attr("data-service_status_id");
        // confirmacion
        confirmation_sweetAlert("Deseas continuar?", "Se procederá a eliminar el registro de la base de datos", "warning")
            .then(function (isConfirm) {
                if (isConfirm.value) {
                    // enviando el parametro de la data que se procede a delete
                    destroy(service_status_id);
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
        $("#dt-service_status_id").val("");
        $("#dt-name").val("");
        $("#dt-cikir").val("");
    }
});
