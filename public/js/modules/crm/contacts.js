import { checkStatus, parseJSON, storeupdateMessage, returnMessage } from '../../global_functions/responses.js';
import { confirmation_sweetAlert } from '../../global_functions/notifications.js';
import { cb_contact_means } from '../../global_functions/combobox.js';
import { init_selectpicker } from "../../global_functions/selectpicker.js";

$(document).ready(function () {

    const tableName = "Contactos";
    const globalUrl = "/crm/contacts/";

    // LISTAR DATATABLE PERSONAS
    var table_personas = $('#datatableGeneral_personas').DataTable({
        createdRow: function (row, data, index) {
            $(this).find('thead').first().addClass('table-primary');
            $(this).removeClass("dataTable");
        },
        order: [],
        ajax: {
            // headers: { 'X-CSRF-TOKEN': $('input[name="_token"]').val() },
            type: 'GET',
            url: globalUrl + 'list_person',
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
                extend: "excel",
                title: "Reporte de " + tableName,
                type: "button",
                orientation: "landscape",
                className: "btn btn-sm btn-arounded",
                exportOptions: {
                    columns: ":visible",
                    columns: ":not(.noExport)",
                    orthogonal: "print"
                },
            },
            {
                extend: "pdf",
                title: "Reporte de " + tableName,
                type: "button",
                orientation: "landscape",
                className: "btn btn-sm btn-arounded ",
                exportOptions: {
                    columns: ":visible",
                    columns: ":not(.noExport)",
                    orthogonal: "print"
                },
            },
            {
                extend: "print",
                title: "Reporte de " + tableName,
                type: "button",
                orientation: "landscape",
                className: "btn btn-sm btn-arounded",
                exportOptions: {
                    columns: ":visible",
                    columns: ":not(.noExport)",
                    orthogonal: "print"
                },
            },
            {
                extend: "colvis",
                text: "Seleccionar celdas",
                title: "Reporte de " + tableName,
                type: "button",
                orientation: "landscape",
                className: "btn btn-sm btn-arounded",
                exportOptions: {
                    columns: ":visible",
                    columns: ":not(.noExport)",
                    orthogonal: "print"
                },
            },
        ],
        columns: [
            // { data: 'contact_id', className: "text-center align-middle" },
            { data: "customer_id", sortable: false, className: "text-center align-middle",
                render: function (data, type, all, meta) {
                    if (all.customer_id != 0) {
                        return `<span class="badge bg-success">Si</span>`;
                    } else {
                        return `<span class="badge bg-danger">No</span>`;
                    }
                },
            },
            { data: 'identificacion', className: "text-center align-middle" },
            { data: 'contacto', className: "text-center align-middle" },
            { data: 'email', className: "text-center align-middle" },
            { data: 'phone1', className: "text-center align-middle" },
            // { data: 'genre', className: "text-center align-middle" },
            // { data: 'birthday', className: "text-center align-middle" },
            // { data: 'address', className: "text-center align-middle" },
            // { data: 'ubigeo_id', className: "text-center align-middle" },
            // { data: 'contact_mean_name', className: "text-center align-middle" },
            { data: "contact_id", className: "text-center align-middle",
                render: function (data, type, all, meta) {
                    return `
                        <div class="d-flex justify-content-center">
                            <a href="javascript:void(0);" class="detailPersonBtn btn btn-dark shadow btn-xs sharp"
                            data-customer_id="${all.customer_id}",
                            data-contact_id="${all.contact_id}",
                            data-email="${all.email}",
                            data-identificacion="${all.identificacion}",
                            data-identification_type="${all.identification_type}",
                            data-identification_number="${all.identification_number}",
                            data-contacto="${all.contacto}",
                            data-firstname="${all.firstname}",
                            data-lastname="${all.lastname}",
                            data-phone1="${all.phone1}",
                            data-genre="${all.genre}",
                            data-birthday="${all.birthday}",
                            data-contact_mean_id="${all.contact_mean_id}",
                            data-contact_mean_name="${all.contact_mean_name}",
                            data-birthday2="${all.birthday2}",
                            data-address="${all.address}",
                            data-ubigeo="${all.ubigeo}",
                            data-iddepartamento="${all.iddepartamento}",
                            data-departamento="${all.departamento}",
                            data-idprovincia="${all.idprovincia}",
                            data-provincia="${all.provincia}",
                            data-iddistrito="${all.iddistrito}",
                            data-distrito="${all.distrito}",
                            data-ubigeo_id="${all.ubigeo_id}",
                            data-is_company="${all.is_company}",
                            data-description="${all.description}"
                            data-bs-placement="top"
                            title="Ver Detalle de Servicio registro">
                            <i class="fas fa-eye"></i>
                            </a>
                        </div>
                    `;
                },
            },
            { data: "contact_id", className: "text-center noExport",
                render: function (data, type, all, meta) {
                    return `
                        <div class="d-flex justify-content-center">

                            <a href="javascript:void(0);" class="editBtn1 btn btn-warning shadow btn-xs sharp me-1"
                                data-contact_id="${all.contact_id}"
                                data-is_company="${all.is_company}"
                                data-customer_id="${all.customer_id}"
                                data-identification_type="${all.identification_type}"
                                data-identification_number="${all.identification_number}"
                                data-firstname="${all.firstname}"
                                data-lastname="${all.lastname}"
                                data-email="${all.email}"
                                data-phone1="${all.phone1}"
                                data-genre="${all.genre}"
                                data-birthday="${all.birthday}"
                                data-address="${all.address}"
                                data-contact_mean_id="${all.contact_mean_id}"
                                data-contact_mean_name="${all.contact_mean_name}"
                                data-iddepartamento="${all.iddepartamento}"
                                data-departamento="${all.departamento}"
                                data-idprovincia="${all.idprovincia}"
                                data-provincia="${all.provincia}"
                                data-iddistrito="${all.iddistrito}"
                                data-distrito="${all.distrito}"
                                data-ubigeo_id="${all.ubigeo_id}"
                                data-is_company="${all.is_company}"
                                data-description="${all.description}"
                                data-bs-placement="top"
                                title="Editar registro">
                                <i class="fas fa-pencil-alt"></i>
                            </a>

                            <a href="javascript:void(0);" class="deleteBtn1 btn btn-danger shadow btn-xs sharp"
                                data-contact_id="${all.contact_id}"
                                data-customer_id="${all.customer_id}"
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

    // LISTAR DATATABLE EMPRESAS
    var table_empresas = $('#datatableGeneral_empresas').DataTable({
        createdRow: function (row, data, index) {
            $('#datatableGeneral_empresas').find('thead').first().addClass('table-primary');
            $(this).removeClass("dataTable");
        },
        order: [],
        ajax: {
            // headers: { 'X-CSRF-TOKEN': $('input[name="_token"]').val() },
            type: 'GET',
            url: globalUrl + 'list_company',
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
                extend: "excel",
                title: "Reporte de " + tableName,
                type: "button",
                orientation: "landscape",
                className: "btn btn-sm btn-arounded",
                exportOptions: {
                    columns: ":visible",
                    columns: ":not(.noExport)",
                    orthogonal: "print"
                },
            },
            {
                extend: "pdf",
                title: "Reporte de " + tableName,
                type: "button",
                orientation: "landscape",
                className: "btn btn-sm btn-arounded ",
                exportOptions: {
                    columns: ":visible",
                    columns: ":not(.noExport)",
                    orthogonal: "print"
                },
            },
            {
                extend: "print",
                title: "Reporte de " + tableName,
                type: "button",
                orientation: "landscape",
                className: "btn btn-sm btn-arounded",
                exportOptions: {
                    columns: ":visible",
                    columns: ":not(.noExport)",
                    orthogonal: "print"
                },
            },
            {
                extend: "colvis",
                text: "Seleccionar celdas",
                title: "Reporte de " + tableName,
                type: "button",
                orientation: "landscape",
                className: "btn btn-sm btn-arounded",
                exportOptions: {
                    columns: ":visible",
                    columns: ":not(.noExport)",
                    orthogonal: "print"
                },
            },
        ],
        columns: [
            { data: "customer_id", sortable: false, className: "text-center align-middle",
                render: function (data, type, all, meta) {
                    if (all.customer_id != 0) {
                        return `<span class="badge bg-success">Si</span>`;
                    } else {
                        return `<span class="badge bg-danger">No</span>`;
                    }
                },
            },
            { data: 'vat', className: "text-center align-middle" },
            { data: 'company_name', className: "text-center align-middle" },
            { data: 'company_abbreviation', className: "text-center align-middle" },
            { data: 'email', className: "text-center align-middle" },
            // { data: 'phone1', className: "text-center align-middle" },
            // { data: 'identificacion', className: "text-center align-middle" },
            // { data: 'contacto', className: "text-center align-middle" },
            // { data: 'address', className: "text-center align-middle" },
            // { data: 'ubigeo_id', className: "text-center align-middle" },
            // { data: 'contact_mean_name', className: "text-center align-middle" },
            { data: "contact_id", className: "text-center align-middle", sortable: false,
                render: function (data, type, all, meta) {
                    return `
                        <div class="d-flex justify-content-center">
                            <a href="javascript:void(0);" class="detailCompanyBtn btn btn-dark shadow btn-xs sharp"
                            data-customer_id="${all.customer_id}",
                            data-contact_id="${all.contact_id}",
                            data-vat="${all.vat}",
                            data-company_name="${all.company_name}",
                            data-company_abbreviation="${all.company_abbreviation}",
                            data-identificacion="${all.identificacion}",
                            data-identification_type="${all.identification_type}",
                            data-identification_number="${all.identification_number}",
                            data-contacto="${all.contacto}",
                            data-firstname="${all.firstname}",
                            data-lastname="${all.lastname}",
                            data-email="${all.email}",
                            data-phone1="${all.phone1}",
                            data-address="${all.address}",
                            data-contact_mean_id="${all.contact_mean_id}",
                            data-contact_mean_name="${all.contact_mean_name}",
                            data-ubigeo="${all.ubigeo}",
                            data-iddepartamento="${all.iddepartamento}",
                            data-departamento="${all.departamento}",
                            data-idprovincia="${all.idprovincia}",
                            data-provincia="${all.provincia}",
                            data-iddistrito="${all.iddistrito}",
                            data-distrito="${all.distrito}",
                            data-ubigeo_id="${all.ubigeo_id}",
                            data-is_company="${all.is_company}",
                            data-description="${all.description}"
                            data-bs-placement="top"
                            title="Ver Detalle de Servicio registro">
                            <i class="fas fa-eye"></i>
                            </a>
                        </div>
                    `;
                },
            },
            { data: "contact_id", className: "text-center noExport", sortable: false, searchable: false,
                render: function (data, type, all, meta) {
                    return `
                        <div class="d-flex justify-content-center">

                            <a href="javascript:void(0);" class="editBtn2 btn btn-warning shadow btn-xs sharp me-1"
                                data-contact_id="${all.contact_id}"
                                data-is_company="${all.is_company}"
                                data-customer_id="${all.customer_id}"
                                data-vat="${all.vat}"
                                data-company_name="${all.company_name}"
                                data-company_abbreviation="${all.company_abbreviation}"
                                data-identification_type="${all.identification_type}"
                                data-identification_number="${all.identification_number}"
                                data-firstname="${all.firstname}"
                                data-lastname="${all.lastname}"
                                data-email="${all.email}"
                                data-phone1="${all.phone1}"
                                data-address="${all.address}"
                                data-contact_mean_id="${all.contact_mean_id}"
                                data-contact_mean_name="${all.contact_mean_name}"
                                data-iddepartamento="${all.iddepartamento}"
                                data-departamento="${all.departamento}"
                                data-idprovincia="${all.idprovincia}"
                                data-provincia="${all.provincia}"
                                data-iddistrito="${all.iddistrito}"
                                data-distrito="${all.distrito}"
                                data-ubigeo_id="${all.ubigeo_id}"
                                data-is_company="${all.is_company}"
                                data-description="${all.description}"
                                data-bs-placement="top"
                                title="Editar registro">
                                <i class="fas fa-pencil-alt"></i>
                            </a>

                            <a href="javascript:void(0);" class="deleteBtn2 btn btn-danger shadow btn-xs sharp"
                                data-contact_id="${all.contact_id}"
                                data-customer_id="${all.customer_id}"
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


    // DETAIL MODAL
    $("#datatableGeneral_personas tbody").on("click", ".detailPersonBtn", function (e) {
        cleardetails();
        // Establecer datos
        
        $("#txt_person_1").val($(this).data("contacto"));
        $("#txt_person_2").val($(this).data("identificacion"));
        $("#txt_person_3").val($(this).data("birthday"));
        $("#txt_person_4").val($(this).data("genre"));
        $("#txt_person_5").val($(this).data("email"));
        $("#txt_person_6").val($(this).data("phone1"));
        $("#txt_person_7").val($(this).data("contact_mean_name"));
        $("#txt_person_8").val($(this).data("departamento"));
        $("#txt_person_9").val($(this).data("provincia"));
        $("#txt_person_10").val($(this).data("distrito"));
        $("#txt_person_11").val($(this).data("address"));
        $("#txt_person_12").val($(this).data("description"));
        
        $("#modalDetailPerson").modal("show");  // mostrar el formulario
    });


    // DETAIL MODAL
    $("#datatableGeneral_empresas tbody").on("click", ".detailCompanyBtn", function (e) {
        cleardetails2();
        // Establecer datos
        $("#txt_company_1").val($(this).data("vat"));
        $("#txt_company_2").val($(this).data("company_name"));
        $("#txt_company_3").val($(this).data("company_abbreviation"));
        $("#txt_company_4").val($(this).data("email"));
        $("#txt_company_5").val($(this).data("phone1"));
        $("#txt_company_6").val($(this).data("identificacion"));
        $("#txt_company_7").val($(this).data("contacto"));
        $("#txt_company_8").val($(this).data("contact_mean_name"));
        $("#txt_company_9").val($(this).data("departamento"));
        $("#txt_company_10").val($(this).data("provincia"));
        $("#txt_company_11").val($(this).data("distrito"));
        $("#txt_company_12").val($(this).data("address"));
        $("#txt_company_13").val($(this).data("description"));

        $("#modalDetailCompany").modal("show");  // mostrar el formulario
    });


    var valbtn, formCheck, url;

    // INICIO - MODAL CREATE
    $("#btnCreateModal1").click(function () {
        // change value
        $("#btnCreateUpdate").attr("value", "Create");
        $("#btnCreateUpdate").html("Registrar");
        $("#modalCreateUpdateLabel").html("Registrar datos del Contacto");

        // clearCheck();
        clearForm();

        document.getElementById("div-vat").setAttribute('style','display:none');
        document.getElementById("div-company_name").setAttribute('style','display:none');
        document.getElementById("div-company_abbreviation").setAttribute('style','display:none');

        document.getElementById("div-identification_type").removeAttribute('style');
        document.getElementById("div-identification_number").removeAttribute('style');
        document.getElementById("div-firstname").removeAttribute('style');
        document.getElementById("div-lastname").removeAttribute('style');
        document.getElementById("div-birthday").removeAttribute('style');
        document.getElementById("div-genre").removeAttribute('style');

        $('#dt-is_company').val(0);

        $("#modalCreateUpdate").modal("show");  // Mostrar el formulario
    });
    // FIN - MODAL CREATE

    // INICIO - MODAL CREATE
    $("#btnCreateModal2").click(function () {
        // change value
        $("#btnCreateUpdate").attr("value", "Create");
        $("#btnCreateUpdate").html("Registrar");
        $("#modalCreateUpdateLabel").html("Registrar datos del Contacto");

        // clearCheck();
        clearForm();

        document.getElementById("div-vat").removeAttribute('style');
        document.getElementById("div-company_name").removeAttribute('style');
        document.getElementById("div-company_abbreviation").removeAttribute('style');

        // document.getElementById("div-identification_type").setAttribute('style','display:none');
        // document.getElementById("div-identification_number").setAttribute('style','display:none');
        // document.getElementById("div-firstname").setAttribute('style','display:none');
        // document.getElementById("div-lastname").setAttribute('style','display:none');
        document.getElementById("div-birthday").setAttribute('style','display:none');
        document.getElementById("div-genre").setAttribute('style','display:none');

        $('#dt-is_company').val(1);

        $("#modalCreateUpdate").modal("show");  // Mostrar el formulario
    });
    // FIN - MODAL CREATE


    // INICIO - MODAL UPDATE
    $("#datatableGeneral_personas tbody").on("click", ".editBtn1", function (e) {

        document.getElementById("div-vat").setAttribute('style','display:none');
        document.getElementById("div-company_name").setAttribute('style','display:none');
        document.getElementById("div-company_abbreviation").setAttribute('style','display:none');

        document.getElementById("div-identification_type").removeAttribute('style');
        document.getElementById("div-identification_number").removeAttribute('style');
        document.getElementById("div-firstname").removeAttribute('style');
        document.getElementById("div-lastname").removeAttribute('style');
        document.getElementById("div-birthday").removeAttribute('style');
        document.getElementById("div-genre").removeAttribute('style');

        clearCheck();   // borrar validaciones
        //cambiar el text del button
        $("#btnCreateUpdate").html("Actualizar");
        $("#modalCreateUpdateLabel").html("Actualizar datos del Contacto");
        // setear data de usuario
        $("#dt-contact_id").val($(this).data("contact_id"));
        $("#dt-customer_id").val($(this).data("customer_id"));
        $("#dt-is_company").val($(this).data("is_company"));

        if ($(this).data("customer_id") === 0) {
            $("#dt-is_customer").selectpicker("val", "0");
        } else {
            $("#dt-is_customer").selectpicker("val", "1");
        }

        $("#dt-identification_type").selectpicker("val", $(this).attr("data-identification_type"));
        $("#dt-identification_number").val($(this).data("identification_number"));
        $("#dt-firstname").val($(this).data("firstname"));
        $("#dt-lastname").val($(this).data("lastname"));
        $("#dt-genre").selectpicker("val", $(this).attr("data-genre"));
        $("#dt-birthday").val($(this).data("birthday"));
        $("#dt-vat").val($(this).data("vat"));
        $("#dt-company_name").val($(this).data("company_name"));
        $("#dt-company_abbreviation").val($(this).data("company_abbreviation"));
        $("#dt-email").val($(this).data("email"));
        $("#dt-phone1").val($(this).data("phone1"));
        $("#dt-address").val($(this).data("address"));
        $("#dt-contact_mean_id").selectpicker("val", $(this).attr("data-contact_mean_id"));
        $("#dt-description").val($(this).data("description"));

        $("#dt-vat").val("---");
        $("#dt-company_name").val("---");
        $("#dt-company_abbreviation").val("---");
        // ubigeo
        $("#dt-departamento").selectpicker("val", $(this).attr("data-iddepartamento"));
        let sl_departamento = $(this).data("departamento");
        let sl_provincia = $(this).data("provincia");
        let sl_distrito = $(this).data("distrito");
        ubigeo_for_update(sl_departamento, sl_provincia, sl_distrito);
        // show form
        $("#modalCreateUpdate").modal("show");
        // change value
        $("#btnCreateUpdate").attr("value", "Update");
    });
    // FIN - MODAL UPDATE

    // INICIO - MODAL UPDATE
    $("#datatableGeneral_empresas tbody").on("click", ".editBtn2", function (e) {

        document.getElementById("div-vat").removeAttribute('style');
        document.getElementById("div-company_name").removeAttribute('style');
        document.getElementById("div-company_abbreviation").removeAttribute('style');

        // document.getElementById("div-identification_type").setAttribute('style','display:none');
        // document.getElementById("div-identification_number").setAttribute('style','display:none');
        // document.getElementById("div-firstname").setAttribute('style','display:none');
        // document.getElementById("div-lastname").setAttribute('style','display:none');
        document.getElementById("div-birthday").setAttribute('style','display:none');
        document.getElementById("div-genre").setAttribute('style','display:none');

        clearCheck();   // borrar validaciones
        //cambiar el text del button
        $("#btnCreateUpdate").html("Actualizar");
        $("#modalCreateUpdateLabel").html("Actualizar datos del Contacto");
        // setear data de usuario
        $("#dt-contact_id").val($(this).data("contact_id"));
        $("#dt-customer_id").val($(this).data("customer_id"));
        $("#dt-is_company").val($(this).data("is_company"));

        if ($(this).data("customer_id") != 0) {
            $("#dt-is_customer").selectpicker("val", "1");
        } else {
            $("#dt-is_customer").selectpicker("val", "0");
        }

        $("#dt-vat").val($(this).data("vat"));
        $("#dt-company_name").val($(this).data("company_name"));
        $("#dt-company_abbreviation").val($(this).data("company_abbreviation"));
        $("#dt-email").val($(this).data("email"));
        $("#dt-phone1").val($(this).data("phone1"));
        $("#dt-address").val($(this).data("address"));
        $("#dt-contact_mean_id").selectpicker("val", $(this).attr("data-contact_mean_id"));
        $("#dt-description").val($(this).data("description"));

        $("#dt-identification_type").selectpicker("val", $(this).attr("data-identification_type"));
        $("#dt-identification_number").val($(this).data("identification_number"));
        $("#dt-firstname").val($(this).data("firstname"));
        $("#dt-lastname").val($(this).data("lastname"));
        $("#dt-genre").selectpicker("val", $(this).attr("data-genre"));
        $("#dt-birthday").val($(this).data("birthday"));
        // ubigeo
        $("#dt-departamento").selectpicker("val", $(this).attr("data-iddepartamento"));
        let sl_departamento = $(this).data("departamento");
        let sl_provincia = $(this).data("provincia");
        let sl_distrito = $(this).data("distrito");
        ubigeo_for_update(sl_departamento, sl_provincia, sl_distrito);
        // show form
        $("#modalCreateUpdate").modal("show");
        // change value
        $("#btnCreateUpdate").attr("value", "Update");
    });
    // FIN - MODAL UPDATE

    // INICIO - MODAL DELETE
    $("#datatableGeneral_personas tbody").on("click", ".deleteBtn1", function (e) {
        let contact_id = $(this).data("contact_id")
        // confirmacion
        confirmation_sweetAlert("Deseas continuar?", "Se procederá a eliminar el registro de la base de datos", "warning")
            .then(function (isConfirm) {
                if (isConfirm.value) {
                    // enviando el parametro de la data que se procede a delete
                    destroy(contact_id);
                } else {
                    console.log("Cancelado");
                }
            });
    });
    // FIN - MODAL DELETE

    // INICIO - MODAL DELETE
    $("#datatableGeneral_empresas tbody").on("click", ".deleteBtn2", function (e) {
        let contact_id = $(this).data("contact_id")
        // confirmacion
        confirmation_sweetAlert("Deseas continuar?", "Se procederá a eliminar el registro de la base de datos", "warning")
            .then(function (isConfirm) {
                if (isConfirm.value) {
                    // enviando el parametro de la data que se procede a delete
                    destroy(contact_id);
                } else {
                    console.log("Cancelado");
                }
            });
    });
    // FIN - MODAL DELETE

    // INICIO - FUNCION CREATE O UPDATE
    $("#btnCreateUpdate").on("click", function (e) {
        valbtn = $("#btnCreateUpdate").val()

        switch (valbtn) {
            case "Create":
                url = globalUrl + 'store';
                store_update(url);
                break;
            case "Update":
                console.log($('#dt-contact_id').val())
                url = globalUrl + 'update/' + $('#dt-contact_id').val();
                store_update(url);
                break;
        }
    });


    var formModal;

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
                table_personas.ajax.reload();
                table_empresas.ajax.reload();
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
                table_personas.ajax.reload();
                table_empresas.ajax.reload();
            })
            .catch(error => {
                console.error('Error:', error);
            })
            .finally(()=>{
            });
    }


    // LIMPIAR VALIDACIONES
    function clearCheck() {
        formCheck = $("#formModal")[0];
        $(formCheck).removeClass('was-validated'); // remover validaciones
    }

    // LIMPIAR FORMULARIO
    function clearForm() {
        $("#dt-contact_id").val("");
        $("#dt-customer_id").val("");
        $("#dt-is_company").val("");
        $("#dt-is_customer").selectpicker("val", "");
        $("#dt-identification_type").selectpicker("val", "");
        $("#dt-identification_number").val("");
        $("#dt-firstname").val("");
        $("#dt-lastname").val("");
        $("#dt-birthday").val("");
        $("#dt-genre").selectpicker("val", "");
        $("#dt-vat").val("");
        $("#dt-company_name").val("");
        $("#dt-company_abbreviation").val("");
        $("#dt-email").val("");
        $("#dt-phone1").val("");
        $("#dt-address").val("");
        $("#dt-description").val("");
        $("#dt-contact_mean_id").selectpicker("val", "");
        $("#dt-departamento").selectpicker("val", "");
        vaciar_provincias();
        vaciar_distritos();
    }

    function cleardetails() {
        $("#txt_person_1").val("");
        $("#txt_person_2").val("");
        $("#txt_person_3").val("");
        $("#txt_person_4").val("");
        $("#txt_person_5").val("");
        $("#txt_person_6").val("");
        $("#txt_person_7").val("");
        $("#txt_person_8").val("");
        $("#txt_person_9").val("");
        $("#txt_person_10").val("");
        $("#txt_person_11").val("");
        $("#txt_person_12").val("");
    }

    function cleardetails2() {
        $("#txt_company_1").val("");
        $("#txt_company_2").val("");
        $("#txt_company_3").val("");
        $("#txt_company_4").val("");
        $("#txt_company_5").val("");
        $("#txt_company_6").val("");
        $("#txt_company_7").val("");
        $("#txt_company_8").val("");
        $("#txt_company_9").val("");
        $("#txt_company_10").val("");
        $("#txt_company_11").val("");
        $("#txt_company_12").val("");
        $("#txt_company_13").val("");
    }

    cb_contact_means();

});


