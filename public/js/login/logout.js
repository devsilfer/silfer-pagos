import { checkStatus, parseJSON, redirect } from '../global_functions/responses.js';

$(document).ready(function () {

    $('#btn-logout').on('click', function (event) {
        event.preventDefault();

        fetch('/login/logout', {
            method: "GET",
            headers: { 'X-CSRF-TOKEN': $('input[name="_token"]').val() },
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