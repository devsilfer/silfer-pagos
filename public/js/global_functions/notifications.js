export const notification_toast_r = (tipo, mensaje, title, positionyx = "bottom-right", delay = "1500") => {
    if (tipo === "warning") {
        toastr.warning(mensaje, title, {
            positionClass: "toast-" + positionyx,
            timeOut: delay, closeButton: !0, debug: !1, newestOnTop: !0, progressBar: !0, preventDuplicates: !0, onclick: null, showDuration: "300",
            hideDuration: "1000", extendedTimeOut: "1000", showEasing: "swing", hideEasing: "linear", showMethod: "fadeIn", hideMethod: "fadeOut", tapToDismiss: !1
        });
    } else if (tipo === "error") {
        toastr.error(mensaje, title, {
            positionClass: "toast-" + positionyx,
            timeOut: delay, closeButton: !0, debug: !1, newestOnTop: !0, progressBar: !0, preventDuplicates: !0, onclick: null, showDuration: "300",
            hideDuration: "1000", extendedTimeOut: "1000", showEasing: "swing", hideEasing: "linear", showMethod: "fadeIn", hideMethod: "fadeOut", tapToDismiss: !1

        });
    } else if (tipo === "info") {
        toastr.info(mensaje, title, {
            positionClass: "toast-" + positionyx,
            timeOut: delay, closeButton: !0, debug: !1, newestOnTop: !0, progressBar: !0, preventDuplicates: !0, onclick: null, showDuration: "300",
            hideDuration: "1000", extendedTimeOut: "1000", showEasing: "swing", hideEasing: "linear", showMethod: "fadeIn", hideMethod: "fadeOut", tapToDismiss: !1
        });
    }
};


export const message_sweetAlert = (estado, title, text) => {
    if (estado === 0) {
        Swal.fire(
            {
                title: title,
                text: text,
                icon: 'error',
                confirmButtonColor: '#0A58CA',
                confirmButtonText: 'De acuerdo',
            }
        );
    } if (estado === 1) {
        Swal.fire(
            {
                title: 'ERROR!',
                text: "Ingresar credenciales",
                icon: 'error',
                confirmButtonColor: '#0A58CA',
                confirmButtonText: 'De acuerdo',
            }
        );
    }
};

export const confirmation_sweetAlert = async (title, message, icon) => {
    const response = await Swal.fire({
        title: title,
        text: message,
        icon: icon,
        showCancelButton: true,
        confirmButtonColor: "#0A58CA",
        cancelButtonColor: "#6C757D",
        confirmButtonText: "Confirmar",
        cancelButtonText: "Cancelar",
    })
    return response;
};