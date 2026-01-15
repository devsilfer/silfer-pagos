import { checkStatus, parseJSON } from '../global_functions/responses.js';
import { notification_toast_r } from '../global_functions/notifications.js';
import { payments_payouts_netprofit } from './investigation/payments_payouts_netprofit.js'
import { payments_per_type } from './investigation/payments_per_type.js'
import { payouts_per_type } from './investigation/payouts_per_type.js'
import { payments_per_career } from './investigation/payments_per_career.js'
import { payouts_per_career } from './investigation/payouts_per_career.js'
import { services_number } from './investigation/services_number.js'
import { customers_number } from './investigation/customers_number.js'
import { payments_per_department } from './investigation/payments_per_department.js'
import { init_selectpicker } from '../global_functions/selectpicker.js';
init_selectpicker();


const update_graphics = (year, month1, month2) => {
    payments_payouts_netprofit(year, month1, month2);
    payments_per_type(year, month1, month2);
    payouts_per_type(year, month1, month2);
    payments_per_career(year, month1, month2);
    payouts_per_career(year, month1, month2);
    services_number(year, month1, month2);
    customers_number(year, month1, month2);
    payments_per_department(year, month1, month2);
}

const clear_graphics = () => {
    $('#chart_total').html('');
    $('#chart_payments_per_type').html('');
    $('#chart_payouts_per_type').html('');
    $('#chart_payments_per_career').html('');
    $('#chart_payouts_per_career').html('');
    $('#chart_services_number').html('');
    $('#chart_customers_number').html('');
}

const initial_graphic = () => {
    const currentDate = new Date();
    const currentYear = currentDate.getFullYear();
    const currentMonth = currentDate.getMonth() + 1; // Adding 1 to the zero-based index

    $('#dt-year').selectpicker('val', currentYear.toString());
    $('#dt-month2').selectpicker('val', currentMonth.toString());

    if (currentMonth < 6) {
        $('#dt-month1').selectpicker('val', '1');
        update_graphics(currentYear, 1, currentMonth);
    }
    else {
        const month1 = currentMonth - 6;
        $('#dt-month1').selectpicker('val', month1.toString());
        update_graphics(currentYear, month1, currentMonth);
    }
}

initial_graphic();

$('#dt-year').on('change', function () {
    const year = $('#dt-year').val();
    const month1 = $('#dt-month1').val();
    const month2 = $('#dt-month2').val();
    update_graphics(year, month1, month2);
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
    update_graphics(year, month1, month2);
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
    update_graphics(year, month1, month2);
});
