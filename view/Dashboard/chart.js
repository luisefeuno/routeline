$(document).ready(function () {

var estadosYTotal = [
    { estado: $('[data-id="estado1"]'), total: $('[data-id="total1"]') },
    { estado: $('[data-id="estado2"]'), total: $('[data-id="total2"]') },
    { estado: $('[data-id="estado3"]'), total: $('[data-id="total3"]') },
    { estado: $('[data-id="estado4"]'), total: $('[data-id="total4"]') }
];

    // INPUT DE CALENDARIO DE FILTRO
    $.datepicker.setDefaults($.datepicker.regional['es']);

    $('#filtroFecha').datepicker({
        dateFormat: 'mm-yy', // Formato: Mes-Año
        changeMonth: true,   // Permite cambiar mes
        changeYear: true,    // Permite cambiar año
        showButtonPanel: true, // Muestra panel de botones
        showAnim: "slideDown",
        onClose: function(dateText, inst) {
            // Formatear la selección (oculta el día)
            $(this).datepicker('setDate', new Date(inst.selectedYear, inst.selectedMonth, 1));
        }
    });

    // BOTÓN FILTRAR FECHA
    $('#btnFiltrarFecha').click(function () {
        const fecha = $('#filtroFecha').val().split('-');
        const mes = parseInt(fecha[1]);
        const año = parseInt(fecha[2]);

        if (mes && año) {
            // Mostrar toast de carga
            const mensaje = `Obteniendo información para ${obtenerNombreMes(mes)} ${año}`;
            toastr.info(mensaje, 'Cargando datos...');

            // Llamar a gráficos y actualizar estados
            drawChart(mes, año);
            drawChart_2(mes, año);
            sacarEstados(mes, año, estadosYTotal);

            // Opcional: Cerrar el toast después de 1.5 segundos (si quieres)
            setTimeout(() => toastr.clear(), 1500);
        }
    });

/**
 * Dibuja el gráfico del pastel con mejor estilo y centrado
 */
function drawChart(mes, año) {
    const data = new google.visualization.DataTable();
    data.addColumn('string', 'Comercial');
    data.addColumn('number', 'Llamadas');

    $.ajax({
        url: `../../controller/chart.php?op=circuloxllamadasxcomercialxmes&mes=${mes}&año=${año}`,
        type: 'GET',
        dataType: 'json',
        success: function(response) {
            if (!response || response.length === 0) {
                $('#ch6').html(`
                    <div class="alert alert-warning text-center d-flex align-items-center justify-content-center" style="height: 600px;">
                        <div>
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            No hay datos disponibles para ${obtenerNombreMes(mes)} de ${año}
                        </div>
                    </div>
                `);

                // Reemplazo de Swal por toastr
                toastr.warning(`No se encontraron registros para ${obtenerNombreMes(mes)} ${año}`, 'Sin datos', {
                    timeOut: 2000,
                    closeButton: true
                });

            } else {
                const rows = [];
                for (let i = 0; i < response.length; i++) {
                    const llamadas = parseInt(response[i].mes_fecha);
                    if (!isNaN(llamadas)) {
                        rows.push([response[i].nombrecomercial, llamadas]);
                    }
                }

                if (rows.length > 0) {
                    data.addRows(rows);
                    const options = {
                        title: `Llamadas por Comercial (${obtenerNombreMes(mes)} de ${año})`,
                        width: '100%',
                        height: 600,
                        is3D: true,
                        pieSliceText: 'value',
                        fontSize: 14,
                        titleTextStyle: {
                            fontSize: 16,
                            bold: true,
                            color: '#333'
                        },
                        legend: {
                            position: 'labeled',
                            textStyle: {
                                color: '#333',
                                fontSize: 12
                            }
                        },
                        chartArea: {
                            left: '10%',
                            top: '15%',
                            width: '80%',
                            height: '70%'
                        },
                        backgroundColor: 'transparent',
                        colors: ['#4285F4', '#EA4335', '#FBBC05', '#34A853', '#673AB7',
                                 '#FF5722', '#009688', '#795548', '#9C27B0', '#3F51B5'],
                        animation: {
                            startup: true,
                            duration: 1000,
                            easing: 'inAndOut'
                        },
                        tooltip: {
                            textStyle: {
                                fontSize: 14
                            }
                        }
                    };

                    // Asegurar que el contenedor esté centrado
                    $('#ch6').css({
                        'display': 'flex',
                        'justify-content': 'center',
                        'align-items': 'center',
                        'margin': '0 auto'
                    });

                    const chart = new google.visualization.PieChart($('#ch6')[0]);
                    chart.draw(data, options);
                } else {
                    $('#ch6').html(`
                        <div class="alert alert-warning text-center d-flex align-items-center justify-content-center" style="height: 600px;">
                            <div>
                                <i class="fas fa-exclamation-circle me-2"></i>
                                Los datos para ${obtenerNombreMes(mes)} de ${año} no son válidos
                            </div>
                        </div>
                    `);
                }
            }
        },
        error: function(xhr, status, error) {
            console.error("Error fetching data: " + error);
            $('#ch6').html('<div class="alert alert-danger d-flex align-items-center justify-content-center" style="height: 600px;">Error al cargar el gráfico.</div>');

            // Reemplazo de Swal por toastr
            toastr.error('Ocurrió un problema al cargar los datos del gráfico circular', 'Error', {
                timeOut: 2000,
                closeButton: true
            });
        }
    });
}


/**
 * Dibuja el gráfico de columnas con mejor estilo y centrado
 */
    function drawChart_2(mes, año) {
        const data = new google.visualization.DataTable();
        data.addColumn('string', 'Comercial');
        data.addColumn('number', 'Llamadas');
        data.addColumn({ type: 'string', role: 'style' });

        $.ajax({
            url: `../../controller/chart.php?op=circuloxllamadasxcomercialxmes&mes=${mes}&año=${año}`,
            type: 'GET',
            dataType: 'json',
            success: function(response) {
                if (!response || response.length === 0) {
                    $('#chart_div').html(`
                        <div class="alert alert-warning text-center d-flex align-items-center justify-content-center" style="height: 600px;">
                            <div>
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                No hay datos disponibles para ${obtenerNombreMes(mes)} de ${año}
                            </div>
                        </div>
                    `);

                    // Mostrar toast en lugar de Swal
                    // HE COMENTADO ESE SWAL PORQUE EN CASO DE NO HABER EN EL PRIMER GRÁFICO, EN EL SEGUNDO TAMPOCO HABRÁN,
                    // POR LO QUE NO ES NECESARIO NOTIFICAR AL USUARIO 2 VECES DE LO MISMO
                    //toastr.warning(`No se encontraron registros para ${obtenerNombreMes(mes)} ${año}`, 'Sin datos', {
                    //    timeOut: 2000,
                    //    closeButton: true
                    //});

                } else {
                    const rows = [];
                    const colors = ['#4285F4', '#EA4335', '#FBBC05', '#34A853', '#673AB7',
                                '#FF5722', '#009688', '#795548', '#9C27B0', '#3F51B5'];

                    for (let i = 0; i < response.length; i++) {
                        const llamadas = parseInt(response[i].mes_fecha);
                        if (!isNaN(llamadas)) {
                            const color = colors[i % colors.length];
                            rows.push([response[i].nombrecomercial, llamadas, `color: ${color}`]);
                        }
                    }

                    if (rows.length > 0) {
                        data.addRows(rows);
                        const options = {
                            title: `Llamadas por Comercial (${obtenerNombreMes(mes)} de ${año})`,
                            width: '100%',
                            height: 600,
                            legend: { position: 'none' },
                            chartArea: {
                                left: '15%',
                                top: '15%',
                                width: '80%',
                                height: '70%'
                            },
                            colors: colors,
                            fontSize: 14,
                            titleTextStyle: {
                                fontSize: 16,
                                bold: true,
                                color: '#333'
                            },
                            hAxis: {
                                title: 'Comercial',
                                titleTextStyle: {
                                    color: '#333',
                                    italic: false
                                },
                                textStyle: {
                                    fontSize: 12
                                }
                            },
                            vAxis: {
                                title: 'Número de Llamadas',
                                titleTextStyle: {
                                    color: '#333',
                                    italic: false
                                },
                                minValue: 0
                            },
                            backgroundColor: 'transparent',
                            animation: {
                                startup: true,
                                duration: 1000,
                                easing: 'inAndOut'
                            },
                            bar: { groupWidth: '70%' }
                        };

                        // Asegurar que el contenedor esté centrado
                        $('#chart_div').css({
                            'display': 'flex',
                            'justify-content': 'center',
                            'align-items': 'center',
                            'margin': '0 auto'
                        });

                        const chart = new google.visualization.ColumnChart($('#chart_div')[0]);
                        chart.draw(data, options);
                    } else {
                        $('#chart_div').html(`
                            <div class="alert alert-warning text-center d-flex align-items-center justify-content-center" style="height: 600px;">
                                <div>
                                    <i class="fas fa-exclamation-circle me-2"></i>
                                    Los datos para ${obtenerNombreMes(mes)} de ${año} no son válidos
                                </div>
                            </div>
                        `);
                    }
                }
            },
            error: function(xhr, status, error) {
                console.error("Error fetching data: " + error);
                $('#chart_div').html('<div class="alert alert-danger d-flex align-items-center justify-content-center" style="height: 600px;">Error al cargar el gráfico.</div>');

                // Reemplazo de Swal por toastr
                toastr.error('Ocurrió un problema al cargar los datos del gráfico de columnas', 'Error', {
                    timeOut: 2000,
                    closeButton: true
                });
            }
        });
    }

  
    // BORRAR FECHA FILTRO
    $('#borrarFechaFiltro').click(function() {
        $('#filtroFecha').val('');
    });
    
    $('#borrarFechaFiltro')
    .on('mouseenter', function() {
        $(this).css({
            'cursor': 'pointer',
            'opacity': '0.8',
            'text-decoration': 'none'
        });
    })
    .on('mouseleave', function() {
        $(this).css({
            'cursor': 'default',
            'opacity': '1',
            'text-decoration': 'none'
        });
    });

    // CONFIGURACIÓN DE ACORDEÓN
    $('#collapseFecha').on('show.bs.collapse', function() {
        $('#accordion-fecha-toggle')
            .removeClass('bg-primary')
            .addClass('bg-info')
            .css('color', 'white');
    });

    $('#collapseFecha').on('hide.bs.collapse', function() {
        $('#accordion-fecha-toggle')
            .removeClass('bg-info')
            .addClass('bg-primary')
            .css('color', '#e6f0fa');
    });

    $('#accordion-fecha-toggle').hover(
        function() {
            $(this).css('opacity', '0.9');
        },
        function() {
            $(this).css('opacity', '1');
        }
    );

    // QUITAR FILTRO DE FECHA
    $('#btnQuitarFiltro').click(function() {
        let fechaActual = new Date();
        let mes = fechaActual.getMonth() + 1; // Los meses en JavaScript empiezan en 0
        let anio = fechaActual.getFullYear();

        $('#filtroFecha').val('');
        pintarGraficos();
        sacarEstados(mes, anio, estadosYTotal);

        // Reemplazado SweetAlert por Toastr
        toastr.success('Mostrando datos del mes actual', 'Filtro eliminado', {
            timeOut: 1000,
            closeButton: true
        });
    });


    function obtenerNombreMes(mes) {
        const meses = [
            'Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio',
            'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'
        ];
        return meses[mes - 1];
    }    

    // Load the Visualization API and the piechart package.
    google.charts.load('current', { 'packages': ['corechart'] });
    google.charts.setOnLoadCallback(function() {
        
        let fechaActual = new Date();
        let mes = fechaActual.getMonth() + 1; // Los meses en JavaScript empiezan en 0
        let anio = fechaActual.getFullYear();
        pintarGraficos();
        sacarEstados(mes, anio, estadosYTotal);
    });

    // Función para pintar ambos gráficos
    function pintarGraficos(mes = null, año = null) {
        const fechaActual = new Date();
        mes = mes !== null ? mes : fechaActual.getMonth() + 1;
        año = año !== null ? año : fechaActual.getFullYear();
        drawChart(mes, año);
        drawChart_2(mes, año);
    }

// Función para pintar los estados con sus totales asociados
function sacarEstados(mes, año) {
    console.log(`🚀 Iniciando sacarEstados para mes: ${mes}, año: ${año}`);

    estadosYTotal.forEach(({ estado, total }, index) => {
        let estadoTexto = estado.attr("data-value"); // Obtener el estado desde el atributo data-value
        console.log(`🟡 Estado ${index + 1}:`, estadoTexto);

        if (!estadoTexto) {
            console.warn(`⚠ Estado no reconocido en el HTML para índice ${index}. Elemento:`, estado);
            return;
        }

        console.log(`🔵 Procesando estado: ${estadoTexto}`);

        $.ajax({
            url: `../../controller/chart.php?op=circuloxllamadasxcomercialxmesxestado&mes=${mes}&año=${año}&estado=${encodeURIComponent(estadoTexto)}`,
            type: 'GET',
            dataType: 'json',
            success: function(response) {
                console.log(`✅ Respuesta recibida para estado: ${estadoTexto}`, response);

                if (!Array.isArray(response)) {
                    console.error(`❌ La respuesta de ${estadoTexto} no es un array válido:`, response);
                    return;
                }

                // Sumar correctamente las llamadas por cada estado
                const totalLlamadas = response.reduce((sum, item) => {
                    console.log(`📊 Sumando llamadas para ${estadoTexto}:`, item.mes_fecha);
                    return sum + (parseInt(item.mes_fecha) || 0);
                }, 0);

                console.log(`🟢 Total de llamadas para ${estadoTexto}:`, totalLlamadas);

                // Actualizar el elemento correcto con el total correspondiente
                total.text(totalLlamadas.toLocaleString()); // Solo actualiza su propio estado

                total.removeClass('text-muted text-success text-danger');
                totalLlamadas > 0 ? total.addClass('text-success') : total.addClass('text-muted');

            },
            error: function(xhr) {
                console.error(`❌ Error cargando ${estadoTexto}:`, xhr.responseText);
                total.text('Error')
                    .removeClass('text-muted text-success')
                    .addClass('text-danger');
            }
        });
    });

    console.log(`🔄 Finalizando ejecución de sacarEstados.`);
}


});