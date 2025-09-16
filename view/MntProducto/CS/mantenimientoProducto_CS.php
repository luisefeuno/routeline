<!-- <div class="modal" id="modalMantenimiento" tabindex="-1" aria-labelledby="modalMostrarProductoLabel" aria-hidden="true"> -->
<div class="modal" id="modalMantenimiento" tabindex="-1" aria-labelledby="modalMostrarProductoLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header pd-y-20 pd-x-25">
                <h6 class="tx-14 mg-b-0 tx-uppercase tx-inverse tx-bold">Producto</h6>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body pd-25">
                <h4 class="lh-3 mg-b-20" id="mdltitulo"><a href="" class="tx-inverse hover-primary">Mantenimiento de productos</a></h4>
                <p class="mg-b-5">
                <form id="formProducto">
                    <input type="hidden" name="prod_id" id="prod_id">
                    <div class="wd-300">
                        <div class="d-flex mg-b-30">
                            <div class="form-group mg-b-0">
                                <label for="prod_nom" class="form-label">Nombre: <span class="tx-danger">*</span></label>
                                <input type="text" class="form-control wd-450" name="prod_nom" id="prod_nom" maxlength="90" placeholder="Nombre Elemento" autofocus>
                                <!-- Se le quita el required para probar la validacion del JS -->
                                <div class="invalid-feedback small-invalid-feedback">Solo letras y espacios (mínimo 3
                                    caracteres y máximo de 40)</div>
                            </div><!-- form-group -->
                        </div><!-- d-flex -->
                    </div>
                </form>
            </div><!-- modal-body -->
            <div class="modal-footer">
                <button type="button" name="action" id="btnsalvar" class="btn btn-primary tx-11 tx-uppercase pd-y-12 pd-x-25 tx-mont tx-medium">Salvar</button>
                <button type="button" class="btn btn-secondary tx-11 tx-uppercase pd-y-12 pd-x-25 tx-mont tx-medium" data-bs-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div><!-- modal-dialog -->
</div><!-- modal -->