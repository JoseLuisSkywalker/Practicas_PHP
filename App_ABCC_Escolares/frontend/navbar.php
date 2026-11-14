<div class="container">
  <nav class="navbar navbar-expand-lg navbar-light bg-light">
    <div class="container-fluid">
      <a class="navbar-brand" href="menu_principal.php">ITSJ</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
              data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
              aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <ul class="navbar-nav me-auto">
          <li class="nav-item">
            <a class="nav-link" href="formulario_altas.php">AGREGAR</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="bajas_cambios.php">BUSCAR / ELIMINAR / MODIFICAR</a>
          </li>
          <li class="nav-item">
            <a class="nav-link disabled" href="#">
              BIENVENIDO <?php echo htmlspecialchars($_SESSION['nombre_usuario'] ?? ''); ?>
            </a>
          </li>
        </ul>
        <form action="../backend/scripts/cerrar_sesion.php" class="d-flex">
          <button class="btn btn-outline-warning" type="submit">CERRAR SESION</button>
        </form>
      </div>
    </div>
  </nav>
</div>