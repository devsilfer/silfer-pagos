import { checkStatus, parseJSON, storeupdateMessage, returnMessage } from '../../global_functions/responses.js';
import { cb_roles } from '../../global_functions/combobox.js';
import { init_selectpicker } from "../../global_functions/selectpicker.js";

$(document).ready(function () {

    init_selectpicker();

    const tableName = "Usuarios";
    const globalUrl = "/security/users/";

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
            { data: 'user_id', className: 'text-center  align-middle p-1' },
            { data: "foto", sortable: false, className: "text-center  align-middle p-1",
                render: function (data, type, all, meta) {
                    if (all.foto == null || all.foto == "") {
                        return "--";
                    } else {
                        let imageUrl = baseUrl + "/" + all.user_id;

                        return `
                        <div class="d-flex justify-content-center">
                            <img src="${ imageUrl }" style="height: 2rem">
                        </div>
                        `;
                    }
                },
            },
            { data: "usuario", className: "text-center align-middle", sortable: false },
            { data: 'role_name', className: 'text-center align-middle p-1' },
            { data: 'username', className: 'text-center align-middle p-1' },
            { data: 'correo', className: 'text-center align-middle p-1' },
            { data: "status", className: "text-center align-middle",
                render: function (data, type, all, meta) {
                    if (all.status === 0) {
                        return `Inactivo`;
                    }
                    else {
                        return `Activo`;
                    }
                },
            },
            { data: "user_id", className: "text-center align-middle",
                render: function (data, type, all, meta) {
                    return `
                        <div class="d-flex justify-content-center">
                            <a href="javascript:void(0);" class="editBtn btn btn-warning shadow btn-xs sharp me-1"
                            data-user_id="${all.user_id}"
                            data-role_id="${all.role_id}"
                            data-username="${all.username}"
                            data-password="${all.password}"
                            data-nroidenti="${all.nroidenti}"
                            data-nombres="${all.nombres}"
                            data-apellidos="${all.apellidos}"
                            data-correo="${all.correo}"
                            data-celular="${all.celular}"
                            data-foto="${all.foto}"
                            data-status="${all.status}"
                            data-bs-placement="top" 
                            title="Editar registro">
                            <i class="fas fa-pencil-alt"></i>
                            </a>
                            
                            <a href="javascript:void(0);" class="deleteBtn btn btn-danger shadow btn-xs sharp" 
                            data-user_id="${all.user_id}"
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
        $("#modalCreateUpdateLabel").html("Registrar datos del usuario");
        
        // mostrar div
        $("#div-dt-password").removeAttr("style");
        $("#dt-password").attr("required", "true");    
        
        Clearform();    // limpiar el formulario
        
        $("#modalCreateUpdate").modal("show");  // mostrar el formulario
    });


    // UPDATE MODAL
    $("#datatableGeneral tbody").on("click", ".editBtn", function (e) {
        // change value
        $("#btnCreateUpdate").val("Update");
        $("#btnCreateUpdate").text("Actualizar");
        $("#modalCreateUpdateLabel").text("Actualizar datos del usuario");

        // Establecer datos
        $("#dt-user_id").val($(this).data("user_id"));
        $("#dt-role_id").selectpicker("val", $(this).attr("data-role_id"));
        $("#dt-username").val($(this).data("username"));
        $("#dt-nroidenti").val($(this).data("nroidenti"));
        $("#dt-nombres").val($(this).data("nombres"));
        $("#dt-apellidos").val($(this).data("apellidos"));
        $("#dt-correo").val($(this).data("correo"));
        $("#dt-celular").val($(this).data("celular"));
        $("#dt-status").val($(this).data("status"));

        // ocultar div
        $("#div-dt-password").css("display", "none");
        $("#dt-password").removeAttr("required");  // para poder pasar el check validity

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
                url = globalUrl + 'update/' + $('#dt-user_id').val();
                store_update(url);
                break;
        }
    });

    // DELETE MODAL
    $("#datatableGeneral tbody").on("click", ".deleteBtn", function (e) {
        let user_id = $(this).attr("data-user_id");
        confirmacion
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

    // Modificar la función store_update para incluir la imagen recortada
    function store_update(url) {
        $('#btnCreateUpdate').addClass('disabled');

        const formData = new FormData(document.getElementById('formModal'));
        
        // Reemplazar el archivo original con la imagen recortada si existe
        if (croppedImage) {
            formData.delete('dt-foto');
            formData.append('dt-foto', croppedImage);
        }

        fetch(url, {
            method: 'POST',
            body: formData
        })
            .then(checkStatus).then(parseJSON)
            .then(storeupdateMessage)
            .then(() => {
                table.ajax.reload();
                croppedImage = null; // Limpiar la imagen recortada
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
            .finally(()=>{ });
    }


    // - - - - - - - - - - LIMPIAR CAMPOS - - - - - - - - - - 
    function Clearform() {
        $("#dt-role_id").selectpicker("val", "");
        $("#dt-username").val("");
        $("#dt-nroidenti").val("");
        $("#dt-nombres").val("");
        $("#dt-apellidos").val("");
        $("#dt-correo").val("");
        $("#dt-celular").val("");
        $("#dt-foto").val('');
        $("#dt-status").val("1");

        if (cropper) {
            cropper.destroy();
            cropper = null;
        }
        croppedImage = null;
    }


    cb_roles();


    // Agrega estas variables al inicio de tu código
    let cropper = null;
    let croppedImage = null;

    // Modifica el evento de cambio de archivo
    $("#dt-foto").on("change", function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(event) {
                const imageUrl = event.target.result;

                // Mostrar el modal del cropper
                $("#cropperImage").attr("src", imageUrl);
                $("#cropperModal").modal("show");

                $("#cropperModal").on('shown.bs.modal', function () {
                    if (cropper) {
                        cropper.destroy();
                    }
                
                    const image = document.getElementById("cropperImage");
                
                    // Obtener las dimensiones del contenedor
                    const containerWidth = $(".img-container").width();
                    const containerHeight = $(".img-container").height();
                
                    cropper = new Cropper(image, {
                        aspectRatio: 1, // Permitir cualquier relación de aspecto
                        viewMode: 1, // Escalar la imagen para que quepa en el contenedor
                        dragMode: 'move',
                        autoCropArea: 0.8,
                        restore: true,
                        guides: true,
                        center: true,
                        highlight: true,
                        cropBoxMovable: true, // Evitar que se mueva el cuadro de recorte
                        cropBoxResizable: true, // Evitar que se cambie el tamaño del cuadro de recorte
                        toggleDragModeOnDblclick: false, // Deshabilitar el cambio de modo de arrastre con doble clic
                        responsive: true,
                        minContainerWidth: 300,
                        minContainerHeight: 300,
                        background: true,
                        modal: true,
                        modalOptions: {
                            backdrop: 'static',
                            keyboard: false
                        },
                        ready: function () {
                            const cropperContainer = cropper.getContainerData();
                            const cropperImageData = cropper.getImageData();
                
                            // Calcular la relación de aspecto de la imagen y del contenedor
                            const imageAspectRatio = cropperImageData.width / cropperImageData.height;
                            const containerAspectRatio = cropperContainer.width / cropperContainer.height;
                
                            let width = cropperContainer.width;
                            let height = cropperContainer.height;
                
                            // Ajustar las dimensiones de la imagen para que quepa en el contenedor
                            if (imageAspectRatio > containerAspectRatio) {
                                height = cropperContainer.height;
                                width = height * imageAspectRatio;
                            } else {
                                width = cropperContainer.width;
                                height = width / imageAspectRatio;
                            }
                
                            // Centrar la imagen
                            cropper.setCropBoxData({
                                left: (cropperContainer.width - width) / 2,
                                top: (cropperContainer.height - height) / 2,
                                width: width,
                                height: height
                            });
                
                            cropper.zoomTo(1); // Asegurar que la imagen se ajuste al 100%
                        }
                    });
                });

            };
            reader.readAsDataURL(file);
        }
    });



    // Agregar el evento para el botón de recortar (sin cambios importantes)
    $("#cropButton").on("click", function() {
        if (cropper) {
            const canvas = cropper.getCroppedCanvas({
                width: 300,
                height: 300
            });

            canvas.toBlob(function(blob) {
                croppedImage = new File([blob], 'cropped.jpg', { type: 'image/jpeg' });
                $("#cropperModal").modal("hide");

            }, 'image/jpeg');
        }
    });

});