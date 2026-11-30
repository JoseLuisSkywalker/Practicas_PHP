<?php
require '../backend/scripts/autenticacion.php';
// aquí va toda la lógica PHP de la página (consultas, etc.)
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>

    <title>Gestion de Registros</title>
</head>
<body>

    <?php include '../frontend/navbar.php'; ?>

    <div class="container">

        <h3>Listado de Alumnos</h3>

        <?php

            require_once __DIR__ . '/../backend/controllers/alumno_dao.php';

            $alumnoDAO = new AlumnoDAO();

            $q = trim($_GET['q'] ?? '');

            $datos = ($q !== '')
                ? $alumnoDAO->buscarAlumnos($q)
                : $alumnoDAO->mostrarAlumnos('x');

            if (isset($_GET['nc'])) {

                $nc = $_GET['nc'];

                $resultado = $alumnoDAO->consultarAlumno($nc);

                $alumno = $resultado->fetch(PDO::FETCH_ASSOC);

            }

            echo '<form class="d-flex my-3" style="max-width: 500px;" action="bajas_cambios.php" method="GET">';

            echo '<input class="form-control me-2" type="search" name="q" value="' . htmlspecialchars($q) . '" placeholder="Buscar por nc o nombre" aria-label="Search">';

            echo '<button class="btn btn-outline-success" type="submit">Buscar</button>';

            echo '</form>';

            $i = 0;

            if (count($datos) == 0) {

                echo "No se encontraron registros";

            } else {

                echo '<div class="container">';

                echo '<table class="table">';

                echo '<thead>';

                echo '<tr>';

                    echo '<th scope="col">No. </th>';
                    echo '<th scope="col">Num. Control. </th>';
                    echo '<th scope="col">Nombre. </th>';
                    echo '<th scope="col">Primer_Ap. </th>';
                    echo '<th scope="col">Segundo_Ap. </th>';
                    echo '<th scope="col">ACCIONES </th>';

                echo '</tr>';

                echo '</thead>';

                echo '<tbody>';

                foreach ($datos as $fila) {

                    $i++;

                    printf(
                        "<tr>
                            <td>" . $i . "</td>
                            <td>" . htmlspecialchars($fila['Num_Control']) . "</td>
                            <td>" . htmlspecialchars($fila['Nombre']) . "</td>
                            <td>" . htmlspecialchars($fila['Primer_Ap']) . "</td>
                            <td>" . htmlspecialchars($fila['segundo_ap']) . "</td>

                            <td>
                                <button type='button'
                                        class='btn btn-primary btn-sm btn-detalles'
                                        data-bs-toggle='modal'
                                        data-bs-target='#modalDetalles'
                                        data-nc='%s'>
                                    DETALLES
                                </button> |

                                <a href='../frontend/formulario_cambios.php?nc=%s'
                                class='btn btn-warning btn-sm'>EDITAR</a> |

                                <a href='../backend/scripts/procesar_baja.php?nc=%s'
                                class='btn btn-danger btn-sm'>ELIMINAR</a>
                            </td>
                        </tr>",

                        rawurlencode($fila['Num_Control']),
                        rawurlencode($fila['Num_Control']),
                        rawurlencode($fila['Num_Control'])
                    );

                }

                echo "</tbody>";

                echo "</table>";

                echo "</div>";

            }

        ?>

        <div class="modal fade" id="modalDetalles" tabindex="-1" aria-hidden="true">

            <div class="modal-dialog">

                <div class="modal-content">

                    <div class="modal-header">

                        <h5 class="modal-title">Detalles del alumno</h5>

                        <button type="button" class="btn-close"
                                data-bs-dismiss="modal"
                                aria-label="Cerrar"></button>

                    </div>

                    <div class="modal-body">

                        <p><strong>Número de control:</strong> <span id="nc"></span></p>
                        <p><strong>Nombre:</strong> <span id="nombre"></span></p>
                        <p><strong>Primer apellido:</strong> <span id="primerAp"></span></p>
                        <p><strong>Segundo apellido:</strong> <span id="segundoAp"></span></p>
                        <p><strong>Fecha de nacimiento:</strong> <span id="fechaNac"></span></p>
                        <p><strong>Semestre:</strong> <span id="semestre"></span></p>
                        <p><strong>Carrera:</strong> <span id="carrera"></span></p>

                    </div>

                    <div class="modal-footer">

                        <button type="button" class="btn btn-secondary"
                                data-bs-dismiss="modal">
                            Cerrar
                        </button>

                    </div>

                </div>

            </div>

        </div>

        <script>

            document.querySelectorAll('.btn-detalles').forEach(boton => {

                boton.addEventListener('click', async function () {

                    const nc = this.dataset.nc;

                    try {

                        const respuesta = await fetch(
                            '../backend/scripts/procesar_consultas.php?nc='
                            + encodeURIComponent(nc)
                        );

                        const alumno = await respuesta.json();

                        if (alumno.error) {

                            alert(alumno.error);
                            return;

                        }

                        document.getElementById('nc').textContent =
                            alumno.Num_Control ?? '';

                        document.getElementById('nombre').textContent =
                            alumno.Nombre ?? '';

                        document.getElementById('primerAp').textContent =
                            alumno.Primer_Ap ?? '';

                        document.getElementById('segundoAp').textContent =
                            alumno.Segundo_Ap ?? '';

                        document.getElementById('fechaNac').textContent =
                            alumno.Fecha_Nac ?? '';

                        document.getElementById('semestre').textContent =
                            alumno.Semestre ?? '';

                        document.getElementById('carrera').textContent =
                            alumno.Carrera ?? '';

                        const elementoModal =
                            document.getElementById('modalDetalles');

                        const modal =
                            bootstrap.Modal.getOrCreateInstance(elementoModal);

                        modal.show();

                    } catch (error) {

                        console.error(error);

                        alert('Ocurrió un error al consultar al alumno.');

                    }

                });

            });

        </script>

    </div>

</body>
</html>