import { checkStatus, parseJSON, storeupdateMessage, returnMessage } from '../../global_functions/responses.js';
import { cb_contacts, cb_currencies, cb_customers, cb_investigation_services_by_customer_id } from '../../global_functions/combobox.js';
import { init_selectpicker } from '../../global_functions/selectpicker.js';
import { confirmation_sweetAlert } from '../../global_functions/notifications.js'
import { notification_toast_r } from '../../global_functions/notifications.js'

$(document).ready(function () {

    init_selectpicker();

    const tableName = "Comisiones";
    const globalUrl = "/investigation/payouts/";
    var dt_investigation_id = 'all';

    //LISTAR DATATABLE
    var table = $('#datatableGeneral').DataTable({
        createdRow: function (row, data, index) {
            $(this).find('thead').first().addClass('table-primary');
            $(this).removeClass("dataTable");
        },
        order: [],
        ajax: {
            headers: { "X-CSRF-TOKEN": $('input[name="_token"]').val() },
            type: 'POST',
            url: globalUrl + 'list',
            data: function (d) {
                d.dt_investigation_id = dt_investigation_id;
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
            { data: 'date', className: "text-center align-middle" },
            { data: 'investigation_type_name', className: "text-center align-middle" },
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
            { data: 'amount2', className: "text-center align-middle" },
            { data: "voucher", className: "text-center align-middle",
                render: function (data, type, all, meta) {
                    if (all.voucher == "--") {
                        return `
                        <div class="d-flex justify-content-center">
                            <a href="javascript:void(0);" class="btn btn-warning shadow btn-xs sharp disabled"
                            data-bs-placement="top"
                            title="No hay voucher">
                            <i class="fas fa-file-arrow-up fa-lg"></i>
                            </a>
                        </div>
                        `;
                    } else {
                        return `
                        <div class="d-flex justify-content-center">
                            <a href="/voucherGasto/${all.payout_id}" class="btn btn-info shadow btn-xs sharp"
                            data-payout_id="${all.payout_id}"
                            target="_blank"
                            data-bs-placement="top"
                            title="Ver Voucher">
                            <i class="fas fa-file-lines fa-lg"></i>
                            </a>
                        </div>
                        `;
                    }
                },
            },
            { data: "status", sortable: false, className: "text-center align-middle",
                render: function (data, type, all, meta) {
                    if (all.status == "0") {
                        return `<span class="badge bg-danger">Anulado</span>`;
                    } else if (all.status == "1") {
                        return `<span class="badge bg-success">Pagado</span>`;
                    } else if (all.status == "2") {
                        return `<span class="badge bg-warning">Pendiente</span>`;
                    }
                },
            },
            // { data: 'description', className: "text-center align-middle" },
            { data: "payout_id", className: "text-center noExport", sortable: false, searchable: false,
                render: function (data, type, all, meta) {
                    return `
                            <div class="d-flex justify-content-center">
                                
                                <a href="javascript:void(0);" class="editBtn btn btn-warning shadow btn-xs sharp me-1"
                                data-payout_id="${all.payout_id}"
                                data-code="${all.code}"
                                data-date="${all.date}"
                                data-amount="${all.amount}"
                                data-exchange_rate="${all.exchange_rate}"
                                data-status="${all.status}"
                                data-description="${all.description}"
                                data-service_id="${all.service_id}"
                                data-investigation_id="${all.investigation_id}"
                                data-currency_id="${all.currency_id}"
                                data-currency_name="${all.currency_name}"
                                data-currency_symbol="${all.currency_symbol}"
                                data-currency_country="${all.currency_country}"
                                data-contact_id="${all.contact_id}"
                                data-contact_email="${all.contact_email}"
                                data-contact_identification_type="${all.contact_identification_type}"
                                data-contact_identification_number="${all.contact_identification_number}"
                                data-contact_firstname="${all.contact_firstname}"
                                data-contact_lastname="${all.contact_lastname}"
                                data-contact_is_company="${all.contact_is_company}"
                                data-contact_vat="${all.contact_vat}"
                                data-contact_company_name="${all.contact_company_name}"
                                data-contact_company_abbreviation="${all.contact_company_abbreviation}"
                                data-bs-placement="top"
                                title="Editar registro">
                                <i class="fas fa-pencil-alt"></i>
                                </a>
                                
                                <a href="javascript:void(0);" class="deleteBtn btn btn-danger shadow btn-xs sharp"
                                    data-payout_id="${all.payout_id}"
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
    $("#btnCreateModal").click(function () {
        // validar si estan seleccionados customer y servicio de investigación
        const customer_id = $('#dt-customer_id').val();
        const investigation_id = $('#dt-investigation_id').val();

        if (customer_id == null || customer_id == '' || investigation_id == null || investigation_id == '') {
            notification_toast_r("warning", 'Debe seleccionar un cliente y un servicio', "Advertencia!");
            return;
        }

        // change value
        $("#btnCreateUpdate").val("Create");
        $("#btnCreateUpdate").html("Guardar");
        $("#modalCreateUpdateLabel").html("Registrar datos de la Comisión");

        // mostrar div
        $("#div-dt-customer_id").removeAttr("style");
        $("#dt-customer_id").attr("required", "true");    // agregar required
        // ocultar div
        $("#div-dt-exchange_rate").css("display", "none");
        $("#dt-exchange_rate").removeAttr("required");  // para poder pasar el check validity


        Clearform();    // limpiar el formulario
        // Obtener la fecha y hora actual en UTC
        var fechaHoraActualUTC = new Date();
        // Ajustar la fecha y hora según el desplazamiento UTC -5
        fechaHoraActualUTC.setHours(fechaHoraActualUTC.getHours() - 5);
        // Convertir la fecha y hora a formato ISO y obtener solo los primeros 16 caracteres
        var fechaHoraISO = fechaHoraActualUTC.toISOString().slice(0, 16);
        // Establecer el valor del campo de entrada
        $('#dt-date').val(fechaHoraISO);

        $('#dt-currency_id').selectpicker('val','1');

        $("#modalCreateUpdate").modal("show");  // mostrar el formulario
    });


    // UPDATE MODAL
    $("#datatableGeneral tbody").on("click", ".editBtn", function (e) {
        Clearform()
        // change value
        $("#btnCreateUpdate").val("Update");
        $("#btnCreateUpdate").text("Actualizar");
        $("#modalCreateUpdateLabel").text("Actualizar datos de la Comisión");

        // Establecer datos
        $("#dt-payout_id").val($(this).data("payout_id"));
        $("#dt-contact_id").selectpicker("val", $(this).attr("data-contact_id"));
        $("#dt-payout_type_id").selectpicker("val", $(this).attr("data-payout_type_id"));
        $("#dt-code").val($(this).data("code"));
        if ($(this).data("currency_id") == "1") {   // 1 = soles
            // ocultar div
            $("#div-dt-exchange_rate").css("display", "none");
            $("#dt-exchange_rate").removeAttr("required");  // para poder pasar el check validity
        } else {
            // mostrar div
            $("#div-dt-exchange_rate").removeAttr("style");
            $("#dt-exchange_rate").attr("required", "true");    // agregar required
        }
        $("#dt-date").val($(this).data("date"));
        $("#dt-amount").val($(this).data("amount"));
        $("#dt-currency_id").selectpicker("val", $(this).attr("data-currency_id"));
        $("#dt-exchange_rate").val($(this).data("exchange_rate"));
        $("#dt-status").selectpicker("val", $(this).attr("data-status"));
        $("#dt-description").val($(this).data("description"));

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
                url = globalUrl + 'update/' + $('#dt-payout_id').val();
                store_update(url);
                break;
        }
    });

    // DELETE MODAL
    $("#datatableGeneral tbody").on("click", ".deleteBtn", function (e) {
        let payout_id = $(this).attr("data-payout_id");
        // confirmacion
        confirmation_sweetAlert("Deseas continuar?", "Se procederá a eliminar el registro de la base de datos", "warning")
            .then(function (isConfirm) {
                if (isConfirm.value) {
                    // enviando el parametro de la data que se procede a delete
                    destroy(payout_id);
                } else {
                    console.log("Cancelado");
                }
            });
    });


    // - - - - - - - - - - F U N C I O N E S - - - - - - - - - -

    function store_update(url) {
        $('#btnCreateUpdate').addClass('disabled');

        const formData = new FormData(document.getElementById('formModal'));

        // Agregar customer_id e investigation_id al formData
        formData.append('dt-customer_id', $('#dt-customer_id').val());
        formData.append('dt-investigation_id', $('#dt-investigation_id').val());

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
            })
            .finally(() => {

            });
    }


    // - - - - - - - - - - LIMPIAR CAMPOS - - - - - - - - - -
    function Clearform() {
        $("#dt-contact_id").selectpicker("val", "");
        $("#dt-date").val("");
        $("#dt-amount").val("");
        $("#dt-currency_id").selectpicker("val", "");
        $("#dt-exchange_rate").val("");
        $("#dt-status").selectpicker("val", "1");
        $("#dt-voucher").val("");
        $("#dt-description").val("");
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


    // on change customers
    $("#dt-customer_id").on('change', function () {
        const id = $(this).val();
        cb_investigation_services_by_customer_id(id);
        dt_investigation_id = 'all';
        table.ajax.reload();
        // update URL
        url_customer_id = id;
        url_investigation_id = '';
        updateURL();
    });

    // on change investigation services
    $("#dt-investigation_id").on('change', function () {
        const id = $(this).val();
        dt_investigation_id = id;
        table.ajax.reload();
        // update URL
        url_investigation_id = id;
        updateURL();
    });


    function updateURL() {
        let options = '';
        if (url_customer_id != '') {
            if (options == '') {
                options += '?customer_id=' + url_customer_id;
            }
            else {
                options += '&customer_id=' + url_customer_id;
            }
        }
        if (url_investigation_id != '') {
            if (options == '') {
                options += '?investigation_id=' + url_investigation_id;
            }
            else {
                options += '&investigation_id=' + url_investigation_id;
            }
        }

        // change URL
        if (history.pushState) {
            var newurl = window.location.protocol + "//" + window.location.host + window.location.pathname + options;
            window.history.pushState({ path: newurl }, '', newurl);
        }

    }



    // OBTENER PARAMETROS

    // Obtener la URL actual
    var urlBrowser = new URL(window.location.href);

    // Obtener el valor del parámetro 'orden'
    var url_customer_id = urlBrowser.searchParams.get('customer_id');
    var url_investigation_id = urlBrowser.searchParams.get('investigation_id');

    // Comprobar si el parámetro 'orden' tiene un valor
    if (url_customer_id == null) { url_customer_id = ''; }
    if (url_investigation_id == null) { url_investigation_id = ''; }

    cb_customers(url_customer_id);
    if (url_customer_id != '') {
        cb_investigation_services_by_customer_id(url_customer_id, url_investigation_id);
        if (url_investigation_id != '') {
            dt_investigation_id = url_investigation_id;
            table.ajax.reload();
        }
    }
    cb_contacts();
    cb_currencies();
});
