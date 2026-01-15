import { checkStatus, parseJSON, storeupdateMessage, returnMessage } from '../../global_functions/responses.js';
import { cb_customers, cb_currencies, cb_investigation_types, cb_institutions, cb_careers, cb_careers2, cb_degrees, cb_service_statuses } from '../../global_functions/combobox.js';
import { init_selectpicker } from '../../global_functions/selectpicker.js';
import { confirmation_sweetAlert } from '../../global_functions/notifications.js'

$(document).ready(function () {

    init_selectpicker();

    const tableName = "Servicios de Investigación";
    const globalUrl = "/investigation/services/";

    // Obtener el dominio actual
    const currentDomain = window.location.protocol + "//" + window.location.host;
    var dt_comisionista = "all", dt_institucion = "all", dt_estado = "all", dt_saldo = "all";

    // LISTAR DATATABLE
    var table = $('#datatableGeneral').DataTable({
        createdRow: function (row, data, index) {
            $(this).find('thead').first().addClass('table-primary');
            $(this).removeClass("dataTable");
        },
        order: [],
        ajax: {
            headers: { "X-CSRF-TOKEN": $('input[name="_token"]').val() },
            type: "POST",
            url: globalUrl + 'list',
            data: function (d) {
                d.comisionista = dt_comisionista;
                d.institucion = dt_institucion;
                d.estado = dt_estado;
                d.saldo = dt_saldo;
            },
        },
        searching: true,
        dom: "Bfrtip",
        select: false,
        lengthChange: false,
        responsive: true,
        pageLength: 15,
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
                title: function () {
                    return (
                        "Servicios de Investigación"
                    );
                },
                type: "button",
                orientation: "landscape",
                className: "btn btn-sm btn-arounded",
                exportOptions: {
                    columns: ":visible",
                    orthogonal: "print",
                },
                customize: function (xlsx) {
                    var sheet = xlsx.xl.worksheets["sheet1.xml"];
                    
                    var rowCount = 0;
                    $("row c", sheet).each(function () {
                        var row = this;
                        if (rowCount == 0) {
                            $('c[r="A1"]', sheet).attr("s", "51");
                        }
                        // Centrar el titulo
                        
                        var cellValue = $(this).text();
                        
                        // Verifica si el valor de la celda es "Lunes" y aplica un estilo de fondo.
                        if ( cellValue === "#" || cellValue === "Identificación" || cellValue === "Contacto" || cellValue === "Fecha de Servicio" || cellValue === "Fecha de Pago" || cellValue === "Tipo de Investigación" || cellValue === "Estado Servicio") {
                            $(this).attr("s", "47"); // Aplica un estilo con fondo de color.
                            $(this).css('font-size', '14px');
                        } else if ( cellValue === "Monto Total" || cellValue === "Pagado" || cellValue === "Comisiones") {
                            $(this).attr("s", "42");
                        } else {
                            $(this).attr('s', '25');
                        }
                    });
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
            // { data: 'service_due_date', className: "text-center align-middle" },
            { data: 'service_amount', className: "text-center align-middle",
                render: function (data, type, all, meta) {
                    return all.currency_symbol + ' ' + all.service_amount2;
                },
            },
            { data: 'payment_status', className: "text-center align-middle" },
            { data: 'investigation_type_name', className: "text-center align-middle" },
            { data: "service_status_name", sortable: false, className: "text-center align-middle",
                render: function (data, type, all, meta) {
                    return `<span class="badge" style="background-color: ${all.service_status_color};">${all.service_status_name}</span>`;
                },
            },
            { data: "investigation_id", className: "text-center align-middle no-export", sortable: false,
                render: function (data, type, all, meta) {
                    return `
                        <div class="d-flex justify-content-center">
                            <a href="javascript:void(0);" class="detailBtn btn btn-dark shadow btn-xs sharp"
                                data-investigation_id="${all.investigation_id}"
                                data-service_id="${all.service_id}"
                                data-service_amount="${all.service_amount}"
                                data-service_exchange_rate="${all.service_exchange_rate}"
                                data-currency_id="${all.currency_id}"
                                data-currency_name="${all.currency_name}"
                                data-currency_symbol="${all.currency_symbol}"
                                data-service_start_date="${all.service_start_date}"
                                data-service_due_date="${all.service_due_date}"
                                data-contract="${all.contract}"
                                data-comment="${all.comment}"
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
                                data-investigation_type_id="${all.investigation_type_id}"
                                data-investigation_type_name="${all.investigation_type_name}"
                                data-institution_id="${all.institution_id}"
                                data-institution_name="${all.institution_name}"
                                data-institution_vat="${all.institution_vat}"
                                data-institution_abbreviation="${all.institution_abbreviation}"
                                data-current_career_id="${all.current_career_id}"
                                data-current_career_name="${all.current_career_name}"
                                data-desired_career_id="${all.desired_career_id}"
                                data-desired_career_name="${all.desired_career_name}"
                                data-current_degree_id="${all.current_degree_id}"
                                data-current_degree_name="${all.current_degree_name}"
                                data-desired_degree_id="${all.desired_degree_id}"
                                data-desired_degree_name="${all.desired_degree_name}"
                                data-total_pagos="${all.total_pagos}"
                                data-total_comisiones="${all.total_comisiones}"
                                data-payment_status="${all.payment_status}"
                                data-bs-placement="top"
                                title="Ver Detalle deL Servicio">
                                <i class="fas fa-eye"></i>
                            </a>
                        </div>
                    `;
                },
            },
            { data: "investigation_id", className: "text-center no-export align-middle",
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
                        <a href="/contract/${all.investigation_id}" class="btn btn-dark shadow btn-xs sharp me-1"
                            data-investigation_id="${all.investigation_id}"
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
            { data: "investigation_id", className: "text-center no-export align-middle", sortable: false,
                render: function (data, type, all, meta) {
                    return `
                        <div class="d-flex justify-content-center">
                            <a class="btn btn-dark shadow btn-xs sharp"
                            href="${currentDomain}/investigation/payments?customer_id=${all.customer_id}&investigation_id=${all.investigation_id}"
                            target="_blank"
                            data-bs-placement="top"
                            title="Pagos">
                            <i class="fas fa-money-check-dollar"></i>
                            </a>
                        </div>
                    `;
                },
            },
            { data: "investigation_id", className: "text-center no-export align-middle", sortable: false,
                render: function (data, type, all, meta) {
                    return `
                        <div class="d-flex justify-content-center">
                            <a class="btn btn-dark shadow btn-xs sharp"
                            href="${currentDomain}/investigation/payouts?customer_id=${all.customer_id}&investigation_id=${all.investigation_id}"
                            target="_blank"
                            data-bs-placement="top"
                            title="Comisiones">
                            <i class="fas fa-money-check-dollar"></i>
                            </a>
                        </div>
                    `;
                },
            },
            // { data: 'institution_name', className: "text-center align-middle" },
            // { data: 'career_name', className: "text-center align-middle" },
            // { data: 'desired_degree_name', className: "text-center align-middle" },
            { data: "investigation_id", className: "text-center no-export align-middle", sortable: false,
                render: function (data, type, all, meta) {
                    return `
                        <div class="d-flex justify-content-center">
                            <a href="javascript:void(0);" class="editBtn btn btn-warning shadow btn-xs sharp me-2"
                            data-investigation_id="${all.investigation_id}"
                            data-service_id="${all.service_id}"
                            data-investigation_type_id="${all.investigation_type_id}"
                            data-institution_id="${all.institution_id}"
                            data-current_career_id="${all.current_career_id}"
                            data-desired_career_id="${all.desired_career_id}"
                            data-current_degree_id="${all.current_degree_id}"
                            data-desired_degree_id="${all.desired_degree_id}"
                            data-service_amount="${all.service_amount}"
                            data-comment="${all.comment}"
                            data-currency_id="${all.currency_id}"
                            data-service_exchange_rate="${all.service_exchange_rate}"
                            data-service_start_date="${all.service_start_date}"
                            data-service_due_date="${all.service_due_date}"
                            data-service_status_id="${all.service_status_id}"
                            data-total_pagos="${all.total_pagos}"
                            data-total_comisiones="${all.total_comisiones}"
                            data-bs-placement="top"
                            title="Editar registro">
                            <i class="fas fa-pencil-alt"></i>
                            </a>
                            
                            <a href="javascript:void(0);" class="deleteBtn btn btn-danger shadow btn-xs sharp"
                            data-investigation_id="${all.investigation_id}"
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

    $(document).on("change", "#txt-comisionista", function () {
        dt_comisionista = $(this).val();
        table.ajax.reload();
    });

    $(document).on("change", "#txt-institucion", function () {
        dt_institucion = $(this).val();
        table.ajax.reload();
    });

    $(document).on("change", "#txt-estado", function () {
        dt_estado = $(this).val();
        table.ajax.reload();
    });

    $(document).on("change", "#txt-saldo", function () {
        dt_saldo = $(this).val();
        table.ajax.reload();
    });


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

        // $("#modalCreateUpdate").modal("show");  // mostrar el formulario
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
        $("#txt_2").val($(this).data("service_amount"));
        $("#txt_3").val($(this).data("currency_symbol")+" "+$(this).data("total_pagos"));
        $("#txt_4").val($(this).data("currency_symbol")+" "+$(this).data("total_comisiones"));
        $("#txt_5").val($(this).data("service_start_date"));
        $("#txt_6").val($(this).data("service_due_date"));
        $("#txt_7").val($(this).data("investigation_type_name"));
        $("#txt_8").val($(this).data("institution_name"));
        $("#txt_9").val($(this).data("career_name"));
        $("#txt_10").val($(this).data("current_degree_name"));
        $("#txt_11").val($(this).data("desired_degree_name"));
        $("#txt_12").val($(this).data("service_status_name"));
        $("#txt_13").val($(this).data("comment"));

        // ocultar div
        $("#div-dt-customer_id").css("display", "none");
        $("#dt-customer_id").removeAttr("required");  // para poder pasar el check validity

        $("#modalDetail").modal("show");  // mostrar el formulario
    });

    // UPDATE MODAL
    $("#datatableGeneral tbody").on("click", ".editBtn", function (e) {
        Clearform()
        // change value
        $("#btnCreateUpdate").val("Update");
        $("#btnCreateUpdate").text("Actualizar");
        $("#modalCreateUpdateLabel").text("Actualizar datos del Servicio");

        // Establecer datos
        $("#dt-investigation_id").val($(this).data("investigation_id"));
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
        $("#dt-investigation_type_id").selectpicker("val", $(this).attr("data-investigation_type_id"));
        $("#dt-institution_id").selectpicker("val", $(this).attr("data-institution_id"));
        $("#dt-current_career_id").selectpicker("val", $(this).attr("data-current_career_id"));
        $("#dt-desired_career_id").selectpicker("val", $(this).attr("data-desired_career_id"));
        $("#dt-current_degree_id").selectpicker("val", $(this).attr("data-current_degree_id"));
        $("#dt-desired_degree_id").selectpicker("val", $(this).attr("data-desired_degree_id"));
        $("#dt-service_status_id").selectpicker("val", $(this).attr("data-service_status_id"));
        $("#dt-comment").val($(this).data("comment"));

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
                url = globalUrl + 'update/' + $('#dt-investigation_id').val();
                store_update(url);
                break;
        }
    });

    // DELETE MODAL
    $("#datatableGeneral tbody").on("click", ".deleteBtn", function (e) {
        let user_id = $(this).attr("data-investigation_id");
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

    select_comisionistas();
    select_instituciones();
    select_estados();

    // - - - - - - - - - - F U N C I O N E S - - - - - - - - - -
    function select_comisionistas() {
        fetch('/get_all_comisionistas')
        .then(checkStatus).then(parseJSON)
        .then(data => {
            $("#txt-comisionista").find("option").remove().end() // delete options
            $("#txt-comisionista").append('<option selected disabled value="">Seleccione opción</option>');
            $("#txt-comisionista").append(`<option value="all" data-customer_name="Todos">Todos</option>`);
            data.forEach((item) => {
                $("#txt-comisionista").append(
                    `<option
                    value="${item.contact_id}" 
                    data-subtext="${item.identification_type}: ${item.identification_number}"
                    data-customer_name="${item.customer_name}"
                    > ${item.lastname}, ${item.firstname}</option>`
                );
            });
            $("#txt-comisionista").selectpicker("refresh");
        })
        .catch(error => {
            console.error('Error:', error);
        });
    }

    function select_instituciones() {
        fetch('/get_all/institutions')
        .then(checkStatus).then(parseJSON)
        .then(data => {
            $("#txt-institucion").find("option").remove().end() // delete options
            $("#txt-institucion").append('<option selected disabled value="">Seleccione opción</option>');
            $("#txt-institucion").append(`<option value="all" data-customer_name="Todos">Todos</option>`);
            data.forEach((item) => {
                $("#txt-institucion").append(`<option value="${item.id}">${item.name}</option>`);
            });
            $("#txt-institucion").selectpicker("refresh");
        })
        .catch(error => {
            console.error('Error:', error);
        });
    }

    function select_estados() {
        fetch('/get_all/service_statuses')
        .then(checkStatus).then(parseJSON)
        .then(data => {
            $("#txt-estado").find("option").remove().end() // delete options
            $("#txt-estado").append('<option selected disabled value="">Seleccione opción</option>');
            $("#txt-estado").append(`<option value="all" data-customer_name="Todos">Todos</option>`);
            data.forEach((item) => {
                $("#txt-estado").append(`<option value="${item.id}">${item.name}</option>`);
            });
            $("#txt-estado").selectpicker("refresh");
        })
        .catch(error => {
            console.error('Error:', error);
        });
    }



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
        $("#dt-investigation_id").val("");
        $("#dt-customer_id").selectpicker("val", "");
        $("#dt-amount").val("");
        $("#dt-currency_id").selectpicker("val", "");
        $("#dt-exchange_rate").val("");
        $("#dt-start_date").val("");
        $("#dt-due_date").val("");
        $("#dt-investigation_type_id").selectpicker("val", "");
        $("#dt-institution_id").selectpicker("val", "");
        $("#dt-current_career_id").selectpicker("val", "");
        $("#dt-desired_career_id").selectpicker("val", "");
        $("#dt-current_degree_id").selectpicker("val", "");
        $("#dt-desired_degree_id").selectpicker("val", "");
        $("#dt-contract").val("");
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
    cb_investigation_types();
    cb_institutions();
    cb_careers();
    cb_careers2();
    cb_degrees('current');
    cb_degrees('desired');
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
        $("#txt_11").val("");
        $("#txt_12").val("");
    }
});
