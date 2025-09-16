<!DOCTYPE html>
<html lang="en">

<head>
    <?php include_once('../../config/template/mainHead.php') ?>
</head>
<style>
  .ui-datepicker {
    z-index: 1051 !important; /* o más alto que el z-index de tu modal */
}
</style>
<!-- ---------------------- -->
<!--  END MainHead.php      -->
<!-- ---------------------- -->

<body>
<main class="container-fluid">
    <!-- Contenedor principal unificado -->
    <div class="contenedor-principal px-4">
      
      <!-- Encabezado -->
      <header class="heading-section text-center py-4 mb-4">
        <h2 class="section-title">Gestión de Categoria/Producto</h2>
        <p class="section-subtitle">
          Aquí puedes gestionar (crear, modificar, eliminar) las categorias/productos
        </p>
      </header>
      
      <!-- Contenedor unificado para filtros y tabla -->
      <div class="br-pagebody">
        <div class="br-section-wrapper">
          
          <!-- Sección de filtros agrupados -->
          <div class="filter-container mb-4">
            <!-- Alerta de filtro activo -->
            <div class="alert alert-warning alert-dismissible fade show mb-3" role="alert" id="filter-alert" style="display: none;">
              <div class="d-flex justify-content-between align-items-center">
                <div>
                  <i class="fas fa-filter me-2"></i>
                  <span>Filtros aplicados: </span>
                  <span id="active-filters-text"></span>
                </div>
                <button type="button" class="btn btn-sm btn-outline-warning" id="clear-filter">
                  Limpiar filtros
                </button>
              </div>
            </div>

            <!-- Acordeón de Filtros de Eventos -->
            <div id="accordionCategorias" class="accordion mb-4">
              <div class="card">
                <div class="card-header p-0">
                  <h6 class="mg-b-0">
                    <a id="accordion-toggle-categorias" 
                       class="d-block p-3 bg-primary text-white collapsed" 
                       data-toggle="collapse" 
                       href="#collapseCategorias"
                       style="text-decoration: none;">
                      <i class="fas fa-filter me-2"></i>Filtros de Categorias
                    </a>
                  </h6>
                </div>
                <div id="collapseCategorias" class="collapse" data-parent="#accordionCategorias">
                  <div class="card-body pd-20 pt-3">
                    <div class="row g-3">
                      <!-- Filtro Estado -->
                      <div class="col-12 col-md-4">
                        <div class="card shadow-sm h-100">
                          <div class="card-header bg-white border-bottom py-2">
                            <h6 class="mb-0 text-primary">
                              <i class="fas fa-toggle-on me-2"></i>Estado Categorias
                            </h6>
                          </div>
                          <div class="card-body p-2">
                            <div class="status-selector">
                              <div class="status-option estado-todos">
                                <input type="radio" name="filterDates" id="filterAll" value="all" class="status-radio">
                                <label for="filterAll" class="status-label">
                                  <span class="status-icon"><i class="fas fa-layer-group"></i></span>
                                  <span class="status-text fs-5">Todos</span>
                                </label>
                              </div>
                              <div class="status-option estado-pasada">
                                <input type="radio" name="filterDates" id="filterPast" value="past" class="status-radio">
                                <label for="filterPast" class="status-label">
                                  <span class="status-icon"><i class="fas fa-history"></i></span>
                                  <span class="status-text fs-5">Pasadas</span>
                                </label>
                              </div>
                              <div class="status-option estado-futura">
                                <input type="radio" name="filterDates" id="filterFuture" value="future" class="status-radio" checked>
                                <label for="filterFuture" class="status-label">
                                  <span class="status-icon"><i class="fas fa-calendar-check"></i></span>
                                  <span class="status-text fs-5">Futuras</span>
                                </label>
                              </div>
                              <div class="status-option estado-hoy">
                                <input type="radio" name="filterDates" id="filterCurrent" value="current" class="status-radio">
                                <label for="filterCurrent" class="status-label">
                                  <span class="status-icon"><i class="fas fa-calendar-day"></i></span>
                                  <span class="status-text fs-5">Hoy</span>
                                </label>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>

                      <!-- Filtro por fecha evento -->
                      <div class="col-12 col-md-4">
                        <div class="card shadow-sm h-100">
                          <div class="card-header bg-white border-bottom py-2">
                            <h6 class="mb-0 text-primary">
                              <i class="fas fa-calendar-alt me-2"></i>Fecha
                            </h6>
                          </div>
                          <div class="card-body p-2 d-flex flex-column justify-content-center">
                            <div class="input-group">
                              <div class="input-group-prepend">
                                <div class="input-group-text py-0 px-2">
                                  <i class="fa fa-calendar"></i>
                                </div>
                              </div>
                              <input id="dateCreateFilter" type="text" class="form-control fc-datepicker py-1" 
                                    placeholder="dd-mm-aaaa" readonly style="min-width: 120px;">
                            </div>
                            <!-- Botón Borrar Fecha -->
                            <div class="d-flex justify-content-center mt-2">
                              <button type="button" class="btn btn-sm btn-outline-danger py-1 px-2" id="borrarFechaFiltro">
                                <i class="fas fa-trash-alt me-1"></i> Borrar Fecha
                              </button>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Acordeón de Acciones -->
            <div id="accordionAcciones" class="accordion">
              <div class="card">
                <div class="card-header p-0">
                  <h6 class="mg-b-0">
                    <a id="accordion-toggle-acciones" 
                      class="d-block p-3 bg-primary text-white collapsed" 
                      data-toggle="collapse" 
                      href="#collapseAcciones"
                      style="text-decoration: none;">
                      <i class="fas fa-cogs me-2"></i>Acciones
                    </a>
                  </h6>
                </div>
                <div id="collapseAcciones" class="collapse" data-parent="#accordionAcciones">
                  <div class="card-body pd-20 pt-3">
                    <div class="row g-2">
                      <!-- Botón Nuevo Evento -->
                      <div class="col-12">
                        <button class="btn btn-oblong btn-outline-primary w-100 fs-5" id="btnnuevo" 
                                style="border-radius: 4px; border-width: 2px;">
                          <i class="fas fa-plus-circle me-2"></i> Nueva categoría
                        </button>
                      </div>
                      
                      <!-- Botón Nueva Reserva -->
                      <div class="col-12">
                        <button class="btn btn-oblong btn-outline-success w-100 fs-5" id="btnnuevoProducto" 
                                style="border-radius: 4px; border-width: 2px;">
                          <i class="bi bi-calendar-plus me-2"></i> Nuevo producto
                        </button>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          
          <!-- Tablas de Eventos y Reservas -->
          <div class="row g-3 align-items-start">
            <!-- Tabla de Eventos (izquierda) -->
            <div class="col-lg-8">
              <div class="table-wrapper table-responsive h-100">
                <table id="categorias_data" class="table display nowrap mb-0">
                  <thead>
                    <tr>
                      <th></th>
                      <th class="wp-5p">Id</th>
                      <th class="wp-50p">Nombre</th>
                      <th class="wp-5p">Fecha</th>
                      <th>Ver productos</th>
                      <th>Editar</th>
                    </tr>
                  </thead>
                  <tbody>
                    <!-- Datos cargados via AJAX -->
                  </tbody>
                  <tfoot>
                    <tr>
                      <th></th>
                      <th><input type="text" placeholder="Id..." class="form-control form-control-sm"></th>
                      <th><input type="text" placeholder="Nombre..." class="form-control form-control-sm"></th>
                      <th><input type="text" placeholder="Fecha..." class="form-control form-control-sm"></th>
                      <th></th>
                      <th></th>
                    </tr>
                  </tfoot>
                </table>
              </div>
            </div>
            
            <!-- Tabla de Reservas (derecha) -->
            <div class="col-lg-4">
              <div class="table-wrapper table-responsive h-100">
                <table id="productos_data" class="table display nowrap mb-0">
                  <thead>
                    <tr>
                      <th>Id</th>
                      <th>Nombre</th>
                      <th>Categoria Id</th>
                    </tr>
                  </thead>
                  <tbody>
                    <!-- Datos cargados via AJAX -->
                  </tbody>
                  <tfoot>
                    <tr>
                      <th><input type="text" placeholder="Id..." class="form-control form-control-sm"></th>
                      <th><input type="text" placeholder="Nombre..." class="form-control form-control-sm"></th>
                      <th><input type="text" placeholder="Categoria id" class="form-control form-control-sm"></th>
                    </tr>
                  </tfoot>
                </table>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
</main>


    <?php include_once('mantenimientoCategoria.php') ?>
    <?php include_once('mantenimientoProducto.php') ?>


    <!-- *********************************** -->
    <!--                FIN                  -->
    <!-- MODAL QUE SE DISPARA DESDE EL BOTON -->
    <!--               NUEVO                 -->
    <!-- *********************************** -->

    <!-- ----------------------- -->
    <!--       mainJs.php        -->
    <!-- ----------------------- -->
    <?php include_once('../../config/template/mainJs.php') ?>

    <script src="../../public/js/tooltip-colored.js"></script>
    <script src="../../public/js/popover-colored.js"></script>
    <!-- ------------------------- -->
    <!--     END mainJs.php        -->
    <!-- ------------------------- -->
    <script type="text/javascript" src="mntcategoriaproducto.js"></script>

</body>
</html>