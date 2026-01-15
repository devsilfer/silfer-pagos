import { checkStatus, parseJSON, redirect } from '../global_functions/responses.js';

$(document).ready(function () {

    // Obtener una referencia al botón

    $('#btn-login').on('click', function (event) {
        event.preventDefault();

        const form = document.getElementById('form');
        const data = new FormData(form);

        fetch('/login/authenticate', {
            method: "POST",
            headers: { 'X-CSRF-TOKEN': $('input[name="_token"]').val() },
            body: data,
        })
            .then(checkStatus).then(parseJSON)
            .then((response) => {
                redirect(response);
            })
            .catch(function (error) {
                console.log("request failed", error);
            });
    });

});
