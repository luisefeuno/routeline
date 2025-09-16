<div class="modal fade" id="modalCategoria" tabindex="-1" aria-labelledby="modalCategoriaLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
            <!-- Modal Header -->
            <div class="modal-header pd-y-20 pd-x-25">
                <h6 class="tx-14 mg-b-0 tx-uppercase tx-inverse tx-bold">Categorías</h6>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <!-- Modal Body -->
            <div class="modal-body pd-25">
                <h4 class="lh-3 mg-b-20" id="mdltituloCategoria"><a href="" class="tx-inverse hover-primary">Mantenimiento de categorías</a></h4>
                <form id="formCategoria">
                    <!-- ID categoría (campo oculto) -->
                    <input type="hidden" name="id_categoria" id="id_categoria">
                    
                    <!-- SECCIÓN 1: Información Básica -->
                    <div class="card mb-4 border-primary">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0 tx-bold">Información de la Categoría</h5>
                        </div>
                        <div class="card-body">
                            <!-- Campo Nombre -->
                            <div class="form-group row mb-3">
                                <div class="col-12 col-lg-3">
                                    <label for="nombre_categoria" class="form-label">Nombre: <span class="tx-danger">*</span></label>
                                </div>
                                <div class="col-7 col-sm-9">
                                    <input type="text" class="form-control" name="nombre_categoria" id="nombre_categoria" maxlength="100" placeholder="Nombre de la categoría...">
                                    <div class="invalid-feedback small-invalid-feedback">El nombre es requerido (mínimo 3 caracteres y máximo de 100)</div>
                                </div>
                            </div>
                            
                            <!-- Campo Fecha -->
                            <div class="form-group row mb-3">
                                <div class="col-12 col-lg-3">
                                    <label for="fecha_categoria" class="form-label">Fecha: <span class="tx-danger">*</span></label>
                                </div>
                                <div class="col-7 col-sm-9">
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <div class="input-group-text">
                                                <i class="fa fa-calendar tx-16 lh-0 op-6"></i>
                                            </div>
                                        </div>
                                        <input id="fecha_categoria" name="fecha_categoria" type="text" class="form-control fc-datepicker" placeholder="dd-mm-aaaa" readonly>
                                    </div>
                                    <div class="tx-8 tx-info" id="borrarFechaCategoria">Borrar fecha</div>
                                </div>
                            </div>
                        </div>
                    </div>

                </form>
            </div><!-- modal-body -->

            <!-- Modal Footer -->
            <div class="modal-footer">
                <button type="button" name="action" id="btnGuardarCategoria" class="btn btn-primary tx-11 tx-uppercase pd-y-12 pd-x-25 tx-mont tx-medium">Guardar</button>
                <button type="button" class="btn btn-secondary tx-11 tx-uppercase pd-y-12 pd-x-25 tx-mont tx-medium" data-bs-dismiss="modal">Cerrar</button>
            </div>
        </div><!-- modal-content -->
    </div><!-- modal-dialog -->
</div><!-- modal -->