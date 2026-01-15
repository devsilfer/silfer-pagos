import { checkStatus, parseJSON, storeupdateMessageDeliverable, returnMessage } from '../../global_functions/responses.js';
import { init_selectpicker } from '../../global_functions/selectpicker.js';
import { confirmation_sweetAlert } from '../../global_functions/notifications.js'

$(document).ready(function () {

    const globalUrl = "/project/deliverables/";
    var dt_project_id = '';

    $("#datatableGeneral tbody").on("click", ".btnDeliverables", function (e) {

        // Establecer datos
        $("#dt-project_id").val($(this).data("project_id"));

        dt_project_id = $(this).data("project_id");
        table_deliverable.ajax.reload();

        $("#modal_deliverable").modal("show");  // mostrar el formulario
    });

    const tableName_deliverable = "Entregables";

    //LISTAR DATATABLE
    var table_deliverable = $('#datatableGeneral_deliverable').DataTable({
        createdRow: function (row, data, index) {
            $(this).find('thead').first().addClass('table-primary');
            $(this).removeClass("dataTable");
        },
        order: [],
        ajax: {
            headers: { "X-CSRF-TOKEN": $('input[name="_token"]').val() },
            type: 'POST',
            url: '/project/deliverables/list',
            data: function (d) {
                d.dt_project_id = dt_project_id;
            },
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
                title: "Reporte de " + tableName_deliverable,
                type: "button", orientation: "landscape",
                className: "btn btn-sm btn-arounded",
                exportOptions: {
                    columns: ":visible",
                    orthogonal: "print",
                },
            },
            {
                extend: "excel",
                title: "Reporte de " + tableName_deliverable,
                type: "button", orientation: "landscape",
                className: "btn btn-sm btn-arounded",
                exportOptions: {
                    columns: ":visible",
                    orthogonal: "print"
                },
            },
            {
                extend: "pdf",
                title: "Reporte de " + tableName_deliverable,
                type: "button", orientation: "landscape",
                className: "btn btn-sm btn-arounded ",
                exportOptions: {
                    columns: ":visible",
                    orthogonal: "print"
                },
            },
            {
                extend: "print",
                title: "Reporte de " + tableName_deliverable,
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
                title: "Reporte de " + tableName_deliverable,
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
            { data: 'percentage', className: "text-center align-middle",
                render: function (data, type, all, meta) {
                    return all.percentage + '%';
                },
            },
            { data: 'due_date', className: "text-center align-middle" },
            { data: "deliverable_id", className: "text-center align-middle", sortable: false,
                render: function (data, type, all, meta) {
                    if (all.link == '--' || all.link == '' || all.link == null) {
                        return `
                        <div class="d-flex justify-content-center">
                            ---
                        </div>
                    `;
                    } else {
                        return `
                        <div class="d-flex justify-content-center">
                            <a href="/proyectos/entregable/${all.deliverable_id}" class="btn btn-info shadow btn-xs sharp me-1" 
                            data-bs-placement="top"
                            target="_blank"
                            title="Ver Documento">
                            <i class="fa-regular fa-eye"></i>
                            </a>
                        </div>
                    `;
                    }

                },
            },
            { data: "deliverable_id", className: "text-center noExport", sortable: false, searchable: false,
                render: function (data, type, all, meta) {
                    return `
                        <div class="d-flex justify-content-center">

                            <a href="javascript:void(0);" class="editBtn btn btn-warning shadow btn-xs sharp me-1"
                                data-deliverable_id="${all.deliverable_id}"
                                data-project_id="${all.project_id}"
                                data-name="${all.name}"
                                data-percentage="${all.percentage}"
                                data-due_date="${all.due_date}"
                                data-bs-placement="top"
                            title="Editar registro">
                            <i class="fas fa-pencil-alt"></i>
                            </a>

                            <a href="javascript:void(0);" class="deleteBtn btn btn-danger shadow btn-xs sharp"
                                data-deliverable_id="${all.deliverable_id}"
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


    // - - - - - - - - - - M O D A L S - - - - - - - - - -

    // CREATE MODAL
    $("#btnCreateModal_deliverable").click(function () {
        // change value
        $("#btnCreateUpdate_deliverable").val("Create");
        $("#btnCreateUpdate_deliverable").html("Guardar");
        $("#modalCreateUpdateLabel_deliverable").html("Registrar datos del Entregable");

        // Clearform();    // limpiar el formulario
        $("#modalCreateUpdate_deliverable").modal("show");  // mostrar el formulario
    });


    // UPDATE MODAL
    $("#datatableGeneral_deliverable tbody").on("click", ".editBtn", function (e) {
        Clearform()
        // change value
        $("#btnCreateUpdate_deliverable").val("Update");
        $("#btnCreateUpdate_deliverable").text("Actualizar");
        $("#modalCreateUpdateLabel_deliverable").text("Actualizar datos del Entregable");

        // Establecer datos
        $("#dt-deliverable_id").val($(this).data("deliverable_id"));
        $("#dt-project_id").val($(this).data("project_id"));
        $("#dt-deliverable_name").val($(this).data("name"));
        $("#dt-deliverable_due_date").val($(this).data("due_date"));
        $("#dt-deliverable_percentage").val($(this).data("percentage")+"%");
        
        $("#modalCreateUpdate_deliverable ").modal("show");  // mostrar el formulario
    });


    // FUNCION CREATE O UPDATE
    let valbtn = "";
    let url = '';

    $("#btnCreateUpdate_deliverable").on("click", function (e) {
        valbtn = $("#btnCreateUpdate_deliverable").val()

        switch (valbtn) {
            case "Create":
                url = globalUrl + 'store';
                store_update(url);
                break;
            case "Update":
                url = globalUrl + 'update/' + $('#dt-deliverable_id').val();
                store_update(url);
                break;
        }
    });


    // DELETE MODAL
    $("#datatableGeneral_deliverable tbody").on("click", ".deleteBtn", function (e) {
        let deliverable_id = $(this).attr("data-deliverable_id");
        // confirmacion
        confirmation_sweetAlert("Deseas continuar?", "Se procederá a eliminar el registro de la base de datos", "warning")
            .then(function (isConfirm) {
                if (isConfirm.value) {
                    // enviando el parametro de la data que se procede a delete
                    destroy(deliverable_id);
                } else {
                    console.log("Cancelado");
                }
            });
    });

    // - - - - - - - - - - F U N C I O N E S - - - - - - - - - -

    function store_update(url) {
        $('#btnCreateUpdate_deliverable').addClass('disabled');

        const formData = new FormData(document.getElementById('formModal3'));

        // Agregar customer_id e project_id al formData
        formData.append('dt-customer_id', $('#dt-customer_id').val());
        formData.append('dt-project_id', $('#dt-project_id').val());

        fetch(url, {
            method: 'POST',
            body: formData
        })
        .then(checkStatus).then(parseJSON)
        .then(storeupdateMessageDeliverable)
        .then(() => {
            table_deliverable.ajax.reload();
        })
        .catch(error => {
            console.error('Error:', error);
        })
        .finally(() => {
            setTimeout(function () { $('#btnCreateUpdate_deliverable').removeClass('disabled'); }, 1000);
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
                table_deliverable.ajax.reload();
            })
            .catch(error => {
                console.error('Error:', error);
            })
            .finally(() => {
            });
    }


    // - - - - - - - - - - LIMPIAR CAMPOS - - - - - - - - - -
    function Clearform() {
        $("#dt-payment_type_id").selectpicker("val", "");
        $("#dt-code2").val("");
        $("#dt-datetime").val("");
        $("#dt-amount2").val("");
        $("#dt-currency_id").selectpicker("val", "");
        $("#dt-exchange_rate").val("");
        $("#dt-status").selectpicker("val", "1");
        $("#dt-voucher").val("");
    }

    // on change currencies
    $("#dt-currency_id2").on('change', function () {
        const id = $(this).val();
        if (id == '1') {
            // ocultar div
            $("#div-dt-exchange_rate2").css("display", "none");
            $("#dt-exchange_rate2").removeAttr("required");  // para poder pasar el check validity
        }
        else {
            // mostrar div
            $("#div-dt-exchange_rate2").removeAttr("style");
            $("#dt-exchange_rate2").attr("required", "true");    // agregar required
        }
    });

});
