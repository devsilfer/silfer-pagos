import { checkStatus, parseJSON } from './responses.js';

export const cb_areas = () => {
    fetch('/get_all/areas')
        .then(checkStatus).then(parseJSON)
        .then(data => {
            $("#dt-idarea").find("option").remove().end() // delete options
            $("#dt-idarea").append('<option selected disabled value="">Seleccione opción</option>');
            data.forEach((item) => {
                $("#dt-idarea").append(`<option value="${item.id}">${item.name}</option>`);
            });
            $("#dt-idarea").selectpicker("refresh");
        })
        .catch(error => {
            console.error('Error:', error);
        });
}

export const cb_areas2 = () => {
    fetch('/get_all/areas')
        .then(checkStatus).then(parseJSON)
        .then(data => {
            $("#txt-area").find("option").remove().end() // delete options
            $("#txt-area").append('<option selected value="all">Seleccionar Todos</option>');
            data.forEach((item) => {
                $("#txt-area").append(`<option value="${item.id}">${item.name}</option>`);
            });
            $("#txt-area").selectpicker("refresh");
        })
        .catch(error => {
            console.error('Error:', error);
        });
}

export const cb_contacts = (opt) => {

    let url = '/get_all/contacts';

    switch (opt) {
        case 'no_user':
            url += '/no_user';
            break;
        default:
            break;
    }

    fetch(url)
        .then(checkStatus).then(parseJSON)
        .then(data => {
            $("#dt-contact_id").find("option").remove().end() // delete options
            $("#dt-contact_id").append('<option selected disabled value="">Seleccione opción</option>');
            data.forEach((item) => {
                if (item.is_company == '0') {
                    $("#dt-contact_id").append(
                        `<option
                        value="${item.id}"
                        data-subtext="${item.identification_type}: ${item.identification_number}"
                        > ${item.lastname}, ${item.firstname}</option>`
                    );
                }
                else {
                    $("#dt-contact_id").append(
                        `<option
                        value="${item.id}"
                        data-subtext="RUC: ${item.vat}"
                        > ${item.company_name}</option>`
                    );
                }
            });
            $("#dt-contact_id").selectpicker("refresh");
        })
        .catch(error => {
            console.error('Error:', error);
        });
}

export const cb_customers = (customer_id) => {
    fetch('/get_all/customers')
        .then(checkStatus).then(parseJSON)
        .then(data => {
            $("#dt-customer_id").find("option").remove().end() // delete options
            $("#dt-customer_id").append('<option selected disabled value="">Seleccione opción</option>');
            $("#dt-customer_id").append('<option value="all">Ver Todos</option>');
            data.forEach((item) => {
                if (item.is_company == '0') {
                    $("#dt-customer_id").append(
                        `<option
                        value="${item.customer_id}"
                        data-subtext="${item.identification_type}: ${item.identification_number}"
                        > ${item.lastname}, ${item.firstname}</option>`
                    );
                }
                else {
                    $("#dt-customer_id").append(
                        `<option
                        value="${item.customer_id}"
                        data-subtext="RUC: ${item.vat}"
                        > ${item.company_name}</option>`
                    );
                }
            });
            $("#dt-customer_id").selectpicker("refresh");
            if (customer_id != '') {
                $("#dt-customer_id").selectpicker('val', customer_id);
            }
        })
        .catch(error => {
            console.error('Error:', error);
        });
}

export const cb_customers2 = (customer_id) => {
    fetch('/get_all/customers')
        .then(checkStatus).then(parseJSON)
        .then(data => {
            $("#dt-customer_id").find("option").remove().end() // delete options
            $("#dt-customer_id").append('<option selected disabled value="">Seleccione opción</option>');
            $("#dt-customer_id").append(`<option value="all" data-customer_name="Todos">Todos</option>`);
            data.forEach((item) => {
                if (item.is_company == '0') {
                    $("#dt-customer_id").append(
                        `<option
                        value="${item.customer_id}" 
                        data-subtext="${item.identification_type}: ${item.identification_number}"
                        data-customer_name="${item.customer_name}"
                        > ${item.lastname}, ${item.firstname}</option>`
                    );
                }
                else {
                    $("#dt-customer_id").append(
                        `<option
                        value="${item.customer_id}"
                        data-subtext="RUC: ${item.vat}"
                        data-customer_name="${item.customer_name}"
                        > ${item.company_name}</option>`
                    );
                }
            });
            $("#dt-customer_id").selectpicker("refresh");
            if (customer_id != '') {
                $("#dt-customer_id").selectpicker('val', customer_id);
            }
        })
        .catch(error => {
            console.error('Error:', error);
        });
}

export const cb_services_by_customer_id = (customer_id) => {
    fetch('/get_all/services/' + customer_id)
        .then(checkStatus).then(parseJSON)
        .then(data => {
            $("#dt-service_id").find("option").remove().end() // delete options
            $("#dt-service_id").append('<option selected disabled value="">Seleccione opción</option>');
            data.forEach((item) => {
                if(item.project_id != 0) {
                    $("#dt-service_id").append(
                        `<option
                        value="${item.service_id}"
                        data-customer_id="${item.customer_id}"
                        data-project_id="${item.project_id}"
                        data-subtext="Fecha: ${item.service_start_date}"
                        >${item.project_name}</option>`
                    );
                } else if(item.investigation_id != 0) {
                    $("#dt-service_id").append(
                        `<option
                        value="${item.service_id}"
                        data-customer_id="${item.customer_id}"
                        data-investigation_id="${item.investigation_id}"
                        data-subtext="Fecha: ${item.service_start_date}"
                        >${item.investigation_type_name}</option>`
                    );
                }
            });
            $("#dt-service_id").selectpicker("refresh");
        })
        .catch(error => {
            console.error('Error:', error);
        });
}


export const cb_investigation_services_by_customer_id = (customer_id, investigation_id) => {
    fetch('/get_all/service_investigations/' + customer_id)
        .then(checkStatus).then(parseJSON)
        .then(data => {
            $("#dt-investigation_id").find("option").remove().end() // delete options
            $("#dt-investigation_id").append('<option selected disabled value="">Seleccione opción</option>');
            data.forEach((item) => {
                $("#dt-investigation_id").append(
                    `<option
                    value="${item.investigation_id}"
                    data-service_id="${item.service_id}"
                    data-subtext="Fecha: ${item.service_start_date}"
                    >${item.investigation_type_name} - ${item.institution_name}</option>`
                );
            });
            $("#dt-investigation_id").selectpicker("refresh");
            if (investigation_id != '') {
                $("#dt-investigation_id").selectpicker('val', investigation_id);
            }
        })
        .catch(error => {
            console.error('Error:', error);
        });
}

export const cb_project_services_by_customer_id = (customer_id, project_id) => {
    fetch('/get_all/service_projects/' + customer_id)
        .then(checkStatus).then(parseJSON)
        .then(data => {
            $("#dt-project_id").find("option").remove().end() // delete options
            $("#dt-project_id").append('<option selected disabled value="">Seleccione opción</option>');
            data.forEach((item) => {
                $("#dt-project_id").append(
                    `<option
                    value="${item.project_id}"
                    data-service_id="${item.service_id}"
                    data-subtext="Fecha: ${item.service_start_date}"
                    >${item.project_name} - ${item.project_sector}</option>`
                );
            });
            $("#dt-project_id").selectpicker("refresh");
            if (project_id != '') {
                $("#dt-project_id").selectpicker('val', project_id);
            }
        })
        .catch(error => {
            console.error('Error:', error);
        });
}

export const cb_currencies = () => {
    fetch('/get_all/currencies')
        .then(checkStatus).then(parseJSON)
        .then(data => {
            $("#dt-currency_id").find("option").remove().end() // delete options
            $("#dt-currency_id").append('<option selected disabled value="">Seleccione opción</option>');
            data.forEach((item) => {
                $("#dt-currency_id").append(`<option value="${item.id}" data-subtext="${item.name} - ${item.country}">${item.symbol}</option>`);
            });
            $("#dt-currency_id").selectpicker("refresh");
            $("#dt-currency_id").selectpicker("val", "1");
        })
        .catch(error => {
            console.error('Error:', error);
        });
}

export const cb_currencies2 = () => {
    fetch('/get_all/currencies')
        .then(checkStatus).then(parseJSON)
        .then(data => {
            $("#dt-currency_id2").find("option").remove().end() // delete options
            $("#dt-currency_id2").append('<option selected disabled value="">Seleccione opción</option>');
            data.forEach((item) => {
                $("#dt-currency_id2").append(`<option value="${item.id}" data-subtext="${item.name} - ${item.country}">${item.symbol}</option>`);
            });
            $("#dt-currency_id2").selectpicker("refresh");
            $("#dt-currency_id2").selectpicker("val", "1");
        })
        .catch(error => {
            console.error('Error:', error);
        });
}

export const cb_investigation_types = () => {
    fetch('/get_all/investigation_types')
        .then(checkStatus).then(parseJSON)
        .then(data => {
            $("#dt-investigation_type_id").find("option").remove().end() // delete options
            $("#dt-investigation_type_id").append('<option selected disabled value="">Seleccione opción</option>');
            data.forEach((item) => {
                $("#dt-investigation_type_id").append(`<option value="${item.id}">${item.name}</option>`);
            });
            $("#dt-investigation_type_id").selectpicker("refresh");
        })
        .catch(error => {
            console.error('Error:', error);
        });
}

export const cb_investigation_types2 = () => {
    fetch('/get_all/investigation_types')
        .then(checkStatus).then(parseJSON)
        .then(data => {
            $("#dt-investigation_type_id").find("option").remove().end() // delete options
            $("#dt-investigation_type_id").append('<option selected disabled value="">Seleccione opción</option>');
            $("#dt-investigation_type_id").append(`<option value="all" data-investigation_type_name="Todos">Todos</option>`);
            data.forEach((item) => {
                $("#dt-investigation_type_id").append(`<option value="${item.id}" data-investigation_type_name="${item.name}">${item.name}</option>`);
            });
            $("#dt-investigation_type_id").selectpicker("refresh");
        })
        .catch(error => {
            console.error('Error:', error);
        });
}

export const cb_project_types2 = () => {
    fetch('/get_all/project_types')
        .then(checkStatus).then(parseJSON)
        .then(data => {
            $("#dt-project_type_id").find("option").remove().end() // delete options
            $("#dt-project_type_id").append('<option selected disabled value="">Seleccione opción</option>');
            $("#dt-project_type_id").append(`<option value="all">Todos</option>`);
            data.forEach((item) => {
                $("#dt-project_type_id").append(`<option value="${item.id}" >${item.name}</option>`);
            });
            $("#dt-project_type_id").selectpicker("refresh");
        })
        .catch(error => {
            console.error('Error:', error);
        });
}

export const cb_project_types = () => {
    fetch('/get_all/project_types')
        .then(checkStatus).then(parseJSON)
        .then(data => {
            $("#dt-project_type_id").find("option").remove().end() // delete options
            $("#dt-project_type_id").append('<option selected disabled value="">Seleccione opción</option>');
            data.forEach((item) => {
                $("#dt-project_type_id").append(`<option value="${item.id}">${item.name}</option>`);
            });
            $("#dt-project_type_id").selectpicker("refresh");
        })
        .catch(error => {
            console.error('Error:', error);
        });
}

export const cb_institutions = () => {
    fetch('/get_all/institutions')
        .then(checkStatus).then(parseJSON)
        .then(data => {
            $("#dt-institution_id").find("option").remove().end() // delete options
            $("#dt-institution_id").append('<option selected disabled value="">Seleccione opción</option>');
            data.forEach((item) => {
                $("#dt-institution_id").append(`<option value="${item.id}">${item.name}</option>`);
            });
            $("#dt-institution_id").selectpicker("refresh");
        })
        .catch(error => {
            console.error('Error:', error);
        });
}

export const cb_careers = () => {
    fetch('/get_all/careers')
        .then(checkStatus).then(parseJSON)
        .then(data => {
            $("#dt-current_career_id").find("option").remove().end() // delete options
            $("#dt-current_career_id").append('<option selected disabled value="">Seleccione opción</option>');
            data.forEach((item) => {
                $("#dt-current_career_id").append(`<option value="${item.id}">${item.name}</option>`);
            });
            $("#dt-current_career_id").selectpicker("refresh");
        })
        .catch(error => {
            console.error('Error:', error);
        });
}

export const cb_careers2 = () => {
    fetch('/get_all/careers')
        .then(checkStatus).then(parseJSON)
        .then(data => {
            $("#dt-desired_career_id").find("option").remove().end() // delete options
            $("#dt-desired_career_id").append('<option selected disabled value="">Seleccione opción</option>');
            data.forEach((item) => {
                $("#dt-desired_career_id").append(`<option value="${item.id}">${item.name}</option>`);
            });
            $("#dt-desired_career_id").selectpicker("refresh");
        })
        .catch(error => {
            console.error('Error:', error);
        });
}

export const cb_contact_means = () => {
    fetch('/get_all/contact_means')
        .then(checkStatus).then(parseJSON)
        .then(data => {
            $("#dt-contact_mean_id").find("option").remove().end() // delete options
            $("#dt-contact_mean_id").append('<option selected disabled value="">Seleccione opción</option>');
            data.forEach((item) => {
                $("#dt-contact_mean_id").append(`<option value="${item.id}">${item.name}</option>`);
            });
            $("#dt-contact_mean_id").selectpicker("refresh");
        })
        .catch(error => {
            console.error('Error:', error);
        });
}

export const cb_degrees = (opt) => {
    var select_opt = '';
    switch (opt) {
        case 'current':
            select_opt = $('#dt-current_degree_id');
            break;
        case 'desired':
            select_opt = $('#dt-desired_degree_id');
            break;
        default:
            select_opt = $('#dt-degree_id');
            break;
    }

    fetch('/get_all/degrees')
        .then(checkStatus).then(parseJSON)
        .then(data => {
            $(select_opt).find("option").remove().end() // delete options
            $(select_opt).append('<option selected disabled value="">Seleccione opción</option>');
            data.forEach((item) => {
                $(select_opt).append(`<option value="${item.id}">${item.name}</option>`);
            });
            $(select_opt).selectpicker("refresh");
        })
        .catch(error => {
            console.error('Error:', error);
        });
}

export const cb_roles = () => {
    fetch('/get_all/roles')
        .then(checkStatus).then(parseJSON)
        .then(data => {
            $("#dt-role_id").append('<option selected disabled value="">Seleccione opción</option>');
            data.forEach((item) => {
                $("#dt-role_id").append('<option value="' + item.id + '" >' + item.name + '</option>');
            });
            $("#dt-role_id").selectpicker("refresh");
        })
        .catch(error => {
            console.error('Error:', error);
        });
}

export const cb_institution_types = () => {
    fetch('/get_all/institution_types')
        .then(checkStatus).then(parseJSON)
        .then(data => {
            $("#dt-institution_type_id").append('<option selected disabled value="">Seleccione opción</option>');
            data.forEach((item) => {
                $("#dt-institution_type_id").append('<option value="' + item.id + '" >' + item.name + '</option>');
            });
            // $("#dt-role_id").selectpicker("refresh");
        })
        .catch(error => {
            console.error('Error:', error);
        });
}

export const cb_payment_tags = () => {
    fetch('/get_all/payment_tags')
        .then(checkStatus).then(parseJSON)
        .then(data => {
            $("#dt-payment_tag_id").append('<option selected disabled value="">Seleccione opción</option>');
            data.forEach((item) => {
                $("#dt-payment_tag_id").append('<option value="' + item.id + '" >' + item.name + '</option>');
            });
            // $("#dt-role_id").selectpicker("refresh");
        })
        .catch(error => {
            console.error('Error:', error);
        });
}

export const cb_payment_types = () => {
    fetch('/get_all/payment_types')
        .then(checkStatus).then(parseJSON)
        .then(data => {
            $("#dt-payment_type_id").find("option").remove().end() // delete options
            $("#dt-payment_type_id").append('<option selected disabled value="">Seleccione opción</option>');
            data.forEach((item) => {
                $("#dt-payment_type_id").append('<option value="' + item.id + '" >' + item.name + '</option>');
            });
            $("#dt-payment_type_id").selectpicker("refresh");
        })
        .catch(error => {
            console.error('Error:', error);
        });
}

export const cb_service_statuses = () => {
    fetch('/get_all/service_statuses')
        .then(checkStatus).then(parseJSON)
        .then(data => {
            $("#dt-service_status_id").find("option").remove().end() // delete options
            $("#dt-service_status_id").append('<option selected disabled value="">Seleccione opción</option>');
            data.forEach((item) => {
                $("#dt-service_status_id").append(`<option value="${item.id}">${item.name}</option>`);
            });
            $("#dt-service_status_id").selectpicker("refresh");
        })
        .catch(error => {
            console.error('Error:', error);
        });
}

export const cb_expense_types = () => {
    fetch('/get_all/expense_types')
        .then(checkStatus).then(parseJSON)
        .then(data => {
            $("#dt-idexpensetype").find("option").remove().end() // delete options
            $("#dt-idexpensetype").append('<option selected disabled value="">Seleccione opción</option>');
            data.forEach((item) => {
                $("#dt-idexpensetype").append(`<option value="${item.id}" data-subtext="${item.description}">${item.name}</option>`);
            });
            $("#dt-idexpensetype").selectpicker("refresh");
        })
        .catch(error => {
            console.error('Error:', error);
        });
}
