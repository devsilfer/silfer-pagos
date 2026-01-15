import { checkStatus, parseJSON } from '../../global_functions/responses.js';
import { stacked_column_chart_options } from '../apex_chart.js'

export const payments_per_career = (year, month1, month2) => {
    let careersArray = [];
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


    fetch('/investigation/careers_payments_by_month', requestOptions).then(parseJSON)
        .then((response) => {

            const init_pos = month1 - 1, last_pos = month2;

            // total_payments_by_month
            response.data.forEach(item => {
                careersArray.push(item.career);
            });

            // delete duplicates
            careersArray = [...new Set(careersArray)].sort();
            // console.log(careersArray);      //  ['Cat1', 'Cat2', 'Cat3', ...]

            let series = [];
            for (let i = 0; i < careersArray.length; i++) {
                let data = [];

                for (let j = init_pos; j < last_pos; j++) {
                    data.push(0);
                }

                // console.log(data);       // [0,0,0,...]
                const obj = {
                    name: careersArray[i],
                    data: data
                }
                series.push(obj);
            }

            // console.log(series);         // data with 0

            // data format
            // let prod1 = {
            //     name: 'Cat 1',
            //     data: [44, 55, 41, 67, 22, 43, 21, 49]
            // };

            response.data.forEach(item => {
                for (let z = 0; z < series.length; z++) {
                    if (item.career === series[z].name && item.month != null) {
                        // console.log('item.month - 1', item.month - 1);
                        // console.log('series[z].data[item.month - 1]', series[z].data[item.month - 1]);
                        // console.log('item.total', item.total);
                        series[z].data[item.month - 1] = item.total;
                    }
                }
            });
            // console.log(series);         // data filled
            monthsArray = monthsArray.slice(init_pos, last_pos);

            const options = stacked_column_chart_options(series, monthsArray,'palette5');
            const chart = new ApexCharts(document.querySelector("#chart_payments_per_career"), options);
            $('#chart_payments_per_career').html(''); // Destroy the existing chart if it exists
            chart.render();
        })
        .catch(error => {
            console.error('Error:', error);
        })
};
