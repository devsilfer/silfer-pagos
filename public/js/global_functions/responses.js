import { notification_toast_r } from './notifications.js';

// RESPUESTA HTTP
export const checkStatus = (response) => {
    if (response.status >= 200 && response.status < 300) {
        return response;
    }
    else {
        var error = new Error(response.statusText);
        error.response = response;
        throw error;
    }
}

// PARSE JSON
export const parseJSON = (response) => {
    return response.json();
}

// FUNCIÓN REDIRECT
export const redirect = (data) => {
    if (data.status) {
        notification_toast_r("info", data.message, "Éxito!", "top-right");
        setTimeout(function () {
            window.location = data.redirect;
        }, 1150);
    }
    else if (data.status == false) {
        console.log(data.message);
        notification_toast_r("error", data.message, "Error!", "top-right");
    }
    else {
        $.each(data.errors, function (key, val) {
            notification_toast_r("error", val, "Error", "top-right");
        });
    }
}

// FUNCIÓN MENSAJES
export const storeupdateMessage = (data) => {
    if (data.status == true) {
        notification_toast_r("info", data.message, "Éxito!");
        setTimeout(function () { $('#modalCreateUpdate').modal('hide'); }, 1000);
    } else {
        if (typeof (data.message) == 'string') {
            notification_toast_r("error", data.message, "Error!");
        }
        else if (typeof (data.message) == 'object') { // validators
            console.log('sdas');
            for (var campo in data.message) {
                if (data.message.hasOwnProperty(campo)) {
                    var messages = data.message[campo];
                    for (var i = 0; i < messages.length; i++) {
                        var message = messages[i];
                        notification_toast_r("error", message, "Error!", "bottom-right", 2000);
                    }
                }
            }
        }

    }
}

// FUNCIÓN MENSAJES
export const storeupdateMessageInvoice = (data) => {
    if (data.status == true) {
        notification_toast_r("info", data.message, "Éxito!");
        setTimeout(function () { $('#modalCreateUpdate_invoice').modal('hide'); }, 1000);
    } else {
        if (typeof (data.message) == 'string') {
            notification_toast_r("error", data.message, "Error!");
        }
        else if (typeof (data.message) == 'object') { // validators
            console.log('sdas');
            for (var campo in data.message) {
                if (data.message.hasOwnProperty(campo)) {
                    var messages = data.message[campo];
                    for (var i = 0; i < messages.length; i++) {
                        var message = messages[i];
                        notification_toast_r("error", message, "Error!", "bottom-right", 2000);
                    }
                }
            }
        }

    }
}

// FUNCIÓN MENSAJES
export const storeupdateMessageDeliverable = (data) => {
    if (data.status == true) {
        notification_toast_r("info", data.message, "Éxito!");
        setTimeout(function () { $('#modalCreateUpdate_deliverable').modal('hide'); }, 1000);
    } else {
        if (typeof (data.message) == 'string') {
            notification_toast_r("error", data.message, "Error!");
        }
        else if (typeof (data.message) == 'object') { // validators
            console.log('sdas');
            for (var campo in data.message) {
                if (data.message.hasOwnProperty(campo)) {
                    var messages = data.message[campo];
                    for (var i = 0; i < messages.length; i++) {
                        var message = messages[i];
                        notification_toast_r("error", message, "Error!", "bottom-right", 2000);
                    }
                }
            }
        }
    }
}

export const returnMessage = (data) => {
    if (data.status === true) {
        notification_toast_r("info", data.message, "Éxito!");
    } else {
        notification_toast_r("error", data.message, "Error!");
    }
}
