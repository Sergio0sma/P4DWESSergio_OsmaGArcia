<?php
    //si la sesion es iniciada y el usuario es administrativo, permanecer en esta pagina, si no vuelve a login.php
    session_start();
    require_once 'conexion/conexion.php';
    require_once 'conexion/baseDatos.php';
    require 'acciones/acciones.php';
    if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['tipo'] !== 'profesor') {
        header("Location: login.php");
        exit;
    }

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Bienvenido, <?php echo $_SESSION['usuario']['nombre']; ?></h1>
    <hr/>
    <br/>
    <h2>Gestión: </h2>
    <p>¿Que deseas hacer?</p>
    <div class="container">
        <div>
            <form action="#" method="POST">
            <input type="radio" id="verCursos" name="accion" value="verCursos">
            <label for="verCursos">Ver Cursos</label><br>

            <input type="radio" id="verAlumnos" name="accion" value="verAlumnos">
            <label for="verAlumnos">Ver Alumnos</label><br>

            <input type="radio" id="CrearCurso" name="accion" value="CrearCurso">
            <label for="CrearCurso">Crear Curso</label><br>

            <input type="radio" id="AsignarAlumno" name="accion" value="AsignarAlumno" required>
            <label for="AsignarAlumno">Asignar alumno a un curso</label><br> 

            <input type="radio" id="EliminarCurso" name="accion" value="EliminarCurso" required>
            <label for="EliminarCurso">Eliminar un curso</label><br>

            <input type="radio" id="CalificarAlumnos" name="accion" value="CalificarAlumnos" required>
            <label for="CalificarAlumnos">Calificar Alumnos</label><br>

            <input type="radio" id="ModificarPerfil" name="accion" value="ModificarPerfil" required>
            <label for="ModificarPerfil">Modificar perfil</label><br><br>

            <input type="submit" value="Enviar" name="Enviar">
        </form>
        <br>
        <form action="#" method="POST">
            <input type="submit" value="Cerrar Sesion" name="CerrarSesion" id="CerrarSesion">
        </form>
        </div>
        <div>
            <?php
            if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['Enviar'])) {
                    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['accion']) ) {
                        $accion = $_POST['accion'];
                        switch ($accion) {
                            case 'verCursos':
                                echo "<br>"; 
                                echo "<hr/>";
                                imprimirVerCursos();
                            break;
                            case 'verAlumnos':
                                echo "<br>"; 
                                echo "<hr/>";   
                               imprimirVerAlumnos();    
                            break;
                            case 'CrearCurso':
                                echo "<br>"; 
                                echo "<hr/>";
                                imprimirCrearCurso();
                            break;
                            case 'AsignarAlumno':
                                echo "<br>";
                                echo "<hr/>";
                                imprimirAsignarAlumno();
                            break;
                            case 'EliminarCurso':
                                echo "<br>";
                                echo "<hr/>";
                                imprimirEliminarCurso();
                            break;
                            case 'CalificarAlumnos':
                                echo "<br>";
                                echo "<hr/>";
                                imprimirCalificarAlumnos();
                            break;
                            case 'ModificarPerfil':
                                echo "<br>";
                                echo "<hr/>";
                                imprimirModificarPerfil();
                            break;
                            default:
                                echo "Acción no válida.";
                        }
                    }
                }
            ?>
        </div>

    </div>
    <br>
    <hr>
    <br>

</body>

</html>


<?php

    
    $baseDatos = new conexion("localhost", "root", "", "practica4");
    $conexion = $baseDatos->conectar();
    $bd = new BaseDatos($conexion);

    if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['CrearCurso'])) {  //
        if (empty($_POST['nombre_curso']) || empty($_POST['descripcion_curso']) || empty($_POST['duracion_curso'])) {
            echo "Por favor, complete todos los campos.";
            exit;
        }

        $nombreCurso = $_POST['nombre_curso'];
        $descripcion = $_POST['descripcion_curso'];
        $duracion = $_POST['duracion_curso'];
        $id_profesor = $_SESSION['id_profesor'] ?? null;
        $resultado = $bd->crearCurso($nombreCurso, $descripcion, $duracion,$id_profesor);
        if ($resultado) {
            echo "Curso creado exitosamente.";
        } else {
            echo "Error al crear el curso.";
        }
    } 

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['AsignarAlumno'])) {
        if (empty($_POST['id_alumno']) || empty($_POST['id_curso'])) {
            echo "Por favor, complete todos los campos.";
            exit;
        }

        $idAlumno = $_POST['id_alumno'];
        $idCurso = $_POST['id_curso'];

        if ($bd->asignarAlumnoACurso($idAlumno, $idCurso)) {
            echo "Alumno asignado al curso exitosamente.";
        } else {
            echo "Error al asignar el alumno al curso.";
        }
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['EliminarCurso'])) {
        if (empty($_POST['id_curso'])) {
            echo "Por favor, ingrese el ID del curso a eliminar.";
            exit;
        }

        $idCurso = $_POST['id_curso'];

        if ($bd->eliminarCurso($idCurso)) {
            echo "Curso eliminado exitosamente.";
        } else {
            echo "Error al eliminar el curso.";
        }
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['CalificarAlumno'])) {
        if (empty($_POST['id_alumno']) || empty($_POST['id_curso']) ||empty($_POST['calificacion']) ) {
            echo "Por favor, complete todos los campos.";
            exit;
        }

        $idAlumno = $_POST['id_alumno'];
        $idCurso = $_POST['id_curso'];
        $calificacion = $_POST['calificacion'];
        if ($_POST['fecha_calificacion'] == "0000-00-00" || empty($_POST['fecha_calificacion'])) { // Fecha no proporcionada o es la por defecto
            $fecha = date('Y-m-d'); // Fecha actual si no se proporciona
        } else {
            $fecha = $_POST['fecha_calificacion'];
        }

        if ($bd->calificarAlumno($idAlumno, $idCurso, $calificacion, $fecha)) {
            echo "Alumno calificado exitosamente.";
        } else {
            echo "Error al calificar al alumno.";
        }
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ModificarPerfil'])) {
        if (empty($_POST['nombre']) || empty($_POST['apellidos']) || empty($_POST['user']) || empty($_POST['pass'])) {
            echo "Por favor, complete todos los campos.";
            exit;
        }
        //var_dump($_SESSION['usuario']);
        $idProfesor = $_SESSION['usuario']['id'];
        $nombre = $_POST['nombre'];
        $apellidos = $_POST['apellidos'];
        $user = $_POST['user'];
        $pass = $_POST['pass'];

        if ($bd->modificarPerfilProfesor($idProfesor, $nombre, $apellidos, $user, $pass)) {
            echo "Perfil modificado exitosamente.";
            // Actualizar la sesión con los nuevos datos
            $_SESSION['usuario']['nombre'] = $nombre;
            $_SESSION['usuario']['apellidos'] = $apellidos;
            $_SESSION['usuario']['user'] = $user;
        } else {
            echo "Error al modificar el perfil.";
        }
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['CerrarSesion'])) { //Cerrar sesion
        session_unset();
        session_destroy();
        header("Location: login.php");
        exit;
    }
?>
