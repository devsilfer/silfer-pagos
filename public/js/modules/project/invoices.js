import { checkStatus, parseJSON, storeupdateMessageInvoice, returnMessage } from '../../global_functions/responses.js';
import { cb_currencies2 } from '../../global_functions/combobox.js';
import { init_selectpicker } from '../../global_functions/selectpicker.js';
import { confirmation_sweetAlert } from '../../global_functions/notifications.js'

$(document).ready(function () {

    const globalUrl = "/project/invoices/";
    var dt_project_id = '';

    $("#datatableGeneral tbody").on("click", ".btnInvoices", function (e) {

        // Establecer datos
        $("#dt-project_id").val($(this).data("project_id"));

        dt_project_id = $(this).data("project_id");
        table_invoice.ajax.reload();

        $("#modal_invoice").modal("show");  // mostrar el formulario
    });

    const tableName_invoice = "Facturas";

    //LISTAR DATATABLE
    var table_invoice = $('#datatableGeneral_invoice').DataTable({
        createdRow: function (row, data, index) {
            $(this).find('thead').first().addClass('table-primary');
            $(this).removeClass("dataTable");
        },
        order: [],
        ajax: {
            headers: { "X-CSRF-TOKEN": $('input[name="_token"]').val() },
            type: 'POST',
            url: '/project/invoices/list',
            data: function (d) {
                d.dt_project_id = dt_project_id;
            },
        },
        searching: false,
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
        ],
        columns: [
            { data: 'code', className: "text-center align-middle" },
            { data: 'delivery_date', className: "text-center align-middle" },
            { data: 'expiration_date', className: "text-center align-middle" },
            { data: 'amount', className: "text-center align-middle",
                render: function (data, type, all, meta) {
                    return all.currency_symbol + ' ' + all.amount;
                },
            },
            { data: 'amount_paid', className: "text-center align-middle",
                render: function (data, type, all, meta) {
                    return all.currency_symbol + ' ' + all.amount_paid;
                },
            },
            { data: 'deduction_amount', className: "text-center align-middle",
                render: function (data, type, all, meta) {
                    return all.currency_symbol + ' ' + all.deduction_amount;
                },
            },
            { data: 'retention_amount', className: "text-center align-middle",
                render: function (data, type, all, meta) {
                    return all.currency_symbol + ' ' + all.retention_amount;
                },
            },
            { data: "link", className: "text-center align-middle", sortable: false,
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
                            <a href="/proyectos/factura/${all.invoice_id}" class="btn btn-info shadow btn-xs sharp me-1" 
                            data-bs-placement="top"
                            target="_blank"
                            title="Ver Factura">
                            <i class="fa-regular fa-eye"></i>
                            </a>
                        </div>
                    `;
                    }

                },
            },
            { data: "invoice_id", className: "text-center noExport", sortable: false, searchable: false,
                render: function (data, type, all, meta) {
                    return `
                            <div class="d-flex justify-content-center">

                                <a href="javascript:void(0);" class="editBtn btn btn-warning shadow btn-xs sharp me-1"
                                    data-invoice_id="${all.invoice_id}"
                                    data-project_id="${all.project_id}"
                                    data-code="${all.code}"
                                    data-amount="${all.amount}"
                                    data-currency_id="${all.currency_id}"
                                    data-exchange_rate="${all.exchange_rate}"
                                    data-delivery_date="${all.delivery_date}"
                                    data-expiration_date="${all.expiration_date}"
                                    data-amount_paid="${all.amount_paid}"
                                    data-deduction_amount="${all.deduction_amount}"
                                    data-retention_amount="${all.retention_amount}"
                                    data-link="${all.link}"
                                    data-bs-placement="top"
                                title="Editar registro">
                                <i class="fas fa-pencil-alt"></i>
                                </a>

                                <a href="javascript:void(0);" class="deleteBtn btn btn-danger shadow btn-xs sharp"
                                    data-invoice_id="${all.invoice_id}"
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
    $("#btnCreateModal_invoice").click(function () {
        // change value
        $("#btnCreateUpdate_invoice").val("Create");
        $("#btnCreateUpdate_invoice").html("Guardar");
        $("#modalCreateUpdateLabel_invoice").html("Registrar datos de la factura");

        // mostrar div
        $("#div-dt-customer_id").removeAttr("style");
        $("#dt-customer_id").attr("required", "true");    // agregar required
        // ocultar div
        $("#div-dt-exchange_rate2").css("display", "none");
        $("#dt-exchange_rate2").removeAttr("required");  // para poder pasar el check validity

        $('#dt-currency_id').selectpicker('val', '1');

        // Clearform();    // limpiar el formulario
        $("#modalCreateUpdate_invoice").modal("show");  // mostrar el formulario
    });


    // UPDATE MODAL
    $("#datatableGeneral_invoice tbody").on("click", ".editBtn", function (e) {
        Clearform()
        // change value
        $("#btnCreateUpdate_invoice").val("Update");
        $("#btnCreateUpdate_invoice").text("Actualizar");
        $("#modalCreateUpdateLabel_invoice").text("Actualizar datos de la Factura");

        // Establecer datos
        $("#dt-invoice_id").val($(this).data("invoice_id"));
        $("#dt-project_id").val($(this).data("project_id"));
        $("#dt-code2").val($(this).data("code"));
        $("#dt-amount2").val($(this).data("amount"));
        if ($(this).data("currency_id2") == "1") {   // 1 = soles
            // ocultar div
            $("#div-dt-exchange_rate2").css("display", "none");
            $("#dt-exchange_rate2").removeAttr("required");  // para poder pasar el check validity
        } else {
            // mostrar div
            $("#div-dt-exchange_rate2").removeAttr("style");
            $("#dt-exchange_rate2").attr("required", "true");    // agregar required
        }
        $("#dt-currency_id2").selectpicker("val", $(this).attr("data-currency_id"));
        $("#dt-exchange_rate2").val($(this).data("exchange_rate"));
        $("#dt-delivery_date").val($(this).data("delivery_date"));
        $("#dt-expiration_date").val($(this).data("expiration_date"));
        $("#dt-amount_paid").val($(this).data("amount_paid"));
        $("#dt-deduction_amount").val($(this).data("deduction_amount"));
        $("#dt-retention_amount").val($(this).data("retention_amount"));

        $("#modalCreateUpdate_invoice ").modal("show");  // mostrar el formulario
    });


    // FUNCION CREATE O UPDATE
    let valbtn = "";
    let url = '';

    $("#btnCreateUpdate_invoice").on("click", function (e) {
        valbtn = $("#btnCreateUpdate_invoice").val()

        switch (valbtn) {
            case "Create":
                url = globalUrl + 'store';
                store_update(url);
                break;
            case "Update":
                url = globalUrl + 'update/' + $('#dt-invoice_id').val();
                store_update(url);
                break;
        }
    });


    // DELETE MODAL
    $("#datatableGeneral_invoice tbody").on("click", ".deleteBtn", function (e) {
        let invoice_id = $(this).attr("data-invoice_id");
        // confirmacion
        confirmation_sweetAlert("Deseas continuar?", "Se procederá a eliminar el registro de la base de datos", "warning")
            .then(function (isConfirm) {
                if (isConfirm.value) {
                    // enviando el parametro de la data que se procede a delete
                    destroy(invoice_id);
                } else {
                    console.log("Cancelado");
                }
            });
    });

    // - - - - - - - - - - F U N C I O N E S - - - - - - - - - -

    function store_update(url) {
        $('#btnCreateUpdate_invoice').addClass('disabled');

        const formData = new FormData(document.getElementById('formModal2'));

        // Agregar customer_id e project_id al formData
        formData.append('dt-customer_id', $('#dt-customer_id').val());
        formData.append('dt-project_id', $('#dt-project_id').val());

        fetch(url, {
            method: 'POST',
            body: formData
        })
        .then(checkStatus).then(parseJSON)
        .then(storeupdateMessageInvoice)
        .then(() => {
            table_invoice.ajax.reload();
        })
        .catch(error => {
            console.error('Error:', error);
        })
        .finally(() => {
            setTimeout(function () { $('#btnCreateUpdate_invoice').removeClass('disabled'); }, 1000);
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
                table_invoice.ajax.reload();
            })
            .catch(error => {
                console.error('Error:', error);
            })
            .finally(() => {
            });
    }


    // - - - - - - - - - - LIMPIAR CAMPOS - - - - - - - - - -
    function Clearform() {
        $("#dt-invoice_id").val("");
        $("#dt-code2").val("");
        $("#dt-amount2").val("");
        $("#dt-currency_id2").selectpicker("val", "");
        $("#dt-exchange_rate2").val("");
        $("#dt-delivery_date").val("");
        $("#dt-expiration_date").val("");
        $("#dt-amount_paid").val("");
        $("#dt-link").val("");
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


    cb_currencies2();
});
