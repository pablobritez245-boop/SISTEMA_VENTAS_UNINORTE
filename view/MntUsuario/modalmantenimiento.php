
<div id="modalmantenimiento" class="modal fade" tabindex="-1" data-backdrop="static">
    <div class="modal-dialog" role="document">
        <div class="modal-content bd-0">

            <div class="modal-header pd-y-20 pd-x-25">
                <h6 id="mdltitulo" class="tx-14 mg-b-0 tx-uppercase tx-inverse tx-bold">
                    Nuevo Registro
                </h6>
            </div>

            <form action="" method="POST" id="usuario_form">

                <div class="modal-body pd-25">

                    <!-- Identificador oculto -->
                    <input type="hidden" name="usu_id" id="usu_id">

                    <!-- Nombre completo -->
                    <div class="form-group">
                        <label for="usu_nom" class="form-control-label">
                            Nombre y Apellido:
                        </label>

                        <input
                            type="text"
                            class="form-control"
                            id="usu_nom"
                            name="usu_nom"
                            placeholder="Ingrese nombre y apellido"
                            maxlength="150"
                            required>
                    </div>

                    <!-- Cédula de identidad -->
                    <div class="form-group">
                        <label for="usu_ci" class="form-control-label">
                            Cédula de Identidad:
                        </label>

                        <input
                            type="text"
                            class="form-control"
                            id="usu_ci"
                            name="usu_ci"
                            placeholder="Ingrese número de CI"
                            maxlength="20"
                            inputmode="numeric"
                            required>
                    </div>

                    <!-- Nombre de sesión -->
                    <div class="form-group">
                        <label for="usu_sesion" class="form-control-label">
                            Nombre de Usuario:
                        </label>

                        <input
                            type="text"
                            class="form-control"
                            id="usu_sesion"
                            name="usu_sesion"
                            placeholder="Ingrese nombre de usuario"
                            maxlength="150"
                            required>
                    </div>

                    <!-- Contraseña -->
                    <!-- Contraseña actual: solamente al editar -->
                    <div class="form-group d-none" id="grupo_clave_actual">

                        <label for="usu_clave_actual" class="form-control-label">
                            Contraseña actual:
                        </label>

                        <input
                            type="password"
                            class="form-control"
                            id="usu_clave_actual"
                            name="usu_clave_actual"
                            placeholder="Confirme su contraseña actual"
                            autocomplete="current-password">

                    </div>


                    <!-- Nueva contraseña -->
                    <div class="form-group">

                        <label for="usu_clave" class="form-control-label">
                            Nueva contraseña:
                        </label>

                        <input
                            type="password"
                            class="form-control"
                            id="usu_clave"
                            name="usu_clave"
                            placeholder="Ingrese una contraseña"
                            maxlength="255"
                            autocomplete="new-password">

                        <small class="text-muted">
                            Al editar, deje vacío este campo para conservar la contraseña actual.
                        </small>

                    </div>

                    

                </div>

                <div class="modal-footer">

                    <button
                        type="submit"
                        class="btn btn-primary tx-11 tx-uppercase pd-y-12 pd-x-25 tx-mont tx-medium">
                        Guardar
                    </button>

                    <button
                        type="button"
                        class="btn btn-secondary tx-11 tx-uppercase pd-y-12 pd-x-25 tx-mont tx-medium"
                        data-dismiss="modal">
                        Cerrar
                    </button>

                </div>

            </form>

        </div>
    </div>
</div>
