import { checkStatus, parseJSON } from '../../global_functions/responses.js';
import { column_chart_options } from '../apex_chart.js'

export const payments_payouts_netprofit = (year, month1, month2) => {
    let salesArray = [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0];
    let expensesArray = [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0];
    let netProfitArray = [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0];
    let monthsArray = ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dic'];

    const dataToSend = { year: year, month1: month1, month2: month2 };

    const requestOptions = {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
            'Content-Type': 'application/json' // Tipo de contenido (JSON en este caso)
        },
        body: JSON.stringify(dataToSend) // Convertir los datos a JSON
    };

    const promises = [
        fetch('/investigation/total_payments_by_month', requestOptions).then(parseJSON),
        fetch('/investigation/total_payouts_by_month', requestOptions).then(parseJSON),
    ];

    Promise.all(promises)
        .then((responses) => {
            // console.log(responses);
            // total_payments_by_month
            responses[0].data.forEach(item => salesArray[item.month - 1] = item.total_sales);

            // total_payouts_by_month
            responses[1].data.forEach(item => expensesArray[item.month - 1] = item.total_expenses);

            const init_pos = month1 - 1, last_pos = month2;
            // logic to calc net profit
            for (let i = init_pos; i < last_pos; i++) {
                netProfitArray[i] = salesArray[i] - expensesArray[i];
            }

            // get significant array
            salesArray = salesArray.slice(init_pos, last_pos);
            expensesArray = expensesArray.slice(init_pos, last_pos);
            netProfitArray = netProfitArray.slice(init_pos, last_pos);
            monthsArray = monthsArray.slice(init_pos, last_pos);

            const seriesArray = [
                {
                    name: 'Ingresos',
                    data: salesArray
                },
                {
                    name: 'Gastos',
                    data: expensesArray
                },
                {
                    name: 'Ganancia Neta',
                    data: netProfitArray
                }
            ]

            const options = column_chart_options(seriesArray, monthsArray,'palette1');

            const chart = new ApexCharts(document.querySelector("#chart_total"), options);
            $('#chart_total').html(''); // Destroy the existing chart if it exists
            chart.render();
        })
        .catch(error => {
            console.error('Error:', error);
        })
}
