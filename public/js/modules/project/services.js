import { checkStatus, parseJSON, storeupdateMessage, returnMessage } from '../../global_functions/responses.js';
import { cb_customers, cb_currencies, cb_project_types, cb_service_statuses } from '../../global_functions/combobox.js';
import { init_selectpicker } from '../../global_functions/selectpicker.js';
import { confirmation_sweetAlert } from '../../global_functions/notifications.js'

$(document).ready(function () {

    init_selectpicker();

    const tableName = "Proyectos";
    const globalUrl = "/project/services/";

    // Obtener el dominio actual
    const currentDomain = window.location.protocol + "//" + window.location.host;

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
            { data: 'contact_id', className: "text-center align-middle",
                render: function (data, type, all, meta) {
                    if (all.contact_is_company == '0') {
                        return all.contact_lastname + ', ' + all.contact_firstname;
                    }
                    else {
                        return all.contact_company_name;
                    }
                },
            },
            { data: 'service_start_date2', className: "text-center align-middle" },
            { data: 'service_amount', className: "text-center align-middle",
                render: function (data, type, all, meta) {
                    return all.currency_symbol + ' ' + all.service_amount2;
                },
            },
            { data: 'payment_status', className: "text-center align-middle" },
            { data: "service_status_name", sortable: false, className: "text-center align-middle",
                render: function (data, type, all, meta) {
                    return `<span class="badge" style="background-color: ${all.service_status_color};">${all.service_status_name}</span>`;
                },
            },
            { data: "project_id", className: "text-center align-middle", sortable: false,
                render: function (data, type, all, meta) {
                    return `
                        <div class="d-flex justify-content-center">
                            <a href="javascript:void(0);" class="detailBtn btn btn-dark shadow btn-xs sharp"
                            data-project_id="${all.project_id}"
                            data-project_code="${all.project_code}"
                            data-project_name="${all.project_name}"
                            data-project_warranty="${all.project_warranty}"
                            data-project_sector="${all.project_sector}"
                            data-project_product="${all.project_product}"
                            data-project_type_id="${all.project_type_id}"
                            data-project_type_name="${all.project_type_name}"
                            data-service_id="${all.service_id}"
                            data-service_amount="${all.service_amount}"
                            data-service_exchange_rate="${all.service_exchange_rate}"
                            data-currency_id="${all.currency_id}"
                            data-currency_name="${all.currency_name}"
                            data-currency_symbol="${all.currency_symbol}"
                            data-service_start_date="${all.service_start_date2}"
                            data-service_due_date="${all.service_due_date2}"
                            data-contract="${all.contract}"
                            data-service_status_id="${all.service_status_id}"
                            data-service_status_name="${all.service_status_name}"
                            data-service_status_color="${all.service_status_color}"
                            data-customer_id="${all.customer_id}"
                            data-customer_registration_date="${all.customer_registration_date}"
                            data-contact_id="${all.contact_id}"
                            data-contact_email="${all.contact_email}"
                            data-contact_identification_type="${all.contact_identification_type}"
                            data-contact_identification_number="${all.contact_identification_number}"
                            data-contact_firstname="${all.contact_firstname}"
                            data-contact_lastname="${all.contact_lastname}"
                            data-contact_phone1="${all.contact_phone1}"
                            data-contact_genre="${all.contact_genre}"
                            data-contact_birthday="${all.contact_birthday}"
                            data-contact_address="${all.contact_address}"
                            data-contact_is_company="${all.contact_is_company}"
                            data-contact_vat="${all.contact_vat}"
                            data-contact_company_name="${all.contact_company_name}"
                            data-contact_company_abbreviation="${all.contact_company_abbreviation}"
                            data-total_pagos="${all.total_pagos}"
                            data-total_comisiones="${all.total_comisiones}"
                            data-payment_status="${all.payment_status}"
                            data-bs-placement="top"
                            title="Ver Detalle de Servicio registro">
                            <i class="fas fa-eye"></i>
                            </a>
                        </div>
                    `;
                },
            },
            { data: "project_id", className: "text-center align-middle",
                render: function (data, type, all, meta) {
                    if (all.contract == "--") {
                        return `
                    <div class="d-flex justify-content-center">
                        ---
                    </div>
                    `;
                    } else {
                        return `
                    <div class="d-flex justify-content-center">
                        <a href="/projectContract/${all.project_id}" class="btn btn-dark shadow btn-xs sharp me-1"
                        data-project_id="${all.project_id}"
                        target="_blank"
                        data-bs-placement="top"
                        title="Ver Contrato">
                        <i class="fas fa-file-lines fa-lg"></i>
                        </a>
                    </div>
                    `;
                    }
                },
            },
            { data: "project_id", className: "text-center align-middle",
                render: function (data, type, all, meta) {
                    if (all.project_order == "--") {
                        return `
                    <div class="d-flex justify-content-center">
                        ---
                    </div>
                    `;
                    } else {
                        return `
                    <div class="d-flex justify-content-center">
                        <a href="/projectOrder/${all.project_id}" class="btn btn-dark shadow btn-xs sharp me-1"
                        data-project_id="${all.project_id}"
                        target="_blank"
                        data-bs-placement="top"
                        title="Ver Contrato">
                        <i class="fas fa-file-lines fa-lg"></i>
                        </a>
                    </div>
                    `;
                    }
                },
            },
            { data: "project_id", className: "text-center align-middle",
                render: function (data, type, all, meta) {
                    return `
                    <div class="d-flex justify-content-center">
                        <a href="javascript:void(0);" class="btnInvoices btn btn-dark shadow btn-xs sharp me-1"
                        data-project_id="${all.project_id}"
                        data-bs-placement="top"
                        title="Ver Facturas">
                        <i class="fas fa-file-invoice-dollar fa-lg"></i>
                        </a>
                    </div>
                    `;
                },
            },
            { data: "project_id", className: "text-center align-middle", sortable: false,
                render: function (data, type, all, meta) {
                    return `
                        <div class="d-flex justify-content-center">
                            <a class="btn btn-success shadow btn-xs sharp"
                            href="${currentDomain}/project/payments?customer_id=${all.customer_id}&project_id=${all.project_id}"
                            target="_blank"
                            data-bs-placement="top"
                            title="Pagos">
                            <i class="fas fa-money-check-dollar"></i>
                            </a>
                        </div>
                    `;
                },
            },
            { data: "project_id", className: "text-center align-middle", sortable: false,
                render: function (data, type, all, meta) {
                    return `
                        <div class="d-flex justify-content-center">
                            <a class="btn btn-danger shadow btn-xs sharp"
                            href="${currentDomain}/project/payouts?customer_id=${all.customer_id}&project_id=${all.project_id}"
                            target="_blank"
                            data-bs-placement="top"
                            title="Inversiones">
                            <i class="fas fa-money-check-dollar"></i>
                            </a>
                        </div>
                    `;
                },
            },
            { data: "project_id", className: "text-center align-middle", sortable: false,
                render: function (data, type, all, meta) {
                    return `
                        <div class="d-flex justify-content-center">
                            <a href="javascript:void(0);" class="editBtn btn btn-warning shadow btn-xs sharp me-2"
                            data-project_id="${all.project_id}"
                            data-service_id="${all.service_id}"
                            data-customer_id="${all.customer_id}"
                            data-project_code="${all.project_code}"
                            data-project_name="${all.project_name}"
                            data-project_type_id="${all.project_type_id}"
                            data-project_warranty="${all.project_warranty}"
                            data-project_sector="${all.project_sector}"
                            data-project_product="${all.project_product}"
                            data-service_amount="${all.service_amount}"
                            data-currency_id="${all.currency_id}"
                            data-service_exchange_rate="${all.service_exchange_rate}"
                            data-service_start_date="${all.service_start_date}"
                            data-service_due_date="${all.service_due_date}"
                            data-service_status_id="${all.service_status_id}"
                            data-bs-placement="top"
                            title="Editar registro">
                            <i class="fas fa-pencil-alt"></i>
                            </a>
                            
                            <a href="javascript:void(0);" class="deleteBtn btn btn-danger shadow btn-xs sharp"
                            data-project_id="${all.project_id}"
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
    // table.on('order.dt search.dt', function () {
    //     table.column(0, { search: 'applied', order: 'applied' }).nodes().each(function (cell, i) {
    //         cell.innerHTML = i + 1;
    //     });
    // }).draw();

    // - - - - - - - - - - M O D A L S - - - - - - - - - -

    // CREATE MODAL
    $("#btnCreateModal").click(function () {
        // change value
        $("#btnCreateUpdate").val("Create");
        $("#btnCreateUpdate").html("Guardar");
        $("#modalCreateUpdateLabel").html("Registrar datos del Servicio");
        
        // mostrar div
        $("#div-dt-customer_id").removeAttr("style");
        $("#dt-customer_id").attr("required", "true");    // agregar required
        // ocultar div
        $("#div-dt-exchange_rate").css("display", "none");
        $("#dt-exchange_rate").removeAttr("required");  // para poder pasar el check validity
        
        Clearform();    // limpiar el formulario
        
        $("#modalCreateUpdate").modal("show");  // mostrar el formulario
    });


    // DETAIL MODAL
    $("#datatableGeneral tbody").on("click", ".detailBtn", function (e) {
        cleardetails();
        // Establecer datos
        
        if($(this).data("contact_is_company") == 0) {
            $("#txt_1").val($(this).data("contact_lastname")+" "+$(this).data("contact_firstname"));
        } else {
            $("#txt_1").val($(this).data("contact_company_name")+" - RUC: "+$(this).data("contact_vat"));
        }
        $("#txt_2").val($(this).data("currency_symbol")+" "+$(this).data("service_amount"));
        $("#txt_3").val($(this).data("currency_symbol")+" "+$(this).data("total_pagos"));
        $("#txt_4").val($(this).data("currency_symbol")+" "+$(this).data("total_comisiones"));
        $("#txt_13").val($(this).data("service_start_date"));
        $("#txt_14").val($(this).data("service_due_date"));
        $("#txt_7").val($(this).data("project_code"));
        $("#txt_8").val($(this).data("project_name"));
        $("#txt_9").val($(this).data("project_type_name"));
        $("#txt_10").val($(this).data("project_warranty"));
        if ($(this).data("project_sector") == "1") {
            $("#txt_11").val("Público");
        } else {
            $("#txt_11").val("Privado");
        }
        if ($(this).data("project_product") == "1") {
            $("#txt_12").val("Servicio");
        } else {
            $("#txt_12").val("Bien");
        }
        
        // ocultar div
        $("#div-dt-customer_id").css("display", "none");
        $("#dt-customer_id").removeAttr("required");  // para poder pasar el check validity

        $("#modalDetail").modal("show");  // mostrar el formulario
    });


    // UPDATE MODAL
    $("#datatableGeneral tbody").on("click", ".editBtn", function (e) {
        // change value
        $("#btnCreateUpdate").val("Update");
        $("#btnCreateUpdate").text("Actualizar");
        $("#modalCreateUpdateLabel").text("Actualizar datos del Servicio");

        // Establecer datos
        $("#dt-project_id").val($(this).data("project_id"));
        $("#dt-customer_id").val($(this).data("customer_id"));
        $("#dt-amount").val($(this).data("service_amount"));
        $("#dt-currency_id").selectpicker("val", $(this).attr("data-currency_id"));
        if ($(this).data("currency_id") == "1") {   // 1 = soles
            // ocultar div
            $("#div-dt-exchange_rate").css("display", "none");
            $("#dt-exchange_rate").removeAttr("required");  // para poder pasar el check validity
        } else {
            // mostrar div
            $("#div-dt-exchange_rate").removeAttr("style");
            $("#dt-exchange_rate").attr("required", "true");    // agregar required
        }
        $("#dt-start_date").val($(this).data("service_start_date"));
        $("#dt-due_date").val($(this).data("service_due_date"));
        $("#dt-code").val($(this).data("project_code"));
        $("#dt-name").val($(this).data("project_name"));
        $("#dt-project_type_id").selectpicker("val", $(this).attr("data-project_type_id"));
        $("#dt-warranty").val($(this).data("project_warranty"));
        $("#dt-sector").selectpicker("val", $(this).attr("data-project_sector"));
        $("#dt-product").selectpicker("val", $(this).attr("data-project_product"));
        $("#dt-service_status_id").selectpicker("val", $(this).attr("data-service_status_id"));

        // ocultar div
        $("#div-dt-customer_id").css("display", "none");
        $("#dt-customer_id").removeAttr("required");  // para poder pasar el check validity

        $("#modalCreateUpdate").modal("show");  // mostrar el formulario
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
                url = globalUrl + 'update/' + $('#dt-project_id').val();
                store_update(url);
                break;
        }
    });

    // DELETE MODAL
    $("#datatableGeneral tbody").on("click", ".deleteBtn", function (e) {
        let user_id = $(this).attr("data-project_id");
        // confirmacion
        confirmation_sweetAlert("Deseas continuar?", "Se procederá a eliminar el registro de la base de datos", "warning")
            .then(function (isConfirm) {
                if (isConfirm.value) {
                    // enviando el parametro de la data que se procede a delete
                    destroy(user_id);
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
            .then(parseJSON)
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
            })
            .finally(() => {
            });
    }


    // - - - - - - - - - - LIMPIAR CAMPOS - - - - - - - - - -
    function Clearform() {
        $("#dt-project_id").val("");
        $("#dt-customer_id").selectpicker("val", "");
        $("#dt-amount").val("");
        $("#dt-currency_id").selectpicker("val", "");
        $("#dt-exchange_rate").val("");
        $("#dt-start_date").val("");
        $("#dt-due_date").val("");
        $("#dt-contract").val("");
        $("#dt-code").val("");
        $("#dt-name").val("");
        $("#dt-warranty").val("");
        $("#dt-project_type_id").selectpicker("val", "1");
        $("#dt-sector").selectpicker("val", "1");
        $("#dt-product").selectpicker("val", "1");
    }

    // on change currencies
    $("#dt-currency_id").on('change', function () {
        const id = $(this).val();
        if (id == '1') {
            // ocultar div
            $("#div-dt-exchange_rate").css("display", "none");
            $("#dt-exchange_rate").removeAttr("required");  // para poder pasar el check validity
        }
        else {
            // mostrar div
            $("#div-dt-exchange_rate").removeAttr("style");
            $("#dt-exchange_rate").attr("required", "true");    // agregar required
        }
    });

    cb_customers();
    cb_currencies();
    cb_project_types();
    cb_service_statuses();

    function cleardetails() {
        $("#txt_1").val("");
        $("#txt_2").val("");
        $("#txt_3").val("");
        $("#txt_4").val("");
        $("#txt_5").val("");
        $("#txt_6").val("");
        $("#txt_7").val("");
        $("#txt_8").val("");
        $("#txt_9").val("");
        $("#txt_10").val("");
    }
});
