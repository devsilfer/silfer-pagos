import { map_chart_options } from '../highcharts.js';

export const payments_per_department = async (year, month1, month2) => {

    const db_departments = [
        { key: "pe-amazonas", name: "Amazonas" },
        { key: "pe-ancash", name: "Ancash" },
        { key: "pe-apurimac", name: "Apurimac" },
        { key: "pe-arequipa", name: "Arequipa" },
        { key: "pe-ayacucho", name: "Ayacucho" },
        { key: "pe-cajamarca", name: "Cajamarca" },
        { key: "pe-callao", name: "Callao" },
        { key: "pe-cusco", name: "Cusco" },
        { key: "pe-huancavelica", name: "Huancavelica" },
        { key: "pe-huanuco", name: "Huanuco" },
        { key: "pe-ica", name: "Ica" },
        { key: "pe-junin", name: "Junin" },
        { key: "pe-lalibertad", name: "La Libertad" },
        { key: "pe-lambayeque", name: "Lambayeque" },
        { key: "pe-lima", name: "Lima" },
        { key: "pe-loreto", name: "Loreto" },
        { key: "pe-madrededios", name: "Madre de Dios" },
        { key: "pe-moquegua", name: "Moquegua" },
        { key: "pe-pasco", name: "Pasco" },
        { key: "pe-piura", name: "Piura" },
        { key: "pe-puno", name: "Puno" },
        { key: "pe-sanmartin", name: "San Martin" },
        { key: "pe-tacna", name: "Tacna" },
        { key: "pe-tumbes", name: "Tumbes" },
        { key: "pe-ucayali", name: "Ucayali" },
    ]

    const topology = await fetch('../../../json/pe-all.topo.json').then(response => response.json());

    // console.log(topology);

    const dataToSend = { year: year, month1: month1, month2: month2 };

    const requestOptions = {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
            'Content-Type': 'application/json' // Tipo de contenido (JSON en este caso)
        },
        body: JSON.stringify(dataToSend) // Convertir los datos a JSON
    };

    const data_payments = await fetch('/investigation/payments_per_department_by_month', requestOptions).then(response => response.json());
    // console.log(data_payments);


    // Prepare demo data. The data is joined to map using value of 'hc-key'
    // property by default. See API docs for 'joinBy' for more info on linking
    // data and map.
    // const data = [
    //     ['pe-ica', 10], ['pe-cusco', 11], ['pe-ucayali', 12], ['pe-madrededios', 13],
    //     ['pe-sanmartin', 14], ['pe-amazonas', 15], ['pe-loreto', 100], ['pe-ayacucho', 17],
    //     ['pe-provinciadelima', 18], ['pe-huancavelica', 19], ['pe-junin', 20], ['pe-lima', 21],
    //     ['pe-lambayeque', 22], ['pe-tumbes', 23], ['pe-apurimac', 24], ['pe-arequipa', 25],
    //     ['pe-puno', 26], ['pe-moquegua', 27], ['pe-tacna', 28], ['pe-ancash', 29],
    //     ['pe-cajamarca',], ['pe-huanuco', 31], ['pe-callao', 32], ['pe-lalibertad', 33],
    //     ['pe-pasco', 34], ['pe-piura', 35]
    // ];


    const dataMap = [];

    data_payments.data.forEach(item => {
        const dp = db_departments.find((dp_item) => dp_item.name === item.department);
        const hcKey = dp.key;
        const dt_dep = [hcKey, item.total_payments]
        dataMap.push(dt_dep);
    });


    const options = map_chart_options(topology, dataMap)
    // Create the chart
    Highcharts.mapChart('container', options);
}
