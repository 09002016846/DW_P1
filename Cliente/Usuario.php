   <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Crear Reserva</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="#">Reservas</a></li>
                        <li class="breadcrumb-item active">Nueva Reserva</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <!-- Card del formulario -->
   <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header align-items-center d-flex">
                    <h4 class="card-title mb-0 flex-grow-1">Nueva Reservas</h4>
                </div>
                <div class="card-body">
                    <form class="row gy-3" method="POST" action="/../Conexion/Validar.php">

                        <div class="col-xxl-3 col-md-6">
                            <label for="dpi" class="form-label">DPI</label>
                            <input type="text" class="form-control" id="dpi" name="dpi" required>
                        </div>

                        <div class="col-md-6">
                            <label for="casa" class="form-label">Número de Casa</label>
                            <input type="text" class="form-control" id="casa" name="casa" required>
                        </div>

                        <div class="col-md-6">
                            <label for="nombre" class="form-label">Primer Nombre</label>
                            <input type="text" class="form-control" id="nombre" name="nombre" required>
                        </div>

                        <div class="col-md-6">
                            <label for="apellido" class="form-label">Primer Apellido</label>
                            <input type="text" class="form-control" id="apellido" name="apellido" required>
                        </div>

                        <div class="col-md-6">
                            <label for="nacimiento" class="form-label">Fecha de Nacimiento</label>
                            <input type="date" class="form-control" id="nacimiento" name="nacimiento" required>
                        </div>

                        <div class="col-12">
                            <br>
                            <a href="Inicio.php" class="btn btn-danger">Cancelar</a>
                            <button type="submit" class="btn btn-primary">Validar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>