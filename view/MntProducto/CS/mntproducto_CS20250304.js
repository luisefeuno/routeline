$(document).ready(function () {

    /////////////////////////////////////
    // INICIO DE LA ESTRUCTURA COMUN   //
    ////////////////////////////////////
    // Extender las opciones por defecto de datatables
    $.extend(true, $.fn.dataTable.defaults, {
        autoWidth: false, // no ajustar el ancho de las columnas automáticamente
        info: true, // ocultar informacion, bajo de la tabla
        paging: true, // ocultar paginacion, muestra todos los registros
        searching: true, // ocultar buscador
        ordering: true, // ocultar ordenamiento de las cabeceras
        stateSave: false, // guardar el estado de la tabla
        //scrollY: '50vh', // altura de la tabla
        scrollX: true, // ancho de la tabla
        scrollCollapse: true, // colapsar la tabla si no hay suficientes registros
        fixedHeader: true, // fijar el encabezado de la tabla
        responsive: true, // tabla responsiva
        layout: {
            topStart: {
                buttons: [
                    // { extend: 'copy', className: 'btn-copy btn btn-info ' },
                    {
                        extend: 'copyHtml5',
                        text: '<i class="fa-solid fa-copy"></i>',
                        titleAttr: 'Copy'

                    },
                    {
                        extend: 'excelHtml5',
                        text: '<i class="fa-solid fa-file-excel"></i>',
                        titleAttr: 'Excel'

                    },
                    {
                        extend: 'pdfHtml5',
                        text: '<i class="fa-solid fa-file-pdf"></i>',
                        titleAttr: 'PDF'

                    },
                    {
                        extend: 'print',
                        text: '<i class="fa-solid fa-print"></i>',
                        titleAttr: 'Print'

                    },
                    { extend: 'spacer', style: 'bar' },
                    { extend: 'colvis', className: 'btn-visibility btn btn-info ' }
                ]
            }, // de la topStart
            topEnd: 'search',   // que elementos de la paginación queremos que aparezcan    
            bottomStart: 'info',
            bottomEnd: { // que elementos de la paginación queremos que aparezcan
                paging: {
                    firstLast: true,
                    numbers: true,
                    previousNext: true
                } //
            } // de la bottomEnd

        }, // de layout
        language: {
            url: 'https://cdn.datatables.net/plug-ins/2.2.2/i18n/es-ES.json',
        }, //https://datatables.net/plug-ins/i18n/Spanish.html
        lengthMenu: [[3, 10, 30, 50, 100, -1], [3, 10, 30, 50, 100, 'TODOS']], // cantidad de registros a mostrar, el primero son los valores y el segundo el texto a mostrar 
    });
    /////////////////////////////////////
    // FIN DE LA ESTRUCTURA COMUN   //
    ///////////////////////////////////


    /////////////////////////////////////
    // INICIO DE LA TABLA DE EMPLEADOS   //
    ///////////////////////////////////
    var datatable_productoConfig = {
        //serverSide: true, // procesamiento del lado del servidor
        processing: true, // mostrar el procesamiento de la tabla
        layout: {
            bottomEnd: { // que elementos de la paginación queremos que aparezcan
                paging: {
                    firstLast: true,
                    numbers: false,
                    previousNext: true
                }
            }
        }, //
        language: {
            // Se hace para cambiar la paginación por flechas
            paginate: {
                first: '<i class="bi bi-chevron-double-left"></i>', // Ícono de FontAwesome
                last: '<i class="bi bi-chevron-double-right"></i>', // Ícono de FontAwesome
                previous: '<i class="bi bi-chevron-compact-left"></i>', // Ícono de FontAwesome
                next: '<i class="bi bi-chevron-compact-right"></i>'  // Ícono de FontAwesome
            }
        }, // de la language
        columns: [
            // Son los botones para más
            { name: 'control', data: null, defaultContent: '', className: 'details-control' },
            // No tocar
            { name: 'prod_id', data: 'prod_id' },
            { name: 'prod_nom', data: 'prod_nom' },
            { name: 'fech_crea', data: 'fech_crea' },
            { name: 'fech_modi', data: 'fech_modi' },
            { name: 'fech_elim', data: 'fech_elim' },
            { name: 'est', data: 'est' }

        ], // de las columnas
        columnDefs: [
            // Cuidado que el ordrData puede interferir con el ordenamiento de la tabla    
            // Esta no tocar es el + para mostrar más
            { targets: 0, width: '5%', searchable: false, orderable: false },
            // prod_id
            { targets: 1, width: '5%', searchable: false, orderable: false },
            //prod_nom
            { targets: 2, width: '30%', searchable: true, orderable: true },
            //fech_crea
            {
                targets: 3, width: '27%', orderable: true, className: "text-center",
                render: function (data, type, row) {
                    if (type === "display" || type === "filter") {
                        return formatoFechaEuropeo(data);
                    } // de la function
                    return data; // para la ordenación y el procesamiento utiliza la original  
                } // de la function
            },
            //fech_modi
            {
                targets: 4, width: '27%', orderable: true, className: "text-center",
                render: function (data, type, row) {
                    if (type === "display" || type === "filter") {
                        return formatoFechaEuropeo(data);
                    } // de la function
                    return data; // para la ordenación y el procesamiento utiliza la original  
                } // de la function
            },
            //fech_elim
            {
                targets: 5, width: '27%', orderable: true, className: "text-center", render: function (data, type, row) {
                    if (type === "display" || type === "filter") {
                        return formatoFechaEuropeo(data);
                    } // de la function
                    return data; // para la ordenación y el procesamiento utiliza la original  
                }, // de la function },  
            }, //est
            { targets: 6, width: '6%', orderable: true, searchable: true, className: "text-center" },
            //created_at

            {   // para añadir un botón de ver detalles que llama a un modal llamado ver-detalle
                targets: 7, width: '10%', searchable: false, orderable: false, class: "text-end",
                render: function (data, type, row) {
                    return `<button class="btn btn-primary btn-sm ver-detalle" 
                             data-id="${row.prod_id}" 
                             data-name="${row.prod_nom}" 
                             data-slug="${row.fech_crea}" 
                             data-created_at="${row.fech_modi}" 
                             data-updated_at="${row.fetch_elim}">
                             data-updated_at="${row.est}">
                             <i class="fa fa-eye"></i>
                            </button>`;
                } // de la function
            },
            // de la columDef 6
            {   // para añadir un botón borrar
                targets: 8, width: '10%', searchable: false, orderable: false, class: "text-end",
                render: function (data, type, row) {
                    return `<button class="btn btn-danger btn-sm delete-producto" 
                             data-id="${row.prod_id}">
                             <i class="fa-solid fa-trash"></i>
                            </button>`;
                } // de la function
            },
            // de la columDef 8
        ], // de la columnDefs
        ajax: {
            url: '../controller/producto.php?op=listar',
            type: 'GET',
            dataSrc: 'data' // Antes era "aaData"
        }, // del ajax
    }; // de la variable datatable_companiesConfig
    /////////////////////////////////
    // FIN DE LA TABLA DE FORUM   //
    ///////////////////////////////


    /************************************/
    //     ZONA DE DEFINICIONES        //
    /**********************************/
    // Definición inicial de la tabla de empleados
    var $table = $('#productos-data');  /*<--- Es el nombre que le hemos dado a la tabla en HTML */
    var $tableConfig = datatable_productoConfig; /*<--- Es el nombre que le hemos dado a la declaración de la definicion de la tabla */
    //var $columSearch = 3; /* <-- Es la columna en la cual al hacer click el valor se colocará en la zona de search y se buscará */
    var $tableBody = $('#productos-data tbody'); /*<--- Es el nombre que le hemos dado al cuerpo de la tabla en HTML */
    /* en el tableBody solo cambiar el nombre de la tabla que encontraremos en HTML*/
    var $columnFilterInputs = $('#productos-data tfoot input'); /*<--- Es el nombre que le hemos dado a los inputs de los pies de la tabla en HTML */
    /* en el $columnFilterInputs solo cambiar el nombre de la tabla que encontraremos en HTML*/

    //ejemplo -- var table_e = $('#employees-table').DataTable(datatable_employeeConfig);
    var table_e = $table.DataTable($tableConfig);


    /************************************/
    //   FIN ZONA DE DEFINICIONES      //
    /**********************************/

    ////////////////////////////////////////////
    //   INICIO ZONA FUNCIONES DE APOYO      //
    //////////////////////////////////////////


    //Funcion para dar mostrar mas
    function format(d) {
        // Obtener el número de columnas de la tabla

        let tablaHTML = `
        <table class="table table-striped">
            <thead>
            <!-- Se puede utilizar para otro formato de tabla -->   
            <!-- <tr>
                     <th>Descripción</th>
                 </tr> -->
            </thead>
            <tbody>
                    <tr>
                        <td>Descripción: ${d.prod_nom}</td>
                        
                    </tr>
                    <tr>
                      <td>Nombre: ${d.fech_crea}</td>
                    </tr>
            </tbody>
        </table>
    `;
        return tablaHTML;
    }


    /* ************************************ */
    /* ******* FUNCIONES APOYO    ******** */
    /* *******     NO TOCAR      ******** */
    /* ********************************** */

    // Vamos a definir cómo funcionará el botón de mostrar más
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


    // funciones para NO TOCAR son de apoyo al render del datatables.
    // Función para limpiar el valor de una celda de la tabla de empleados <<<---- ES UN EJEMPLO NO SE UTILIZA
    function limpiarMoneda(valor) {
        // Eliminar el símbolo "€" y reemplazar la coma por un punto (para formato decimal correcto)
        return parseFloat(valor.replace('€', '').replace(',', '.'));
    }

    // Función para dar formato europeo a una fecha y hora
    function formatoFechaEuropeo(fechaAmericana) {
        if (!fechaAmericana) return ""; // Si la fecha está vacía, devuelve una cadena vacía

        const [fecha, hora] = fechaAmericana.split(" "); // Separamos fecha y hora
        const [year, month, day] = fecha.split("-"); // Separamos la parte de la fecha

        return `${day}-${month}-${year} ${hora || ""}`.trim(); // Formato europeo
    }
    // 🔹 Ejemplo de uso:
    //    console.log(formatoFechaEuropeo("2025-02-26 14:30:15")); // Salida: 26-02-2025 14:30:15
    //    console.log(formatoFechaEuropeo("2025-02-26")); // Salida: 26-02-2025

    ////////////////////////////////////////////
    //   FIN DE ZONA FUNCIONES DE APOYO      //
    //////////////////////////////////////////

    ////////////////////////////////////////////
    //   INICIO ZONA LANZAMIENTO MODAL       //
    //////////////////////////////////////////
    $(document).on('click', '.ver-detalle', function () {
        let prod_id = $(this).data('prod_id');
        let prod_nom = $(this).data('prod_nom');
        let fech_crea = $(this).data('fech_crea');
        let fech_modi = $(this).data('fech_modi');
        let fech_elim = $(this).data('fech_elim');
        let est = $(this).data('est');

        //console.log('starts', starts);

        // Insertar los datos en el modal
        $('#prod_id').text(prod_id);
        $('#prod_nom').text(prod_nom);
        $('#fech_crea').text(fech_crea);
        $('#fech_modi').text(fech_modi);
        $('#fech_elim').text(fech_elim);
        $('#est').text(est);


        // Mostrar el modal
        $('#modalProduct').modal('show');
    });


    $('#modalProduct').on('hidden.bs.modal', function () {
        $('#prod_id').text('');
        $('#prod_nom').text('');
        $('#fech_crea').text('');
        $('#fech_modi').text('');
        $('#fech_elim').text('');
        $('#est').text('');

    });
    ////////////////////////////////////////////
    //   FIN ZONA LANZAMIENTO MODAL       //
    //////////////////////////////////////////


    /////////////////////////////////
    //   INICIO ZONA DELETE FORUM  //
    ///////////////////////////////
    function borrarProducto(id) {
        swal.fire({
            title: 'Borrar',
            text: `¿Desea borrar el producto con ID ${id}?`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Si',
            cancelButtonText: 'No',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                $.post("../controller/producto.php?op=eliminar", { idForum: idForum }, function (data) {

                    $table.DataTable().ajax.reload();

                    swal.fire(
                        'Borrado',
                        'El producto ha sido borrado',
                        'success'
                    )
                });
            }
        })
    }


    // Lanzar el modal de confirmación de borrado
    $(document).on('click', '.delete-producto', function () {
        event.preventDefault();
        let id = $(this).data('id');
        borrarProducto(id);
        //console.log('starts', starts);
    });
    ////////////////////////////////////
    //   FIN ZONA DELETE FORUM       //
    //////////////////////////////////









    /*********************************************************** */
    /********************************************************** */
    /* A PARTIR DE AQUI NO TOCAR  SE ACTUALIZA AUTOMATICAMENTE */
    /******************************************************** */
    /******************************************************* */

    //ejemplo -- var table_e = $('#employees-table').DataTable(datatable_employeeConfig);
    //var table_e = $table.DataTable($tableConfig);

    /////////////////////////////////////
    //  INICIO ZONA CLICS COLUMNA     //
    //    NO ES NECESARIO TOCAR      // 
    //////////////////////////////////
    //Código para capturar clics solo en la tercera columna (edad) y filtrar DataTables
    // El resto no responden al clic
    //ejemplo - $('#employees-table tbody').on('click', 'td', function () {

    // En caso de no querer que se filtre por columna se puede comentar o eliminar

    /*  En este caso no deseamos buscar por ninguna columna al hacer clic
        $tableBody.on('click', 'td', function () {
            var cellIndex = table_e.cell(this).index().column; // Índice real de la columna en DataTables
     
            // ejemplo - if (cellIndex === 3) { // Asegúrarse de que es la columna 'edad' 
            if (cellIndex === $columSearch) { // Asegúrarse de que es la columna 'edad' 
                var cellValue = $(this).text().trim();
                table_e.search(cellValue).draw();
                updateFilterMessage(); // Actualizar el mensaje cuando se aplique el filtro
            }
        });
    */
    /////////////////////////////////////
    //  FIN ZONA CLICS COLUMNA     //
    ///////////////////////////////////

    ////////////////////////////////////////////
    //  INICIO ZONA FILTROS PIES y SEARCH     //
    //    NO ES NECESARIO TOCAR              // 
    ///////////////////////////////////////////

    /* IMPORTANTE ---- IMPORTANTE ---- IMPORTANTE ---- IMPORTANTE */
    /* Si algún campo no quiere que se habilite en el footer la busqueda, 
    bastará con poner en el columnDefs -- > searchable: false */

    // Filtro de cada columna en el pie de la tabla de empleados (tfoot)
    // ejemplo - $('#employees-table tfoot input').on('keyup', function () {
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
        // ejemplo - $('#employees-table tfoot input').each(function () {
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
}); // de document.ready