export const map_chart_options = (topology, data) => {
    const options = {
        chart: {
            map: topology
        },

        title: {
            text: undefined
        },

        subtitle: {
            // text: 'Source map: <a href="http://code.highcharts.com/mapdata/countries/pe/pe-all.topo.json">Peru</a>'
        },

        mapNavigation: {
            enabled: true,
            buttonOptions: {
                verticalAlign: 'bottom'
            }
        },

        colorAxis: {
            min: 0,
            minColor: "#00FFFF",
            maxColor: "#FF0000"
        },

        series: [{
            data: data,
            name: 'Ingresos en Soles',
            states: {
                hover: {
                    color: '#BADA55'
                }
            },
            dataLabels: {
                enabled: false,
                useHTML: true,
                format: '{point.name}',
                // format: '<i class="fa-solid fa-location-dot"></i>',
            }
        }]
    }

    return options;
};
