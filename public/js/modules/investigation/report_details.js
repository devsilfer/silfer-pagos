import { checkStatus, parseJSON, storeupdateMessage, returnMessage } from '../../global_functions/responses.js';
import { cb_investigation_types2, cb_customers2} from '../../global_functions/combobox.js';
import { init_selectpicker } from '../../global_functions/selectpicker.js';
import { confirmation_sweetAlert } from '../../global_functions/notifications.js';

$(document).ready(function () {

    init_selectpicker();
    
    const tableName = "Reportes de Investigación";
    var dt_start_date = null,
        dt_due_date = null,
        dt_investigation_type_id = null,
        dt_investigation_type_name = null,
        dt_customer_id = null,
        dt_customer_name = null;
        
    // LISTAR DATATABLE
    var table = $('#datatableGeneral').DataTable({
        createdRow: function (row, data, index) {
            $(this).find('thead').first().addClass('table-primary');
            $(this).removeClass("dataTable");
        },
        order: [],
        ajax: {
            headers: { "X-CSRF-TOKEN": $('input[name="_token"]').val() },
            type: 'GET',
            url: '/investigation/report_details/list/' + dt_start_date + '/' + dt_due_date + '/' + dt_investigation_type_id + '/' + dt_customer_id,
            // data: function (d) {
            //     d.dt_start_date = dt_start_date,
            //     d.dt_due_date = dt_due_date,
            //     d.dt_investigation_type_id = dt_investigation_type_id,
            //     d.dt_customer_id = dt_customer_id;
            // },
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
                title: function () {
                    return (
                        "Servicios desde " + dt_start_date + " hasta " + dt_due_date + ". Cliente: "+ dt_customer_name +" Tipo de investigación: " + dt_investigation_type_name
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

                        // // Verificar si el valor de la celda es una fecha
                        // var isDate = moment(cellValue, 'DD/MM/YYYY', true).isValid();

                        // if (isDate) {
                        //     console.log('error');
                        //     // Si es una fecha, formatearla correctamente
                        //     $(this).attr("s", "47"); // Aplicar estilo con fondo de color.
                        //     $(this).text(moment(cellValue, 'DD/MM/YYYY').toDate()); // Formatear la fecha correctamente
                        // }

                        // Verifica si el valor de la celda es "Lunes" y aplica un estilo de fondo.
                        if ( cellValue === "#" || cellValue === "Identificación" || cellValue === "Contacto" || cellValue === "Fecha de Servicio" || cellValue === "Fecha de Pago" || cellValue === "Tipo de Investigación" || cellValue === "Estado Servicio"
                        ) {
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
            { data: null, className: "text-center align-middle", sortable: false,
                render: function (data, type, row, meta) {
                    return meta.row + 1;
                }
            },
            { data: 'contact_identification', className: "text-center align-middle",},
            { data: 'contact_name', className: "text-center align-middle",},
            { data: 'service_start_date', className: "text-center align-middle" },
            { data: 'payment_start_date', className: "text-center align-middle" },
            { data: 'investigation_type_name', className: "text-center align-middle"},
            { data: 'pago', className: "text-center align-middle" },
        ]
    });


    // - - - - - - - - - - M O D A L S - - - - - - - - - -


    // on change currencies
    // $("#dt-investigation_type_id").on('change', function () {
    //     dt_investigation_type_name = $(this).data("investigation_type_name");
    //     console.log(dt_investigation_type_name);
    //     table.ajax.reload();
    // });

    var sl_attributes;

    // on change select categorias
    const selectInvestigationType = document.querySelector('#dt-investigation_type_id');
    selectInvestigationType.addEventListener('change', (e) => {
        e.preventDefault();
        sl_attributes = selectInvestigationType.options[selectInvestigationType.selectedIndex];
        dt_investigation_type_name = sl_attributes.getAttribute('data-investigation_type_name');
        // table.ajax.reload();
    });

    const selectCustomer = document.querySelector('#dt-customer_id');
    selectCustomer.addEventListener('change', (e) => {
        e.preventDefault();
        sl_attributes = selectCustomer.options[selectCustomer.selectedIndex];
        dt_customer_name = sl_attributes.getAttribute('data-customer_name'); //error
        
    });

    $("#btn-report_detail").on('click', function () {
        dt_start_date = $("#dt-start_date").val();
        dt_due_date = $("#dt-due_date").val();
        dt_investigation_type_id = $("#dt-investigation_type_id").val();
        dt_customer_id = $("#dt-customer_id").val();

        // updateTableAjaxUrl();

        // table.ajax.reload();
        table.ajax.url('/investigation/report_details/list/' + dt_start_date + '/' + dt_due_date + '/' + dt_investigation_type_id + '/' + dt_customer_id).load();

        detail_total_amounts(dt_start_date, dt_due_date, dt_investigation_type_id, dt_customer_id);
    });

    function detail_total_amounts (start_date, due_date, investigation_type_id, customer_id) {
        $.ajax({
            type: "GET",
            url: '/investigation/report_details/detail_total_amounts/' + start_date + '/' + due_date + '/' + investigation_type_id + '/' + customer_id,
            dataType: "json",
            beforeSend: function () {},
            success: function (response) {
                response.forEach((elemento) => {
                    $('#total_payment').html(elemento.total_payment);
                    $("#total_payout").html(elemento.total_payout);
                    // $("#total_amount").html(elemento.total_amount);
                });
            },
            error: function (error) {
                console.log("Error", error);
            },
        });
    }

    cb_investigation_types2();
    cb_customers2();

});
