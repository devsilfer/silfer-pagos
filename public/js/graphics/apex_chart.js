export const column_chart_options = (seriesArray, monthsArray, palette = 'palette1') => {

    const options = {
        series: seriesArray,
        chart: {
            type: 'bar',
            height: 350
        },
        plotOptions: {
            bar: {
                horizontal: false,
                columnWidth: '55%',
                endingShape: 'rounded'
            },
        },
        dataLabels: {
            enabled: false
        },
        stroke: {
            show: true,
            width: 2,
            colors: ['transparent']
        },
        xaxis: {
            categories: monthsArray,
        },
        yaxis: {
            title: {
                text: 'S/ (soles)'
            }
        },
        fill: {
            opacity: 1
        },
        tooltip: {
            y: {
                formatter: function (val) {
                    return "S/ " + val + " soles"
                }
            }
        },
        theme: {
            palette: palette // upto palette10
        }
    };

    return options;
}


export const hundred_percent_stacked_column_chart_options = (seriesArray, monthsArray, palette = 'palette1') => {
    const options = {
        series: seriesArray,
        chart: {
            type: 'bar',
            height: 350,
            stacked: true,
            stackType: '100%'
        },
        responsive: [{
            breakpoint: 480,
            options: {
                legend: {
                    position: 'bottom',
                    offsetX: -10,
                    offsetY: 0
                }
            }
        }],
        xaxis: {
            categories: monthsArray,
        },
        fill: {
            opacity: 1
        },
        legend: {
            position: 'right',
            offsetX: 0,
            offsetY: 50
        },
        theme: {
            palette: palette // upto palette10
        }
    };

    return options;
}


export const stacked_column_chart_options = (seriesArray, monthsArray, palette = 'palette1') => {

    const options = {
        series: seriesArray,
        chart: {
            type: 'bar',
            height: 350,
            stacked: true,
            toolbar: {
                show: true
            },
            zoom: {
                enabled: true
            }
        },
        responsive: [{
            breakpoint: 480,
            options: {
                legend: {
                    position: 'bottom',
                    offsetX: -10,
                    offsetY: 0
                }
            }
        }],
        plotOptions: {
            bar: {
                horizontal: false,
                borderRadius: 10,
                dataLabels: {
                    total: {
                        enabled: true,
                        style: {
                            fontSize: '13px',
                            fontWeight: 900
                        }
                    }
                }
            },
        },
        xaxis: {
            // type: 'datetime',
            categories: monthsArray,
        },
        yaxis: {
            title: {
                text: 'S/ (soles)'
            }
        },
        legend: {
            position: 'right',
            offsetY: 40
        },
        fill: {
            opacity: 1
        },
        tooltip: {
            y: {
                formatter: function (val) {
                    return "S/ " + val + " soles"
                }
            }
        },
        theme: {
            palette: palette // upto palette10
        }
    };

    return options;
}


export const stacked_bar_chart_options = (seriesArray, monthsArray, palette = 'palette1') => {
    const options = {
        series: seriesArray,
        chart: {
            type: 'bar',
            height: 350,
            stacked: true,
        },
        plotOptions: {
            bar: {
                horizontal: true,
                dataLabels: {
                    total: {
                        enabled: true,
                        offsetX: 0,
                        style: {
                            fontSize: '13px',
                            fontWeight: 900
                        }
                    }
                }
            },
        },
        stroke: {
            width: 1,
            colors: ['#fff']
        },
        title: {
            // text: 'Fiction Books Sales'
        },
        xaxis: {
            categories: monthsArray,
            labels: {
                formatter: function (val) {
                    return "S/ " + val + ""
                }
            }
        },
        yaxis: {
            title: {
                text: undefined
            },
        },
        tooltip: {
            y: {
                formatter: function (val) {
                    return "S/ " + val + " soles"
                }
            }
        },
        fill: {
            opacity: 1
        },
        legend: {
            position: 'top',
            horizontalAlign: 'left',
            offsetX: 40
        },
        theme: {
            palette: palette // upto palette10
        }
    };

    return options;
}

export const basic_area_chart_options = (seriesArray, monthsArray, palette = 'palette1') => {
    const options = {
        series: seriesArray,
        chart: {
            type: 'area',
            height: 350,
            zoom: {
                enabled: false
            }
        },
        dataLabels: {
            enabled: false
        },
        stroke: {
            curve: 'straight'
        },

        title: {
            // text: 'Fundamental Analysis of Stocks',
            align: 'left'
        },
        subtitle: {
            // text: 'Price Movements',
            align: 'left'
        },
        labels: monthsArray,
        xaxis: {
            // type: 'datetime',
        },
        yaxis: {
            opposite: false
        },
        legend: {
            horizontalAlign: 'left'
        },
        theme: {
            palette: palette // upto palette10
        }
    };

    return options;
}
