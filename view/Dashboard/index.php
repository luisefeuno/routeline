    <!-- ---------------------- -->
    <!--   Comprobar permisos     -->
    <!-- ---------------------- -->
<?php $moduloActual = 'dashboard'; ?>
<?php require_once('../../config/template/verificarPermiso.php'); ?>

<!DOCTYPE html>
<html lang="es">

<!-- ---------------------- -->
<!--      MainHead.php      -->
<!-- ---------------------- -->

<head>
    <?php include_once('../../config/template/mainHead.php') ?>
</head>

<!-- ---------------------- -->
<!--  END MainHead.php      -->
<!-- ---------------------- -->

<body>

    <!-- ########## START: LEFT PANEL ########## -->

    <!-- ---------------------- -->
    <!--      MainLogo.php      -->
    <!-- ---------------------- -->

    <?php require_once('../../config/template/mainLogo.php') ?>

    <!-- ---------------------- -->
    <!--   END MainLogo.php     -->
    <!-- ---------------------- -->

    <div class="br-sideleft sideleft-scrollbar">
        <!-- ---------------------- -->
        <!--   MainSideBar.php      -->
        <!-- ---------------------- -->
        <?php require_once('../../config/template/mainSidebar.php') ?>

        <?php require_once('../../config/template/mainSidebarDown.php') ?>
        <!-- ---------------------- -->
        <!-- END MainSideBar.php    -->
        <!-- ---------------------- -->
        <br>
    </div><!-- br-sideleft -->
    <!-- ########## END: LEFT PANEL ########## -->


    <!-- ########## START: HEAD PANEL ########## -->
    <div class="br-header">
        <?php include_once('../../config/template/mainHeader.php') ?>
    </div><!-- br-header -->
    <!-- ########## END: HEAD PANEL ########## -->


    <!-- ########## START: RIGHT PANEL ########## -->
    <div class="br-sideright">
        <!-- ---------------------- -->
        <!--   mainRightPanel.php      -->
        <!-- ---------------------- -->
        <?php include_once('../../config/template/mainRightPanel.php') ?>
        <!-- ------------------------- -->
        <!-- END MainRightPanel.php    -->
        <!-- ------------------------- -->

    </div><!-- br-sideright -->
    <!-- ########## END: RIGHT PANEL ########## -->

    <!-- ########## START: MAIN PANEL ########## -->
    <div class="br-mainpanel">
        <div class="br-pageheader">
            <nav class="breadcrumb pd-0 mg-0 tx-12">
                <a class="breadcrumb-item" href="">Dashboard</a>
            </nav>
        </div><!-- br-pageheader -->
        <div class="br-pagetitle">
            <i class="icon icon ion-ios-bookmarks-outline"></i>
            <div>
                <h4>Dashboard</h4>
                <p class="mg-b-0">Tabla básica para comprobar el rendimiento de los comerciales</p>
            </div>
        </div><!-- d-flex -->

        <!-- ----------------------- -->
        <!--          BODY           -->
        <!-- ----------------------- -->


        <div class="br-pagebody">
            <div class="br-section-wrapper">
                <!-- ESte div se hace para poder centrarlo  -->

                <!-- ------------------------- -->
                <!--   Linea superior.php      -->
                <!--     las cuatro cajas      -->
                <!-- ------------------------- -->

                <!-- ------------------------- -->
                    <!--       Filtros Fecha       -->
                    <!-- ------------------------- -->
                 <!-- Acordeón de Filtro por Fecha -->
                <div id="accordionFecha" class="accordion mb-3">
                    <div class="card">
                        <div class="card-header p-0">
                            <h6 class="mg-b-0">
                                <a id="accordion-fecha-toggle" 
                                class="d-block p-3 bg-primary text-white collapsed" 
                                data-toggle="collapse" 
                                href="#collapseFecha"
                                style="text-decoration: none;">
                                    <i class="fas fa-calendar-day me-2"></i>Filtro por Fecha
                                </a>
                            </h6>
                        </div>

                        <div id="collapseFecha" class="collapse" data-parent="#accordionFecha">
                            <div class="card-body pd-20 pt-3">
                                <div class="row g-2">
                                 <!-- Input de fecha -->
                                <div class="col-12 col-sm-6 mx-auto">
                                    <label class="form-label small text-muted d-block text-center">Fecha</label>
                                    <div class="d-flex justify-content-center">
                                        <div class="input-group">
                                            <span class="input-group-text bg-light">
                                                <i class="far fa-calendar-alt"></i>
                                            </span>
                                            <input id="filtroFecha" type="text" class="form-control datepicker" placeholder="dd-mm-aaaa" readonly>
                                        </div>
                                    </div>
                                    <div class="text-center mt-2">  <!-- Contenedor centrado para el botón -->
                                        <button id="borrarFechaFiltro" class="btn btn-outline-danger btn-sm" type="button">
                                            <i class="fas fa-trash-alt me-1"></i> Borrar fecha
                                        </button>
                                    </div>
                                </div>

                                    <!-- Segunda fila: botones -->
                                    <div class="col-12 mt-2">
                                        <div class="d-flex gap-2">
                                            <button id="btnFiltrarFecha" class="btn btn-primary flex-grow-1">
                                                <i class="fas fa-filter me-1"></i> Aplicar
                                            </button>
                                            <button id="btnQuitarFiltro" class="btn btn-outline-danger" style="width: 42px;" title="Quitar filtro">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

<div class="row row-sm mg-b-5">
    <!-- Llamadas Recibidas Sin Atención -->
    <div class="col-sm-6 col-xl-3">
        <div class="card-stat bg-info rounded-lg overflow-hidden shadow-hover" data-value="RecibidasSinAtencion" data-id="estado1">
            <div class="pd-x-25 pd-t-25 d-flex align-items-center">
                <div class="icon-circle bg-white-20">
                    <i class="fas fa-phone-slash fa-2x tx-white"></i>
                </div>
                <div class="mg-l-20">
                    <p class="tx-11 tx-spacing-1 tx-mont tx-semibold tx-uppercase tx-white-7 mg-b-5">Llamadas Sin Atención</p>
                    <p class="tx-28 tx-white tx-lato tx-bold mg-b-0 lh-1" data-id="total1">1,975,224</p>
                </div>
            </div>
            <div class="progress-line bg-white-30">
                <div class="progress-fill bg-white" style="width: 75%"></div>
            </div>
        </div>
    </div>
    
    <!-- Llamadas Con Contacto -->
    <div class="col-sm-6 col-xl-3 mg-t-20 mg-sm-t-0">
        <div class="card-stat bg-purple rounded-lg overflow-hidden shadow-hover" data-value="ConContacto" data-id="estado2">
            <div class="pd-x-25 pd-t-25 d-flex align-items-center">
                <div class="icon-circle bg-white-20">
                    <i class="fas fa-phone-volume fa-2x tx-white"></i>
                </div>
                <div class="mg-l-20">
                    <p class="tx-11 tx-spacing-1 tx-mont tx-semibold tx-uppercase tx-white-7 mg-b-5">Llamadas Con Contacto</p>
                    <p class="tx-28 tx-white tx-lato tx-bold mg-b-0 lh-1" data-id="total2">329,291</p>
                </div>
            </div>
            <div class="progress-line bg-white-30">
                <div class="progress-fill bg-white" style="width: 60%"></div>
            </div>
        </div>
    </div>
    
    <!-- Citas Cerradas -->
    <div class="col-sm-6 col-xl-3 mg-t-20 mg-xl-t-0">
        <div class="card-stat bg-teal rounded-lg overflow-hidden shadow-hover" data-value="CitasCerradas" data-id="estado3">
            <div class="pd-x-25 pd-t-25 d-flex align-items-center">
                <div class="icon-circle bg-white-20">
                    <i class="fas fa-calendar-check fa-2x tx-white"></i>
                </div>
                <div class="mg-l-20">
                    <p class="tx-11 tx-spacing-1 tx-mont tx-semibold tx-uppercase tx-white-7 mg-b-5">Citas Cerradas</p>
                    <p class="tx-28 tx-white tx-lato tx-bold mg-b-0 lh-1" data-id="total3">54.45%</p>
                </div>
            </div>
            <div class="progress-line bg-white-30">
                <div class="progress-fill bg-white" style="width: 54.45%"></div>
            </div>
        </div>
    </div>
    
    <!-- Llamadas Perdidas -->
    <div class="col-sm-6 col-xl-3 mg-t-20 mg-xl-t-0">
        <div class="card-stat bg-primary rounded-lg overflow-hidden shadow-hover" data-value="Perdidas" data-id="estado4">
            <div class="pd-x-25 pd-t-25 d-flex align-items-center">
                <div class="icon-circle bg-white-20">
                    <i class="fas fa-times-circle fa-2x tx-white"></i>
                </div>
                <div class="mg-l-20">
                    <p class="tx-11 tx-spacing-1 tx-mont tx-semibold tx-uppercase tx-white-7 mg-b-5">Llamadas Perdidas</p>
                    <p class="tx-28 tx-white tx-lato tx-bold mg-b-0 lh-1" data-id="total4">32.16%</p>
                </div>
            </div>
            <div class="progress-line bg-white-30">
                <div class="progress-fill bg-white" style="width: 32.16%"></div>
            </div>
        </div>
    </div>
</div>

<style>
    .card-stat {
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }
    
    .shadow-hover {
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }
    
    .card-stat:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 15px rgba(0, 0, 0, 0.1);
    }
    
    .icon-circle {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s ease;
    }
    
    .card-stat:hover .icon-circle {
        transform: scale(1.1);
    }
    
    .bg-white-20 {
        background-color: rgba(255, 255, 255, 0.2);
    }
    
    .bg-white-30 {
        background-color: rgba(255, 255, 255, 0.3);
    }
    
    .progress-line {
        height: 4px;
        width: 100%;
        position: relative;
        margin-top: 20px;
    }
    
    .progress-fill {
        height: 100%;
        position: absolute;
        top: 0;
        left: 0;
        transition: width 1s ease-in-out;
    }
    
    .tx-11 { font-size: 11px; }
    .tx-28 { font-size: 28px; }
    .tx-white-7 { color: rgba(255, 255, 255, 0.7); }
    .pd-x-25 { padding-left: 25px; padding-right: 25px; }
    .pd-t-25 { padding-top: 25px; }
</style>


                <!-- ------------------------- -->
                <!--           FIN             -->
                <!--    Linea superior.php     -->
                <!--     las cuatro cajas      -->
                <!-- ------------------------- -->



                <!-- ------------------------- -->
                <!--       Segunda Linea       -->
                <!--         dos cajas         -->
                <!-- ------------------------- -->

                <div class="row row-sm mg-t-20">
                    <!-- Columna del gráfico principal -->
                    <div class="col-lg-8 bd bd-2 bd-info">
                        <div class="card bd-0 shadow-base h-100">
                        <div class="pd-25">
                            <div class="overflow-auto w-100 text-center">
                            <!-- Este div centrará el gráfico pero no lo dejará desbordarse -->
                            <div id="chart_div" class="d-inline-block mw-100">
                                <!-- Aquí se renderiza el gráfico -->
                            </div>
                            </div>
                        </div>
                        </div>
                    </div>



                    <!-- ------------------------- -->
                    <!--       Segunda CAJA        -->
                    <!--       SEGUNDA LINEA       -->
                    <!-- ------------------------- -->

                    <div class="col-lg-4 mg-t-20 mg-lg-t-0 bd bd-2 bd-info">
                        <div class="card shadow-base bd-0 overflow-hidden h-100"> <!-- Añadido h-100 -->
                            <div class="pd-x-25 pd-t-25">
                            </div><!-- pd-x-25 -->
                            
                            <!-- Contenedor del gráfico modificado -->
                            <div id="ch6" class="flex-grow-1 w-100"></div> <!-- Nuevas clases -->
                            
                        </div><!-- card -->
                    </div><!-- col-4 -->


                <!-- ------------------------- -->
                <!--           FIN             -->
                <!--       Segunda Linea       -->
                <!--         dos cajas         -->
                <!-- ------------------------- -->


                <!-- ------------------------- -->
                <!--       TERCERA LINEA       -->
                <!--         TRES CAJAS        -->
                <!-- ------------------------- -->

                <div class="row row-sm mg-t-20 ">

                    <!-- ------------------------- -->
                    <!--       primera CAJA        -->
                    <!--       tercera LINEA       -->
                    <!-- ------------------------- -->

                    <!-- <div class="col-lg-4 mg-t-20 mg-lg-t-0 bd bd-2 bd-info"> -->
                        <!-- <div class="card shadow-base bd-0 overflow-hidden "> -->
                            <!-- <div class="pd-x-25 pd-t-25">
                                <h6 class="tx-13 tx-uppercase tx-inverse tx-semibold tx-spacing-1 mg-b-20">Storage Overview</h6>
                                <p class="tx-10 tx-spacing-1 tx-mont tx-semibold tx-uppercase mg-b-0">As of Today</p>
                                <h1 class="tx-56 tx-light tx-inverse mg-b-0">755<span class="tx-teal tx-24">gb</span></h1>
                                <p><span class="tx-primary">80%</span> of free space remaining</p>
                            </div>pd-x-25 -->
                            <!-- <div id="ch6" class="ht-115 mg-r--1"></div> -->
                            <!-- <div class="bg-teal pd-x-25 pd-b-25 d-flex justify-content-between">
                                <div class="tx-center">
                                    <h3 class="tx-lato tx-white mg-b-5">989<span class="tx-light op-8 tx-20">gb</span></h3>
                                    <p class="tx-10 tx-spacing-1 tx-mont tx-medium tx-uppercase mg-b-0 tx-white-8">Total Space</p>
                                </div>
                                <div class="tx-center">
                                    <h3 class="tx-lato tx-white mg-b-5">234<span class="tx-light op-8 tx-20">gb</span></h3>
                                    <p class="tx-10 tx-spacing-1 tx-mont tx-medium tx-uppercase mg-b-0 tx-white-8">Used Space</p>
                                </div>
                                <div class="tx-center">
                                    <h3 class="tx-lato tx-white mg-b-5">80<span class="tx-light op-8 tx-20">%</span></h3>
                                    <p class="tx-10 tx-spacing-1 tx-mont tx-medium tx-uppercase mg-b-0 tx-white-8">Free Space</p>
                                </div>
                            </div> -->
                        <!-- </div> -->
                    <!-- </div> --> <!-- col-5 -->


                    <!-- ------------------------- -->
                    <!--       Segunda CAJA        -->
                    <!--       TERCERA LINEA       -->
                    <!-- ------------------------- -->

                    <!-- <div class="col-lg-4 mg-t-20 mg-lg-t-0 bd bd-2 bd-info"> -->
                       <!-- <div class="card shadow-base bd-0 overflow-hidden "> -->
                           <!-- <div class="pd-x-25 pd-t-25"> -->
                               <!-- <h6 class="tx-13 tx-uppercase tx-inverse tx-semibold tx-spacing-1 mg-b-20">Storage Overview</h6> -->
                               <!-- <p class="tx-10 tx-spacing-1 tx-mont tx-semibold tx-uppercase mg-b-0">As of Today</p> -->
                               <!-- <h1 class="tx-56 tx-light tx-inverse mg-b-0">755<span class="tx-teal tx-24">gb</span></h1> -->
                               <!-- <p><span class="tx-primary">80%</span> of free space remaining</p> -->
                            <!-- </div> --> <!-- pd-x-25 -->
                            <!-- <div id="ch6" class="ht-115 mg-r--1"></div> -->
                            <!-- <div class="bg-teal pd-x-25 pd-b-25 d-flex justify-content-between">
                            <div class="tx-center">
                                <h3 class="tx-lato tx-white mg-b-5">989<span class="tx-light op-8 tx-20">gb</span></h3>
                                <p class="tx-10 tx-spacing-1 tx-mont tx-medium tx-uppercase mg-b-0 tx-white-8">Total Space</p>
                            </div>
                            <div class="tx-center">
                                <h3 class="tx-lato tx-white mg-b-5">234<span class="tx-light op-8 tx-20">gb</span></h3>
                                <p class="tx-10 tx-spacing-1 tx-mont tx-medium tx-uppercase mg-b-0 tx-white-8">Used Space</p>
                            </div>
                            <div class="tx-center">
                                <h3 class="tx-lato tx-white mg-b-5">80<span class="tx-light op-8 tx-20">%</span></h3>
                                <p class="tx-10 tx-spacing-1 tx-mont tx-medium tx-uppercase mg-b-0 tx-white-8">Free Space</p>
                            </div>
                        </div> -->
                        <!-- </div> --> <!-- card -->
                    <!-- </div> --> <!-- col-5 -->



                    <!-- ------------------------- -->
                    <!--       Tercera CAJA        -->
                    <!--       TERCERA LINEA       -->
                    <!-- ------------------------- -->

                    <!-- <div class="col-lg-4 mg-t-20 mg-lg-t-0 bd bd-2 bd-info"> -->
                        <!-- <div class="card shadow-base bd-0 overflow-hidden "> -->
                            <!-- <div class="pd-x-25 pd-t-25"> -->
                                <!-- <h6 class="tx-13 tx-uppercase tx-inverse tx-semibold tx-spacing-1 mg-b-20">Storage Overview</h6> -->
                                <!-- <p class="tx-10 tx-spacing-1 tx-mont tx-semibold tx-uppercase mg-b-0">As of Today</p> -->
                                <!-- <h1 class="tx-56 tx-light tx-inverse mg-b-0">755<span class="tx-teal tx-24">gb</span></h1> -->
                                <!-- <p><span class="tx-primary">80%</span> of free space remaining</p> -->
                            <!-- </div> --><!-- pd-x-25 -->
                            <!-- <div id="ch6" class="ht-115 mg-r--1"></div> -->
                            <!-- <div class="bg-teal pd-x-25 pd-b-25 d-flex justify-content-between">
                            <div class="tx-center">
                                <h3 class="tx-lato tx-white mg-b-5">989<span class="tx-light op-8 tx-20">gb</span></h3>
                                <p class="tx-10 tx-spacing-1 tx-mont tx-medium tx-uppercase mg-b-0 tx-white-8">Total Space</p>
                            </div>
                            <div class="tx-center">
                                <h3 class="tx-lato tx-white mg-b-5">234<span class="tx-light op-8 tx-20">gb</span></h3>
                                <p class="tx-10 tx-spacing-1 tx-mont tx-medium tx-uppercase mg-b-0 tx-white-8">Used Space</p>
                            </div>
                            <div class="tx-center">
                                <h3 class="tx-lato tx-white mg-b-5">80<span class="tx-light op-8 tx-20">%</span></h3>
                                <p class="tx-10 tx-spacing-1 tx-mont tx-medium tx-uppercase mg-b-0 tx-white-8">Free Space</p>
                            </div>
                        </div> -->
                        <!-- </div> --> <!-- card -->
                    <!-- </div> --> <!-- col-5 -->
                <!-- </div> --> <!-- row -->

                <!-- ------------------------- -->
                <!--            FIN            -->
                <!--       TERCERA LINEA       -->
                <!--         TRES CAJAS        -->
                <!-- ------------------------- -->

            </div> <!-- row -->

        </div><!-- br-section-wrapper -->
    </div><!-- br-pagebody -->


    <!-- ------------------------ -->
    <!--           FIN            -->
    <!--           BODY           -->
    <!-- ------------------------ -->


    <!-- ----------------------- -->
    <!--     mainFooter.php      -->
    <!-- ----------------------- -->
    <footer class="br-footer">
        <?php include_once('../../config/template/mainFooter.php') ?>
    </footer>
    <!-- ------------------------- -->
    <!--   END mainFooter.php      -->
    <!-- ------------------------- -->

    </div><!-- br-mainpanel -->
    <!-- ########## END: MAIN PANEL ########## -->


    <!-- ----------------------- -->
    <!--       mainJs.php        -->
    <!-- ----------------------- -->
    <?php include_once('../../config/template/mainJs.php') ?>
    <!------------------------------->
    <!--     END mainJs.php        -->
    <!-- ------------------------- -->

    <!-- Google Charts loader -->
    <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>

    <script type="text/javascript" src="chart.js"></script>

</body>

</html>