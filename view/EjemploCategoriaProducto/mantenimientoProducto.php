<div class="modal fade" id="modalProducto" tabindex="-1" aria-labelledby="modalProductoLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
            <!-- Modal Header -->
            <div class="modal-header pd-y-20 pd-x-25">
                <h6 class="tx-14 mg-b-0 tx-uppercase tx-inverse tx-bold">Productos</h6>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <!-- Modal Body -->
            <div class="modal-body pd-25">
                <h4 class="lh-3 mg-b-20" id="mdltituloProducto"><a href="" class="tx-inverse hover-primary">Mantenimiento de productos</a></h4>
                <form id="formProducto">
                    <!-- ID producto (campo oculto) -->
                    <input type="hidden" name="id_producto" id="id_producto">
                    
                    <!-- SECCIÓN 1: Información Básica -->
                    <div class="card mb-4 border-primary">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0 tx-bold">Información del Producto</h5>
                        </div>
                        <div class="card-body">
                            <!-- Campo Nombre -->
                            <div class="form-group row mb-3">
                                <div class="col-12 col-lg-3">
                                    <label for="nombre_producto" class="form-label">Nombre: <span class="tx-danger">*</span></label>
                                </div>
                                <div class="col-7 col-sm-9">
                                    <input type="text" class="form-control" name="nombre_producto" id="nombre_producto" maxlength="100" placeholder="Nombre del producto...">
                                    <div class="invalid-feedback small-invalid-feedback">El nombre es requerido (mínimo 3 caracteres y máximo de 100)</div>
                                </div>
                            </div>
                            
                            <!-- Campo Categoría -->
                            <div class="form-group row mb-3">
                                <div class="col-12 col-lg-3">
                                    <label for="categoria_id" class="form-label">Categoría: <span class="tx-danger">*</span></label>
                                </div>
                                <div class="col-7 col-sm-9">
                                    <select id="categoria_id" name="categoria_id" class="form-control">
                                        <!-- Se llenará dinámicamente con AJAX -->
                                        <option value="">Seleccione una categoría</option>
                                    </select>
                                    <div class="invalid-feedback small-invalid-feedback">
                                        Por favor seleccione una categoría.
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </form>
            </div><!-- modal-body -->

            <!-- Modal Footer -->
            <div class="modal-footer">
                <button type="button" name="action" id="btnGuardarProducto" class="btn btn-primary tx-11 tx-uppercase pd-y-12 pd-x-25 tx-mont tx-medium">Guardar</button>
                <button type="button" class="btn btn-secondary tx-11 tx-uppercase pd-y-12 pd-x-25 tx-mont tx-medium" data-bs-dismiss="modal">Cerrar</button>
            </div>
        </div><!-- modal-content -->
    </div><!-- modal-dialog -->
</div><!-- modal -->