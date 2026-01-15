import { checkStatus, parseJSON, storeupdateMessage, returnMessage } from '../../global_functions/responses.js';
import { confirmation_sweetAlert } from '../../global_functions/notifications.js';
import { cb_areas, cb_areas2, cb_payment_types, cb_customers2, cb_services_by_customer_id, cb_expense_types  } from '../../global_functions/combobox.js';
$(document).ready(function () {

    const tableName = "Gastos";
    const globalUrl = "/expense/expenses/";

    var dt_start_date = "all", dt_due_date = "all", dt_area_id = "all";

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
            data: function (d) {
                d.start_date = dt_start_date;
                d.due_date = dt_due_date;
                d.area_id = dt_area_id;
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
            { data: 'payment_date2', className: 'text-center align-middle p-1' },
            { data: 'name_area', className: 'text-center align-middle p-1' },
            { data: 'name_expense_type', className: 'text-center align-middle p-1' },
            { data: 'name_expense', className: 'text-center align-middle p-1' },
            { data: 'amount2', className: 'text-center align-middle p-1' },
            { data: 'due_date2', className: 'text-center align-middle p-1' },
            { data: "idexpense", className: "text-center align-middle",
                render: function (data, type, all, meta) {
                    if (all.document == "--" || all.document == null) {
                        return `
                            <div class="d-flex justify-content-center">
                                --
                            </div>
                        `;
                    } else {
                        return `
                            <div class="d-flex justify-content-center">
                                <a href="/viewDocumentExpense/${all.idexpense}" class="btn btn-dark shadow btn-xs sharp me-1"
                                    data-idexpense="${all.idexpense}"
                                    target="_blank"
                                    data-bs-placement="top"
                                    title="Ver Docuemnto">
                                    <i class="fas fa-file-lines fa-lg"></i>
                                </a>
                            </div>
                        `;
                    }
                },
            },
            { data: 'idexpense', className: 'text-center align-middle', sortable: false,
                render: function (data, type, all, meta) {
                    return `
                        <div class="d-flex justify-content-center">
                            <a href="javascript:void(0);" class="editBtn btn btn-warning shadow btn-xs sharp me-1"
                                data-idexpense="${all.idexpense}"
                                data-idexpensetype="${all.idexpensetype}"
                                data-idarea="${all.idarea}"
                                data-idservice="${all.idservice}"
                                data-idpaymenttype="${all.idpaymenttype}"
                                data-idcustomer="${all.idcustomer}"
                                data-name_expense="${all.name_expense}"
                                data-date="${all.date}"
                                data-amount="${all.amount}"
                                data-status="${all.status}"
                                data-description="${all.description}"
                                data-bs-placement="top"
                                title="Editar registro">
                                <i class="fas fa-pencil-alt"></i>
                            </a>

                            <a href="javascript:void(0);" class="deleteBtn btn btn-danger shadow btn-xs sharp"
                            data-idexpense="${all.idexpense}"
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
        $("#modalCreateUpdateLabel").html("Registrar datos del Gasto");
        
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
        $("#dt-idexpense").val($(this).attr("data-idexpense"));
        $("#dt-idexpensetype").selectpicker("val", $(this).attr("data-idexpensetype"));
        $("#dt-idarea").selectpicker("val", $(this).attr("data-idarea"));
        $("#dt-payment_type_id").selectpicker("val", $(this).attr("data-idpaymenttype"));
        $("#dt-date").val($(this).attr("data-date"));
        $("#dt-amount").val($(this).attr("data-amount"));
        $("#dt-name").val($(this).attr("data-name_expense"));
        $("#dt-code").val($(this).attr("data-code_expense"));
        $("#dt-status").selectpicker("val", $(this).attr("data-status"));
        $("#dt-description").val($(this).attr("data-description"));
        if ($(this).attr("data-idservice") != "0") { 
            $("#div-dt-customer_id").removeAttr("style");
            $("#div-dt-service_id").removeAttr("style");
            $("#dt-is_service").selectpicker("val", "1");
            $("#dt-customer_id").selectpicker("val", $(this).attr("data-idcustomer"));
            cb_services_by_customer_id($(this).attr("data-idcustomer"));
            // Esperar un breve tiempo antes de seleccionar la opción
            setTimeout(() => {
                $("#dt-service_id").selectpicker("val", $(this).attr("data-idservice"));
                $("#dt-service_id").selectpicker("refresh"); // Refrescar el selectpicker para asegurar que se reflejen los cambios
            }, 1000);
        } else {
            $("#div-dt-customer_id").css("display", "none");
            $("#div-dt-service_id").css("display", "none");
            $("#dt-is_service").selectpicker("val", "0");
            $("#dt-customer_id").selectpicker("val", "");
            $("#dt-service_id").selectpicker("val", "");
        }
        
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
                url = globalUrl + 'update/' + $('#dt-idexpense').val();
                store_update(url);
                break;
        }
    });

    // DELETE MODAL
    $("#datatableGeneral tbody").on("click", ".deleteBtn", function (e) {
        let idexpense = $(this).attr("data-idexpense");
        // confirmacion
        confirmation_sweetAlert("Deseas continuar?", "Se procederá a eliminar el registro de la base de datos", "warning")
            .then(function (isConfirm) {
                if (isConfirm.value) {
                    // enviando el parametro de la data que se procede a delete
                    destroy(idexpense);
                } else {
                    console.log("Cancelado");
                }
            });
    });

    // DELETE MODAL
    $(document).on("change", "#dt-is_service", function (e) {
        let idarea = $(this).val();
        if (idarea == 0) {
            $("#div-dt-customer_id").css("display", "none");
            $("#div-dt-service_id").css("display", "none");
            $("#dt-customer_id").selectpicker("val", "");
            $("#dt-service_id").selectpicker("val", "");
        } else if (idarea == 1) {
            $("#div-dt-customer_id").removeAttr("style");
            $("#div-dt-service_id").removeAttr("style");
        }
    });


    cb_customers2();
    cb_payment_types();
    cb_areas();
    cb_areas2();
    cb_expense_types();

    // on change customers
    $("#dt-customer_id").on('change', function () {
        const id = $(this).val();
        cb_services_by_customer_id(id);
    });

    total_expenses (dt_start_date, dt_due_date, dt_area_id);

    // DELETE MODAL
    $(document).on("click", "#searchBtn", function (e) {
        if ($("#txt-start_date").val()) {
            dt_start_date = $("#txt-start_date").val();
        }
        
        if ($("#txt-due_date").val()) {
            dt_due_date = $("#txt-due_date").val();
        }
        
        dt_area_id = $("#txt-area").val();
        total_expenses (dt_start_date, dt_due_date, dt_area_id);
        table.ajax.reload();x
    });


    function total_expenses (start_date, due_date, area_id) {
        $.ajax({
            type: "GET",
            url: '/expense/expenses/total_expenses/' + start_date + '/' + due_date + '/' + area_id,
            dataType: "json",
            beforeSend: function () {},
            success: function (response) {
                response.forEach((elemento) => {
                    $('#txt-total_gastos').val(elemento.total_gastos);
                });
            },
            error: function (error) {
                console.log("Error", error);
            },
        });
    }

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
        $("#dt-idexpense").val("");
        $("#dt-idarea").selectpicker("val", "");
        $("#dt-date").val("");
        $("#dt-amount").val("");
        $("#dt-name").val("");
        $("#dt-is_service").selectpicker("val", "0");
        $("#dt-customer_id").selectpicker("val", "");
        $("#dt-service_id").selectpicker("val", "");
        $("#dt-payment_type_id").selectpicker("val", "");
        $("#dt-code").val("");
        $("#dt-status").selectpicker("val", "");
        $("#dt-document").val("");
        $("#dt-description").val("");
    }

});
