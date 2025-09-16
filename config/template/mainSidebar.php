<?php
session_start();

$idRolUsuario = $_SESSION['id_rol'] ?? 0;

// Función para controlar los permisos de los menús
function puedeVerMenu($idRol, $modulo) {
    // 2: GESTOR
    // 3: ADMIN
    // 4: COMERCIAL
    $permisos = [
        'usuarios'       => [2, 3],                  // Porque rol 2 y 3 pueden acceder
        'logs'           => [2, 3],                  // Lo mismo
        'mantenimientos' => [2, 3, 4],
        'llamadas'       => [2, 3, 4],
        'comerciales'    => [3],                      // Solo admin
        'dashboard'      => [2, 3, 4],                      // Solo admin
        // Otros módulos que tengas, según corresponda
    ];
    return in_array($idRol, $permisos[$modulo] ?? []);
}

?>

<label class="sidebar-label pd-x-10 mg-t-20 op-3">Navigation</label>
<ul class="br-sideleft-menu">

    <?php if (puedeVerMenu($idRolUsuario, 'dashboard')): ?>
    <li class="br-menu-item">
        <a href="../Home/index.php" class="br-menu-link">
            <i class="menu-item-icon icon ion-ios-home-outline tx-24"></i>
            <span class="menu-item-label">Dashboard</span>
        </a>
        <ul class="br-menu-sub">
            <li class="sub-item"><a href="../Dashboard/index.php" class="sub-link">Inicio</a></li>
        </ul>
    </li>
    <?php endif; ?>

    <?php if (puedeVerMenu($idRolUsuario, 'llamadas')): ?>
    <li class="br-menu-item">
        <a href="#" class="br-menu-link with-sub">
            <i class="menu-item-icon icon ion-ios-filing-outline tx-24"></i>
            <span class="menu-item-label">Llamadas</span>
        </a>
        <ul class="br-menu-sub">
            <li class="sub-item"><a href="../MntLlamadas/index.php" class="sub-link">Llamadas</a></li>
            <li class="sub-item"><a href="../MntAdjuntosLlamadas/index.php" class="sub-link">Adjuntos Llamadas</a></li>
        </ul>
    </li>
    <?php endif; ?>

    <?php if (puedeVerMenu($idRolUsuario, 'comerciales')): ?>
    <li class="br-menu-item">
        <a href="#" class="br-menu-link with-sub">
            <i class="menu-item-icon icon ion-ios-filing-outline tx-24"></i>
            <span class="menu-item-label">Comerciales</span>
        </a>
        <ul class="br-menu-sub">
            <li class="sub-item"><a href="../MntComerciales/index.php" class="sub-link">Comerciales</a></li>
            <li class="sub-item"><a href="../MntComercialesVacaciones/index.php" class="sub-link">Comerciales Vacaciones</a></li>
        </ul>
    </li>
    <?php endif; ?>

    <?php if (puedeVerMenu($idRolUsuario, 'mantenimientos')): ?>
    <li class="br-menu-item">
        <a href="#" class="br-menu-link with-sub">
            <i class="menu-item-icon icon ion-ios-filing-outline tx-24"></i>
            <span class="menu-item-label">Mantenimientos</span>
        </a>
        <ul class="br-menu-sub">
            <li class="sub-item"><a href="../MntContactos/index.php" class="sub-link">Contactos</a></li>
            <li class="sub-item"><a href="../MntMetodosContacto/index.php" class="sub-link">Métodos Contacto</a></li>
            <li class="sub-item"><a href="../MntEstadosLlamada/index.php" class="sub-link">Estados Llamada</a></li>
        </ul>
    </li>
    <?php endif; ?>

    <?php if (puedeVerMenu($idRolUsuario, 'usuarios')): ?>
    <li class="br-menu-item">
        <a href="#" class="br-menu-link with-sub">
            <i class="menu-item-icon icon ion-ios-filing-outline tx-24"></i>
            <span class="menu-item-label">Usuarios</span>
        </a>
        <ul class="br-menu-sub">
            <li class="sub-item"><a href="../Usuarios/index.php" class="sub-link">Usuarios</a></li>
            <li class="sub-item"><a href="../MntRoles/index.php" class="sub-link">Roles</a></li>
        </ul>
    </li>
    <?php endif; ?>

    <?php if (puedeVerMenu($idRolUsuario, 'logs')): ?>
    <li class="br-menu-item">
        <a href="#" class="br-menu-link with-sub">
            <i class="menu-item-icon icon ion-ios-filing-outline tx-24"></i>
            <span class="menu-item-label">Logs</span>
        </a>
        <ul class="br-menu-sub">
            <li class="sub-item"><a href="../Logs/index.php" class="sub-link">Logs</a></li>
        </ul>
    </li>
    <?php endif; ?>

<!---->
<!---->
    <!-- <?php if (puedeVerMenu($idRolUsuario, 'doble_datatable')): ?> -->
    <!-- <li class="br-menu-item"> -->
        <!-- <a href="#" class="br-menu-link with-sub"> -->
            <!-- <i class="menu-item-icon icon ion-ios-filing-outline tx-24"></i> -->
            <!-- <span class="menu-item-label">Ejemplo doble datatable</span> -->
        <!-- </a> -->
        <!-- <ul class="br-menu-sub"> -->
            <!-- <li class="sub-item"><a href="../EjemploCategoriaProducto/index.php" class="sub-link">Ejemplo Categoria/Producto</a></li> -->
        <!-- </ul> -->
    <!-- </li> -->
    <!-- <?php endif; ?> -->

    <?php if (isset($_SESSION['sesion_iniciada']) && $_SESSION['sesion_iniciada'] === true): ?>
    <li class="br-menu-item">
        <a href="#" class="br-menu-link logout">
            <i class="menu-item-icon icon ion-power tx-24"></i>
            <span class="menu-item-label">Cerrar Sesión</span>
        </a>
    </li>
    <?php endif; ?>

</ul>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
  $(document).ready(function () {
    $('a.logout').on('click', function (e) {
      e.preventDefault();
      $.ajax({
        url: '../../controller/login.php?op=cerrarSesion',
        type: 'GET',
        dataType: 'json',
        success: function (response) {
          if (response.success) {
            toastr.info(response.message, 'Sesión cerrada');
            setTimeout(() => {
              window.location.href = '../../view/Home';
            }, 2000);
          } else {
            toastr.warning('No se pudo cerrar sesión.');
          }
        },
        error: function () {
          toastr.error('Error al intentar cerrar sesión.');
        }
      });
    });
  });
</script>
