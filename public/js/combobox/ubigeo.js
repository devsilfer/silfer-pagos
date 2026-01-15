// cb_provincias();

var sl_attributes, iddepartamento, idprovincia, iddistrito;

// on change departamentos
var namedepartamento;
const selectDepartamento = document.querySelector('#dt-departamento');
selectDepartamento.addEventListener('change', (e) => {
    e.preventDefault();
    iddepartamento = selectDepartamento.value;
    sl_attributes = selectDepartamento.options[selectDepartamento.selectedIndex];
    namedepartamento = sl_attributes.getAttribute('namedepartamento');
    $("#dt-provincia").find("option").remove().end() // delete options
    cb_provincias(namedepartamento);
    vaciar_distritos();
});

// listar provincias por departamento
function cb_provincias(departamento, sl_provincia = "no") {
    $.ajax({
        type: "GET",
        url: '/get_all/ubigeo/provincias/' + departamento,
        dataType: 'json',
        beforeSend: function () { },
        success: function (response) {
            // si no hay idprovincia seteado
            if (sl_provincia === "no") {
                $("#dt-provincia").append('<option selected disabled value="">Seleccione opción</option>');
                response.forEach((elemento) => {
                    $("#dt-provincia").append('<option value="' + elemento.idprovincia + '" nameprovincia="' + elemento.provincia + '" >' + elemento.provincia + '</option>');
                })
            }
            // para listar con una provincia seleccionada
            else {
                $("#dt-provincia").append('<option disabled value="">Seleccione opción</option>');
                response.forEach((elemento) => {
                    if (elemento.provincia == sl_provincia) {
                        $("#dt-provincia").append('<option selected value="' + elemento.idprovincia + '" nameprovincia="' + elemento.provincia + '" >' + elemento.provincia + '</option>');
                    }
                    else {
                        $("#dt-provincia").append('<option value="' + elemento.idprovincia + '" nameprovincia="' + elemento.provincia + '" >' + elemento.provincia + '</option>');
                    }
                })
            }
            $("#dt-provincia").selectpicker("refresh");
        },
        error: function (error) {
            console.log("Error", error);
        },
    });
}

// on change provincias
var nameprovincia;
const selectProvincia = document.querySelector('#dt-provincia');
selectProvincia.addEventListener('change', (e) => {
    e.preventDefault();
    idprovincia = selectProvincia.value;
    sl_attributes = selectProvincia.options[selectProvincia.selectedIndex];
    nameprovincia = sl_attributes.getAttribute('nameprovincia');
    $("#dt-distrito").find("option").remove().end() // delete options
    cb_distritos(nameprovincia);
    // $("#distrito").find("option").remove().end() // Agregado
    // distrito();
});


function cb_distritos(provincia, sl_distrito = "no") {
    $.ajax({
        type: "GET",
        url: '/get_all/ubigeo/distritos/' + provincia,
        dataType: 'json',
        beforeSend: function () { },
        success: function (response) {
            // si no hay iddistrito seteado
            if (sl_distrito === "no") {
                $("#dt-distrito").append('<option selected disabled value="">Seleccione opción</option>');
                response.forEach((elemento) => {
                    $("#dt-distrito").append('<option value="' + elemento.iddistrito + '" namedistrito="' + elemento.distrito + '" >' + elemento.distrito + '</option>');
                })
            }
            // para listar con un distrito seleccionado
            else {
                $("#dt-distrito").append('<option disabled value="">Seleccione opción</option>');
                response.forEach((elemento) => {
                    if (elemento.distrito == sl_distrito) {
                        $("#dt-distrito").append('<option selected value="' + elemento.iddistrito + '" namedistrito="' + elemento.distrito + '" >' + elemento.distrito + '</option>');

                    }
                    else {
                        $("#dt-distrito").append('<option value="' + elemento.iddistrito + '" namedistrito="' + elemento.distrito + '" >' + elemento.distrito + '</option>');
                    }
                })
            }
            $("#dt-distrito").selectpicker("refresh");
        },
        error: function (error) {
            console.log("Error", error);
        },
    });
}


function ubigeo_for_update(sl_departamento, sl_provincia, sl_distrito) {
    cb_provincias(sl_departamento, sl_provincia);
    cb_distritos(sl_provincia, sl_distrito);
}

function vaciar_distritos() {
    $("#dt-distrito").find("option").remove().end() // delete options
    $("#dt-distrito").append('<option selected disabled value="">Seleccione opción</option>');
    $("#dt-distrito").selectpicker("refresh");
}

function vaciar_provincias() {
    $("#dt-provincia").find("option").remove().end() // delete options
    $("#dt-provincia").append('<option selected disabled value="">Seleccione opción</option>');
    $("#dt-provincia").selectpicker("refresh");
}
