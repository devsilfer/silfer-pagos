import { checkStatus, parseJSON } from '../global_functions/responses.js';

const money_format = number => {
    // Create a formatter instance for Peruvian Nuevo Sol (PEN) currency
    const formatter = new Intl.NumberFormat('es-PE', {
        style: 'currency',
        currency: 'PEN', // Currency code for Peruvian Nuevo Sol
        minimumFractionDigits: 2, // Ensure two decimal places
    });

    // Format the number as currency and return the formatted string
    return formatter.format(number);
};

const total_investigations = (year, month1, month2) => {
    let total = 0;
    fetch(`/investigation/total_investigations/${year}/${month1}/${month2}`)
        .then(parseJSON)
        .then(data => {
            total = data.data[0].total;
        })
        .catch(error => {
            console.error('Error:', error);
        })
        .finally(() => {
            $('#total_investigations').html(total);
        });
}

const total_new_customers = (year, month1, month2) => {
    let total = 0;
    fetch(`/investigation/total_new_customers/${year}/${month1}/${month2}`)
        .then(parseJSON)
        .then(data => {
            total = data.data[0].total;
        })
        .catch(error => {
            console.error('Error:', error);
        })
        .finally(() => {
            $('#total_new_customers').html(total);
        });
}

const total_stats = (year, month1, month2) => {
    const promises = [
        fetch('/investigation/total_investigation_sales/' + year + '/' + month1 + '/' + month2).then(parseJSON),
        fetch('/investigation/total_investigation_expenses/' + year + '/' + month1 + '/' + month2).then(parseJSON)
    ]
    let total_payments = 0;
    let total_payouts = 0;
    let total_net_profit = 0;
    Promise.all(promises)
        .then(responses => {
            total_payments = responses[0].data[0].total;
            total_payments ??= 0;
            total_payouts = responses[1].data[0].total;
            total_payouts ??= 0;
        })
        .catch(error => {
            console.log(error);
        })
        .finally(() => {
            total_net_profit = total_payments - total_payouts;
            $('#total_investigation_sales').html(money_format(total_payments.toFixed(2)));
            // $('#total_investigation_expenses').html(money_format(total_payouts));
            $('#total_net_profit').html(money_format(total_net_profit.toFixed(2)));
        });
}


const update_statistics = (year, month1, month2) => {
    total_investigations(year, month1, month2);
    total_new_customers(year, month1, month2);
    total_stats(year, month1, month2);
}

const clear_graphics = () => {
    $('#total_investigations').html('--');
    $('#total_new_customers').html('--');
    $('#total_investigation_sales').html('--');
}


const initial_statistic = () => {
    const currentDate = new Date();
    const currentYear = currentDate.getFullYear();
    const currentMonth = currentDate.getMonth() + 1; // Adding 1 to the zero-based index

    $('#dt-year').selectpicker('val', currentYear.toString());
    $('#dt-month2').selectpicker('val', currentMonth.toString());

    if (currentMonth < 6) {
        $('#dt-month1').selectpicker('val', '1');
        update_statistics(currentYear, 1, currentMonth);
    }
    else {
        const month1 = currentMonth - 6;
        $('#dt-month1').selectpicker('val', month1.toString());
        update_statistics(currentYear, month1, currentMonth);
    }
}

initial_statistic();


$('#dt-year').on('change', function () {
    const year = $('#dt-year').val();
    const month1 = $('#dt-month1').val();
    const month2 = $('#dt-month2').val();
    update_statistics(year, month1, month2);
});

$('#dt-month1').on('change', function () {
    const year = $('#dt-year').val();
    const month1 = $('#dt-month1').val();
    const month2 = $('#dt-month2').val();
    if (Number(month1) > Number(month2)) {
        clear_graphics();
        const message = 'No puede seleccionar un mes mayor igual al mes de fin';
        notification_toast_r("error", message, "Error!", "bottom-right", 2000);
        return;
    }
    update_statistics(year, month1, month2);
});

$('#dt-month2').on('change', function () {
    const year = $('#dt-year').val();
    const month1 = $('#dt-month1').val();
    const month2 = $('#dt-month2').val();
    if (Number(month2) < Number(month1)) {
        clear_graphics();
        const message = 'No puede seleccionar un mes menor al mes de inicio';
        notification_toast_r("error", message, "Error!", "bottom-right", 2000);
        return;
    }
    update_statistics(year, month1, month2);
});


