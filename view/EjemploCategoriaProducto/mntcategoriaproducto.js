$(document).ready(function () {

    /////////////////////////////////////
    //            TIPS                //
    ///////////////////////////////////
    // Ocultar dinámicamente la columna con índice 2 (tercera columna)
    // ----> $('#miTabla').DataTable().column(2).visible(false);

    /////////////////////////////////////
    //          FIN DE TIPS           //
    ///////////////////////////////////

    /* DATEPICKER DE FILTRO DATATABLES */
    // Aplicar la máscara para fecha dd/mm/yyyy
    //9 : numeric
    //a: alphabetical
    // * : alphanumeric

    $('#dateCreateFilter').inputmask('99-99-9999');
    // NO FUNCIONA - Muestra la máscara pero no permite escribir.
    //$('#prod_telefono').inputmask('(+99) 999-999-999');


    // Configura el datepicker en español
    $.datepicker.setDefaults($.datepicker.regional['es']);

    $('#dateCreateFilter').datepicker({
        showAnim: "slideDown",
        dateFormat: 'dd-mm-yy',
        showOtherMonths: true,
        selectOtherMonths: true,
        numberOfMonths: 1
    });

    /* DATEPICKER DE MODAL FECHA EVENTO */

    // Aplicar la máscara para el formato dd-mm-aaaa (puedes cambiarla si lo deseas)
    $('#fecha_categoria').inputmask('99-99-9999');
    $('#fecha_categoria').datepicker({
        appendTo: '#modalCategoria',
        showAnim: "slideDown",
        dateFormat: 'dd-mm-yy',
        showOtherMonths: true,
        selectOtherMonths: true,
        numberOfMonths: 1,
        beforeShow: function (input, inst) {
            // Corrección de posición
            setTimeout(function () {
                inst.dpDiv.css({
                    'position': 'absolute',
                    'top': $(input).offset().top + $(input).outerHeight(),
                    'left': $(input).offset().left
                });
            }, 0);
        }
    });

    $('#fecha_producto').inputmask('99-99-9999');
    $('#fecha_producto').datepicker({
        appendTo: '#modalProducto .modal-body',
        showAnim: "slideDown",
        dateFormat: 'dd-mm-yy',
        showOtherMonths: true,
        selectOtherMonths: true,
        numberOfMonths: 1,
        beforeShow: function (input, inst) {
            // Corrección de posición
            setTimeout(function () {
                inst.dpDiv.css({
                    'position': 'absolute',
                    'top': $(input).offset().top + $(input).outerHeight(),
                    'left': $(input).offset().left
                });
            }, 0);
        }
    });

    // Borrar fecha y horario asociado
    $('#borrarFechaCategoria').on('click', function () {
        // 1. Limpiar campos del formulario
        $('#fecha_categoria').val('');
    });
    // Cambiar el cursor para el botón de borrar fecha evento
    $('#borrarFechaCategoria').on('mouseenter', function () {
        $(this).css('cursor', 'pointer');
    }).on('mouseleave', function () {
        $(this).css('cursor', 'default');
    });

    /////////////////////////////////////
    //     FORMATEO DE CAMPOS          //
    ///////////////////////////////////

    var formValidator = new FormValidator('formCategoria', {
        nombre_categoria: {
            required: true
        },
        fecha_categoria: {
            required: true
        }
    });

    var formValidator2 = new FormValidator('formProducto', {
        nombre_producto: {
            required: true
        },
        categoria_id: {
            required: true
        }
    });

    function configurarSelect2Categoria(selector = '#categoria_id') {
        $(selector).select2({
            width: '100%',
            dropdownParent: $('#modalProducto .modal-content'),
            dropdownPosition: 'below',
            dropdownAutoWidth: true,
            placeholder: 'Seleccione una categoría',
            allowClear: true
        });
    }

    /////////////////////////////////////////
    //     CONTROL DE ACORDEONES          //
    ////////////////////////////////////////

    // 1. Comportamiento para el acordeón de Filtros de Carreras
    $('#collapseCategorias').on('show.bs.collapse', function () {
        $('#accordion-toggle-categorias')
            .removeClass('bg-primary')
            .addClass('bg-info')
            .css('color', 'white');
    });

    $('#collapseCategorias').on('hide.bs.collapse', function () {
        $('#accordion-toggle-categorias')
            .removeClass('bg-info')
            .addClass('bg-primary')
            .css('color', '#e6f0fa');
    });

    $('#accordion-toggle-categorias').hover(
        function () { $(this).css('opacity', '0.9'); },
        function () { $(this).css('opacity', '1'); }
    );

    // 2. Comportamiento para el acordeón de Acciones de Carrera
    $('#collapseAcciones').on('show.bs.collapse', function () {
        $('#accordion-toggle-acciones')
            .removeClass('bg-primary')
            .addClass('bg-info')
            .css('color', 'white');
    });

    $('#collapseAcciones').on('hide.bs.collapse', function () {
        $('#accordion-toggle-acciones')
            .removeClass('bg-info')
            .addClass('bg-primary')
            .css('color', '#e6f0fa');
    });

    $('#accordion-toggle-acciones').hover(
        function () { $(this).css('opacity', '0.9'); },
        function () { $(this).css('opacity', '1'); }
    );


    /////////////////////////////////////////
    //     FIN FORMATEO DE CAMPOS          //
    ////////////////////////////////////////

    /////////////////////////////////////
    // INICIO DE LA TABLA DE EVENTOS //
    //         DATATABLES             //
    ///////////////////////////////////
    // Configuración del DataTable para gestionar los eventos del empleado
    var datatable_categoriasConfig = {
        processing: true,
        layout: {
            bottomEnd: {
                paging: {
                    firstLast: true,
                    numbers: false,
                    previousNext: true
                }
            },
            top2Start: 'pageLength',
        },
        language: {
            paginate: {
                first: '<i class="bi bi-chevron-double-left"></i>',
                last: '<i class="bi bi-chevron-double-right"></i>',
                previous: '<i class="bi bi-chevron-compact-left"></i>',
                next: '<i class="bi bi-chevron-compact-right"></i>'
            }
        },
        // Definimos solo las columnas que queremos mostrar al usuario
        columns: [
            { name: 'control', data: null, defaultContent: '', className: 'details-control sorting_1 text-center' }, // Columna 0: Mostrar más
            { name: 'id', data: 'id', className: 'text-center' }, // Columna 1: Id
            { name: 'nombre', data: 'nombre', className: 'text-center' }, // Columna 2: Nombre
            { name: 'fecha', data: 'fecha', className: 'text-center' }, // Columna 3: Fecha
            { name: 'verProductos', data: null, defaultContent: '' },  // Columna 4: Ver productos 
            { name: 'editar', data: null, defaultContent: '' },  // Columna 5: Botón para Editar
        ],

        columnDefs: [
            // Columna 0: BOTÓN MÁS 
            {
                targets: 'control:name', width: '5%', searchable: false, orderable: false, className: "text-center"
            },
            // Columna 1: ID 
            {
                targets: 'id:name', width: '5%', searchable: false, orderable: false, className: "text-center"
            },
            {
                // Columna 2: Nombre (recorta a 20 caracteres)
                targets: 'nombre:name',
                width: '50%',
                className: "text-center",
                searchable: true,
                orderable: true,
                render: function (data) {
                    if (!data) return '';
                    const maxLength = 20;
                    return (data.length > maxLength)
                        ? data.substring(0, maxLength) + '...'
                        : data;
                }
            },
            {
                // Columna de Fecha
                targets: 'fecha:name',
                width: '10%',
                searchable: true,
                orderable: true,
                className: "text-center",
                render: function (data, type, row) {
                    // Maneja casos donde data sea undefined/null
                    if (!data) return '';

                    if (type === "display" || type === "filter") {
                        return formatoFechaEuropeo(data); // Muestra "DD-MM-YYYY"
                    }
                    return data; // Ordenamiento/filtro usa "YYYY-MM-DD" (original)
                }
            },
            {
                // Columna 4 - Versión óptima con Bootstrap
                targets: 'verProductos:name',
                width: '10%',
                render: function (data, type, row) {
                    return `
                    <button type="button" class="btn btn-primary btn-sm ver-productos"
                        title="Ver listado completo de productos"
                        data-id="${row?.id || ''}"
                        data-bs-toggle="tooltip"
                        data-bs-placement="top">
                        <i class="far fa-calendar-check"></i>
                        <span class="d-none d-md-inline ms-2">Productos</span>
                    </button>`;
                }
            },
            {
                // Columna 5: Botón para Editar
                targets: 'editar:name',
                width: '5%',
                searchable: false,
                orderable: false,
                className: "text-center",
                render: function (data, type, row) {
                    if (!row || !row.id) {
                        console.error('Datos de fila incompletos:', row);
                        return '';
                    }
                    return `<button type="button" class="btn btn-info btn-sm editarCategoria"
                                  data-toggle="tooltip-primary" data-placement="top" 
                                  title="Editar"
                                  data-id="${row.id || ''}" 
                                  data-nombre="${row.nombre || ''}" 
                                  data-fecha="${row.fecha || ''}">
                              <i class="fa-solid fa-edit"></i>
                            </button>`;
                }
            },
        ],

        ajax: {
            url: "../../controller/categorias.php?op=listar",
            type: 'GET',
            dataSrc: function (json) {
                // Compatible con ambas estructuras: directa o {data: [...]}
                return json.data || json;
            },
            error: function (xhr, error, thrown) {
                console.error('Error al cargar eventos:', error);
                return []; // Devuelve array vacío en caso de error
            }
        },
        order: [[3, 'asc']], // ordenar por la columna 4 - fecha carrera 
        rowGroup: {
            dataSrc: function (row) {
                return formatoFechaEuropeoSoloFecha(row.fecha);
            },
            startRender: function (rows, group) {
                let $row = $('<tr/>').append('<td colspan="9" class="group-header">' + group + ' / ' + rows.count() + ' categoria/s' + '</td>');
                console.log("Fila creada:", $row[0].outerHTML); // Imprime el HTML de la fila);
                return $row;
            } // de la function startRender
        }, // de la rowGroup
        initComplete: function () {
            const api = this.api();

            // Aplicar filtro al inicializar la tabla
            aplicarFiltro(api);
        }
    };

    ////////////////////////////
    // FIN DE LA TABLA DE    //
    ///////////////////////////


    /************************************/
    //     ZONA DE DEFINICIONES        //
    /**********************************/
    // Definición inicial de la tabla de empleados
    var $table = $('#categorias_data');  /*<--- Es el nombre que le hemos dado a la tabla en HTML */
    var $tableConfig = datatable_categoriasConfig; /*<--- Es el nombre que le hemos dado a la declaración de la definicion de la tabla */
    //var $columSearch = 3; /* <-- Es la columna en la cual al hacer click el valor se colocará en la zona de search y se buscará */
    var $tableBody = $('#categorias_data tbody'); /*<--- Es el nombre que le hemos dado al cuerpo de la tabla en HTML */
    /* en el tableBody solo cambiar el nombre de la tabla que encontraremos en HTML*/
    var $columnFilterInputs = $('#categorias_data tfoot input'); /*<--- Es el nombre que le hemos dado a los inputs de los pies de la tabla en HTML */
    /* en el $columnFilterInputs solo cambiar el nombre de la tabla que encontraremos en HTML*/

    //ejemplo -- var table_e = $('#employees-table').DataTable(datatable_employeeConfig);
    var table_e = $table.DataTable($tableConfig);

    // Cada vez que cambia el filtro, redibujamos la tabla
        $('input[name="filterDates"]').on('change', function () {
          aplicarFiltro(table_e);  // Aplicar filtro cuando se cambia
        });

    function format(d) {
        return `
        <div class="card border-primary mb-3" style="overflow: visible;">
            <div class="card-header bg-primary text-white">
                <div class="d-flex align-items-center">
                    <i class="bi bi-calendar-event fs-3 me-2"></i>
                    <h5 class="card-title mb-0">Detalles del Evento</h5>
                </div>
            </div>
            <div class="card-body p-0" style="overflow: visible;">
                <table class="table table-borderless table-striped table-hover mb-0">
                    <tbody>
                        <tr>
                            <th scope="row" class="ps-4 w-25 align-top"><i class="bi bi-tag me-2"></i>ID</th>
                            <td class="pe-4" style="white-space: pre-wrap; word-wrap: break-word;">${d.id || '<span class="text-muted fst-italic">No tiene un id de categoría</span>'}</td>
                        </tr>
                        <tr>
                            <th scope="row" class="ps-4 align-top"><i class="bi bi-card-heading me-2"></i>Nombre</th>
                            <td class="pe-4" style="white-space: pre-wrap; word-wrap: break-word;">${d.nombre || '<span class="text-muted fst-italic">No tiene un nombre de categoría</span>'}</td>
                        </tr>
                        <tr>
                            <th scope="row" class="ps-4 align-top">
                                <i class="bi bi-text-paragraph me-2"></i>Fecha
                            </th>
                            <td class="pe-4">
                                <div class="bg-light p-2 rounded" style="white-space: pre-wrap; word-wrap: break-word;">
                                    ${d.fecha
                ? formatoFechaEuropeo(d.fecha)
                : '<span class="text-muted fst-italic">No tiene una fecha</span>'}
                                </div>
                            </td>
                    </tbody>
                </table>
            </div>
            <div class="card-footer bg-transparent border-top-0 text-end">
                <small class="text-muted">Actualizado: ${new Date().toLocaleDateString()}</small>
            </div>
        </div>`;
    }

    // NO TOCAR, se configura en la parte superior --> funcion format(d)
    $tableBody.on('click', 'td.details-control', function () {
        var tr = $(this).closest('tr');
        var row = table_e.row(tr);

        if (row.child.isShown()) {
            // Esta fila ya está abierta, la cerramos
            row.child.hide();
            tr.removeClass('shown');
        } else {
            // Abrir esta fila
            row.child(format(row.data())).show();
            tr.addClass('shown');
        }
    });



    /************************************/
    //   FIN ZONA DE DEFINICIONES      //
    /**********************************/

    //////////////////////////////////////
    // Función para cargar tipos de evento en select //
    //////////////////////////////////////
    function cargarCategoriasEnSelect(selectId, idCategoriaSeleccionada = null) {
        $.get("../../controller/categorias.php?op=listar", function (response) {
            console.log(response); // Verificamos la respuesta

            let $select = $(selectId);
            $select.empty(); // Limpiar opciones actuales

            // Agregar opción por defecto según el tipo de select
            const textoPorDefecto = "-- Selecciona una categoría --";

            $select.append($('<option>', {
                value: '',
                text: textoPorDefecto
            }));

            // Verificar si la respuesta contiene la propiedad 'data' y si es un array
            if (response && Array.isArray(response.data) && response.data.length > 0) {
                response.data.forEach(function (categoria) {
                    let option = $('<option>', {
                        value: categoria.id,
                        text: categoria.nombre
                    });

                    // Si hay una categoría seleccionada, marcarla
                    if (idCategoriaSeleccionada && categoria.id == idCategoriaSeleccionada) {
                        option.prop('selected', true);
                    }

                    $select.append(option);
                });
            } else {
                // Si no hay categorías, mostrar un mensaje
                $select.append($('<option>', {
                    value: '',
                    text: 'No hay categorías disponibles'
                }));
            }
        }, "json").fail(function (xhr, status, error) {
            console.error("Error al cargar categorías:", error);
            $(selectId).html(
                $('<option>', {
                    value: '',
                    text: 'Error al cargar categorías'
                })
            );
        });
    }


    ////////////////////////////////////////////
    //   INICIO ZONA FUNCIONES DE APOYO      //
    //////////////////////////////////////////

    /////////////////////////////////////
    //   INICIO ZONA DELETE EVENTOS  //
    ///////////////////////////////////

    ///////////////////////////////////////
    //      INICIO ZONA NUEVO           //
    //        BOTON DE NUEVO           // 
    /////////////////////////////////////
    // CAPTURAR EL CLICK EN EL BOTÓN DE NUEVO

    $(document).on('click', '#btnnuevo', function (event) {
        event.preventDefault();
        $('#mdltituloCategoria').text('Nuevo registro de categoría');

        $('#modalCategoria').modal('show');

        // Limpiar el formulario
        $("#formCategoria")[0].reset();

        // RESETEAR ID SEGURO
        $('#formCategoria').find('input[name="id"]').val("");

        // Limpiar las validaciones
        formValidator.clearValidation(); // Llama al método clearValidation

        // Mostrar el mantenimiento(modal) con el foco en el primer campo
        $('#modalCategoria').on('shown.bs.modal', function () {
            $('#modalCategoria .modal-body #nombre').focus();
        });

    });

    // CAPTURAR EL CLICK EN EL BOTÓN DE SALVAR
    $(document).on('click', '#btnGuardarCategoria', async function (event) {
        event.preventDefault();

        // Recoger el valor de cada input del formulario
        var idC = $('#formCategoria').find('input[name="id_categoria"]').val().trim();
        var nombreC = $('#formCategoria').find('input[name="nombre_categoria"]').val().trim();
        const fechaInput = $('#formCategoria').find('input[name="fecha_categoria"]').val().trim();
        let fechaFormateada = "";
        if (fechaInput !== "") {
            const parts = fechaInput.split('-');
            if (parts.length === 3) {
                fechaFormateada = `${parts[2]}-${parts[1]}-${parts[0]}`;
            }
        }

        // Validar el formulario usando FormValidator
        const isValid = formValidator.validateForm(event);

        // Si la validación falla, no enviar el formulario
        if (!isValid) {
            toastr.error(`Por favor, corrija los errores en el formulario.`, 'Error de Validación');
            return; // Salir de la función si la validación falla
        }
        // primero <<nombre del campo de la BD>>:<<nombre de la variable>
        var datosFormulario = {
            nombre: $('#formCategoria').find('input[name="nombre_categoria"]').val().trim(),
            fecha: fechaFormateada
        };

        // Solo agregar `id_estado` si tiene un valor
        if (idC.trim() != "") {
            datosFormulario.id = idC;
        }

        var formData = new FormData();

        // Agregar los datos al objeto FormData
        for (var key in datosFormulario) {
            formData.append(key, datosFormulario[key]);
        }

        $.ajax({
            url: "../../controller/categorias.php?op=guardaryeditar",
            type: "POST",
            data: formData,
            processData: false, // Evitar que jQuery procese los datos
            contentType: false, // Evitar que jQuery establezca el tipo de contenido
            success: function (data) {
                $('#modalCategoria').modal('hide');
                recargarSoloTablaCategoria();
                $("#formCategoria")[0].reset();
                // Alternativa 1 de información
                //swal.fire(
                //    'Guardado',
                //    'El producto ha sido guardado',
                //    'success'
                //);
                // Alternativa 2 de información con toastr
                //https://codeseven.github.io/toastr/demo.html
                toastr["success"]("La categoría ha sido guardada", "Guardado");
            },
            error: function (xhr, status, error) {
                swal.fire(
                    'Error',
                    'No se pudo guardar la categoría',
                    'error'
                );
            }
        });
    });

    ///////////////////////////////////////
    //      FIN ZONA NUEVO           //
    /////////////////////////////////////


    ///////////////////////////////////////
    //      INICIO ZONA EDITAR           //
    //        BOTON DE EDITAR           //
    /////////////////////////////////////
    // CAPTURAR EL CLICK EN EL BOTÓN DE EDITAR
    $(document).on('click', '.editarCategoria', function (event) {
        event.preventDefault();

        // Limpiar las validaciones
        formValidator.clearValidation(); // Llama al método clearValidation

        let idCategoria = $(this).data('id');
        //        console.log('Antes del click', id);
        $.post("../../controller/categorias.php?op=mostrar", { id: idCategoria }, function (data) {
            //console.log('Datos recibidos del servidor:', data);

            if (data) {
                // Podría ser que los datos estén llegando como una cadena JSON
                // Intentemos parsear si es necesario
                if (typeof data === 'string') {
                    try {
                        data = JSON.parse(data);
                    } catch (e) {
                        console.error('Error al parsear JSON:', e);
                    }
                }

                //console.log('Datos parseados:', data);

                $('mdltituloCategoria').text('Edición categoría');
                $('#modalCategoria').modal('show');

                $('#modalCategoria .modal-body #id_categoria').val(data.id);
                $('#modalCategoria .modal-body #nombre_categoria').val(data.nombre);
                $('#modalCategoria .modal-body #fecha_categoria').val(formatoFechaEuropeo(data.fecha));

            } else {
                console.error('Error: Datos no encontrados');
            }
        }).fail(function (xhr, status, error) {
            console.error('Error en la solicitud AJAX:', status, error);
            console.error('Respuesta del servidor:', xhr.responseText);
        });
    });

    ///////////////////////////////////////
    //        FIN ZONA EDITAR           //
    /////////////////////////////////////


    ////////////////////////////////////////////////////////
    //        ZONA FILTROS RADIOBUTTON CABECERA           //
    ///////////////////////////////////////////////////////
    // Escuchar cambios en los radio buttons
    // Si es necesario filtrar por texto en lugar de valores numéricos, hay que asegurarse que los valores de los radio buttons coincidan con los valores de la columna.
    // Función para aplicar el filtro a la tabla
function aplicarFiltro(api) {
    var filtro = $('input[name="filterDates"]:checked').val();
    var ahora = new Date(); // Fecha y hora exactas actuales

    // 2. Limpiamos filtros previos (solo para nuestra tabla)
    $.fn.dataTable.ext.search = [];

    if (filtro !== "all") {
        $.fn.dataTable.ext.search.push(function(settings, data, dataIndex) {
            // Verificamos que el filtro solo se aplique a nuestra tabla de categorías
            if (settings.nTable.id !== 'categorias_data') {
                return true; // Ignoramos completamente otras tablas
            }

            var fila = api.row(dataIndex).data();
            
            // Protección contra datos incompletos
            if (!fila || !fila.fecha) return false;
            
            var fechaCategoria = new Date(fila.fecha);
            var esHoy = fechaCategoria.toDateString() === ahora.toDateString();

            switch(filtro) {
                case "past":
                    return fechaCategoria < ahora;
                case "current":
                    return esHoy;
                case "future":
                    return fechaCategoria > ahora;
                default:
                    return true;
            }
        });
    }

    // 3. Aplicamos el filtro y redibujamos SOLO nuestra tabla
    api.draw();

    // Mensaje si no hay resultados
    if (api.rows({ filter: 'applied' }).count() === 0) {
        var mensaje = {
            "past": "No hay categorías pasadas",
            "current": "No hay categorías para hoy", 
            "future": "No hay categorías futuras",
            "all": "No hay categorías registradas"
        }[filtro];

        $(api.table().body()).html(
            `<tr><td colspan="${api.columns().count()}" class="text-center">${mensaje}</td></tr>`
        );
    }
}

    ////////////////////////////////////////////////////////////
    //        FIN ZONA FILTROS RADIOBUTTON CABECERA          //
    //////////////////////////////////////////////////////////
    ////////////////////////////////////////////////
    //        ZONA FILTRO DE LA FECHA            //
    ///////////////////////////////////////////////
    $('#dateCreateFilter').on('change', function () {
        var value = $(this).val(); // Obtener el valor seleccionado
        //console.log(value);
        table_e.column(3).search(value).draw();
    });


    // borrar la fecha
    $('#borrarFechaFiltro').on('click', function () {
        $('#dateCreateFilter').val('');
    });

    // cambiar el cursor
    $('#borrarFechaFiltro').on('mouseenter', function () {
        $(this).css('cursor', 'pointer');
    }).on('mouseleave', function () {
        $(this).css('cursor', 'default');
    });
    ////////////////////////////////////////////////
    //     FIN ZONA FILTRO DE LA FECHA           //
    ///////////////////////////////////////////////
    ////////////////////////////////////////////////////////////
    //        FIN ZONA FILTROS RADIOBUTTON CABECERA          //
    //////////////////////////////////////////////////////////

    ////////////////////////////////////////////////
    //     FIN ZONA FILTRO DE LA FECHA           //
    ///////////////////////////////////////////////


    /*********************************************************** */
    /********************************************************** */
    /* A PARTIR DE AQUI NO TOCAR  SE ACTUALIZA AUTOMATICAMENTE */
    /******************************************************** */
    /******************************************************* */

    $columnFilterInputs.on('keyup', function () {
        var columnIndex = $(this).closest('th').index(); // Obtener el índice de la columna del encabezado correspondiente
        var searchValue = $(this).val(); // Obtener el valor del campo de búsqueda

        // Aplicar el filtro a la columna correspondiente
        table_e.column(columnIndex).search(searchValue).draw();

        // Actualizar el mensaje de filtro
        updateFilterMessage();
    });

    // Función para actualizar el mensaje de filtro activo
    function updateFilterMessage() {
        var activeFilters = false;

        // Revisamos si hay algún filtro activo en cualquier columna
        $columnFilterInputs.each(function () {
            if ($(this).val() !== "") {
                activeFilters = true;
                return false; // Si encontramos un filtro activo, salimos del loop
            }
        });

        // Revisamos si hay un filtro activo en la búsqueda global
        if (table_e.search() !== "") {
            activeFilters = true;
        }

        // Muestra u oculta el mensaje "Hay un filtro activo"
        if (activeFilters) {
            $('#filter-alert').show();
        } else {
            $('#filter-alert').hide();
        }
    }

    // Esto es solo valido para la busqueda superior //
    table_e.on('search.dt', function () {
        updateFilterMessage(); // Actualizar mensaje de filtro
    });
    ////////////////////////////////////////////////////////

    // Botón para limpiar los filtros y ocultar el mensaje ////////////////////////////////////////////
    $('#clear-filter').on('click', function () {
        //console.log('Limpiando filtros...');
        table_e.destroy();  // Destruir la tabla para limpiar los filtros

        // Limpiar los campos de búsqueda del pie de la tabla
        // ejemplo - $('#employees-table tfoot   input').each(function () {
        $columnFilterInputs.each(function () {
            //console.log('Campo:', $(this).attr('placeholder'), 'Valor antes:', $(this).val());
            $(this).val('');  // Limpiar cada campo input del pie y disparar el evento input
            //console.log('Valor después:', $(this).val());
        });

        table_e = $table.DataTable($tableConfig);

        // Ocultar el mensaje de "Hay un filtro activo"
        $('#filter-alert').hide();
    });
    ////////////////////////////////////////////
    //  FIN ZONA FILTROS PIES y SEARCH     //
    ///////////////////////////////////////////



    var datatable_productosConfig = {
        processing: true,
        layout: {
            bottomEnd: {
                paging: {
                    firstLast: true,
                    numbers: false,
                    previousNext: true
                }
            },
            top2Start: 'pageLength',
        },
        language: {
            paginate: {
                first: '<i class="bi bi-chevron-double-left"></i>',
                last: '<i class="bi bi-chevron-double-right"></i>',
                previous: '<i class="bi bi-chevron-compact-left"></i>',
                next: '<i class="bi bi-chevron-compact-right"></i>'
            },
            emptyTable: "No se ha seleccionado ningún evento" // Mensaje inicial simple
        },
        // Definimos solo las columnas que queremos mostrar al usuario
        columns: [
            { name: 'id', data: 'id', className: 'text-center' }, // Columna 0: id
            { name: 'nombre', data: 'nombre', className: 'text-center' }, // Columna 1: Nombre
            { name: 'categoria_id', data: 'categoria_id', className: 'text-center', visible: false },  // Columna 2: Botón para categoria id
        ],

        columnDefs: [
            // Columna 1: ID 
            {
                targets: 'id:name', width: '5%', searchable: false, orderable: false, className: "text-center"
            },
            {
                // Columna 2: Nombre (recorta a 20 caracteres)
                targets: 'nombre:name',
                width: '50%',
                className: "text-center",
                searchable: true,
                orderable: true,
                render: function (data) {
                    if (!data) return '';
                    const maxLength = 20;
                    return (data.length > maxLength)
                        ? data.substring(0, maxLength) + '...'
                        : data;
                }
            },
            // Columna 4: Categoria id 
            {
                targets: 'categoria_id:name', searchable: false, orderable: false, className: "text-center"
            },
        ],

        // En tu datatable_reservaeventosConfig:
        ajax: {
            url: "",
            type: 'GET',
            dataSrc: function (json) {
                // Maneja ambos formatos de respuesta
                return json.data || json;
            }
        }
    };



    ////////////////////////////
    // FIN DE LA TABLA DE    //
    ///////////////////////////


    /************************************/
    //     ZONA DE DEFINICIONES        //
    /**********************************/
    var $tableR = $('#productos_data');  /*<--- Es el nombre que le hemos dado a la tabla en HTML */
    var $tableConfigR = datatable_productosConfig; /*<--- Es el nombre que le hemos dado a la declaración de la definicion de la tabla */
    var $tableBodyR = $('#productos_data tbody'); /*<--- Es el nombre que le hemos dado al cuerpo de la tabla en HTML */
    var $columnFilterInputsR = $('#productos_data tfoot input'); /*<--- Es el nombre que le hemos dado a los inputs de los pies de la tabla en HTML */
    var table_r = $tableR.DataTable($tableConfigR);

        // Función de recarga mejorada
    function recargarTablas() {
    table_r.ajax.reload();
    table_e.ajax.reload(function () {
        $('input[name="filterDates"]:checked').trigger('change');
    }, false); // false = mantener la página actual
}

 function recargarSoloTablaCategoria() {
    table_e.ajax.reload(function () {
        $('input[name="filterDates"]:checked').trigger('change');
    }, false); // false = mantener la página actual
}

    // 3. Manejador del evento click para "Reservas"
    function cargarReservasParaProducto(categoriaId) {
        const url = "../../controller/productos.php?op=escogerPorCategoria&id=" + categoriaId;
        console.log("🔄 Cargando reservas para categoria ID:", categoriaId);

        table_r.search('').draw(); // Limpia búsqueda
        table_r.ajax.url(url).load(function (json) {
            console.log("Datos recibidos:", json);
            if (!json || !json.data) {
                console.error("Datos no válidos recibidos");
                table_r.clear().draw();
                return;
            }
        }, function (error) {
            console.error("Error al cargar datos:", error);
        });
    }

    $(document).on('click', '.ver-productos', function () {
        const categoriaId = $(this).data('id');
        cargarReservasParaProducto(categoriaId);
    });

    $(document).on('click', '#btnnuevoProducto', function (event) {
        event.preventDefault();

        // Muestra el modal
        $('#modalProducto').modal('show');

        // Limpiar el formulario - CAMBIO IMPORTANTE AQUÍ
        $("#formProducto")[0].reset();

        $('#formProducto').find('input[name="id_producto"]').val("");

        // Limpiar las validaciones
        formValidator2.clearValidation();
        configurarSelect2Categoria();
        // Cargar datos
        cargarCategoriasEnSelect("#categoria_id");
    });

    // CAPTURAR EL CLICK EN EL BOTÓN DE SALVAR RESERVA (Crear o Editar)
    $(document).on('click', '#btnGuardarProducto', async function (event) {
        event.preventDefault();

        // Obtener valores del formulario
        const idProducto = $('#formProducto').find('input[name="id_producto"]').val();
        const nombreProducto = $('#formProducto').find('input[name="nombre_producto"]').val();
        const categoriaIdP = $('#formProducto').find('select[name="categoria_id"]').val();

        // Validar formulario
        const isFormValid = formValidator2.validateForm(event);
        if (!isFormValid) {
            toastr.error("Por favor, corrija los errores en el formulario.", "Error de Validación");
            return;
        }

        // Crear reserva
        try {
            const formData = new FormData();
            formData.append("id", idProducto);
            formData.append("nombre", nombreProducto);
            formData.append("categoria_id", categoriaIdP);

            const response = await $.ajax({
                url: "../../controller/productos.php?op=guardaryeditar",
                type: "POST",
                data: formData,
                processData: false,
                contentType: false,
                dataType: 'json' // Añade esto para asegurar que jQuery interprete la respuesta como JSON
            });

            $('#modalProducto').modal('hide');
            recargarTablas();
            $("#formProducto")[0].reset();

            // Cambia estos mensajes para que coincidan con lo que devuelve el servidor
            toastr.success(response.message || "Operación realizada correctamente", "Éxito");
        } catch (error) {
            console.error("Error al guardar:", error);

            // Mejora el manejo de errores para mostrar el mensaje del servidor si existe
            const errorMsg = error.responseJSON && error.responseJSON.message
                ? error.responseJSON.message
                : "No se pudo completar la operación. Por favor, inténtelo de nuevo.";

            toastr.error(errorMsg, "Error");
        }
    });

    // Evento para filtrar por columnas (inputs en el footer)
    $columnFilterInputsR.on('keyup', function () {
        var columnIndex = $(this).closest('th').index(); // Índice de la columna
        var searchValue = $(this).val(); // Valor del input
        table_r.column(columnIndex).search(searchValue).draw(); // Aplicar filtro
        updateFilterMessage2(); // Actualizar mensaje de filtro
    });

    // Función para actualizar el mensaje de filtro activo
    function updateFilterMessage2() {
        var activeFilters = false;

        // Verificar filtros por columna
        $columnFilterInputsR.each(function () {
            if ($(this).val() !== "") {
                activeFilters = true;
                return false; // Salir del bucle si hay filtro
            }
        });

        // Verificar búsqueda global
        if (table_r.search() !== "") {
            activeFilters = true;
        }

        // Mostrar/ocultar alerta
        $('#filter-alert').toggle(activeFilters);
    }

    // Evento para búsqueda global (input superior)
    table_r.on('search.dt', function () {
        updateFilterMessage2();
    });

    // Botón para limpiar todos los filtros
    $('#clear-filter').on('click', function () {
        // Destruir y recrear la tabla
        table_r.destroy();

        // Limpiar inputs de filtro
        $columnFilterInputsR.each(function () {
            $(this).val('');
        });

        // Reconstruir DataTable
        table_r = $tableR.DataTable($tableConfigR);

        // Ocultar alerta
        $('#filter-alert').hide();
    });


}); // de document.ready
