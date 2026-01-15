import { checkStatus, parseJSON } from '../../global_functions/responses.js';
import { basic_area_chart_options } from '../apex_chart.js'

export const customers_number = (year, month1, month2) => {
    let servicesArray = [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0];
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


    fetch('/investigation/customers_number_by_month', requestOptions).then(parseJSON)
        .then((response) => {
            const init_pos = month1 - 1, last_pos = month2;
            monthsArray = monthsArray.slice(init_pos, last_pos);

            response.data.forEach(item => {
                servicesArray[item.month - 1] = item.customers_number;
            });

            servicesArray = servicesArray.slice(init_pos, last_pos);

            const seriesArray = [{
                name: "Clientes Nuevos",
                data: servicesArray
            }]

            const options = basic_area_chart_options(seriesArray, monthsArray, 'palette3');
            const chart = new ApexCharts(document.querySelector("#chart_customers_number"), options);
            $('#chart_customers_number').html(''); // Destroy the existing chart if it exists
            chart.render();
        })
        .catch(error => {
            console.error('Error:', error);
        })
}
