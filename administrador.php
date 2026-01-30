<?php
    //si la sesion es iniciada y el usuario es administrativo, permanecer en esta pagina, si no vuelve a login.php
    session_start();
    require_once 'conexion/conexion.php';
    require_once 'conexion/baseDatos.php';
    require 'acciones/acciones.php';
    if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['tipo'] !== 'administrativo') {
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
            <input type="radio" id="InscribirAlumnos" name="accion" value="InscribirAlumnos" required>
            <label for="InscribirAlumnos">Inscribir alumnos</label><br>

            <input type="radio" id="BorrarAlumnos" name="accion" value="BorrarAlumnos" required>
            <label for="BorrarAlumnos">Borrar alumnos</label><br>

            <input type="radio" id="InscribirProfesores" name="accion" value="InscribirProfesores" required>
            <label for="InscribirProfesores">Inscribir Profesores</label><br>

            <input type="radio" id="BorrarProfesores" name="accion" value="BorrarProfesores" required>
            <label for="BorrarProfesores">Borrar Profesores</label><br>

            <input type="radio" id="AsignarProfesores" name="accion" value="AsignarProfesores" required>
            <label for="AsignarProfesores">Asignar profesor a un curso</label><br> 

            <input type="radio" id="verProfesores" name="accion" value="verProfesores" required>
            <label for="verProfesores">Ver Profesores</label><br>

            <input type="radio" id="verCursos" name="accion" value="verCursos">
            <label for="verCursos">Ver Cursos</label><br>

            <input type="radio" id="verAlumnos" name="accion" value="verAlumnos">
            <label for="verAlumnos">Ver Alumnos</label><br><br>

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
                            case 'InscribirAlumnos':
                                echo "<br>"; 
                                echo "<hr/>";
                                imprimirIncribirAlumnos();
                            break;
                            case 'BorrarAlumnos':
                                echo "<br>"; 
                                echo "<hr/>";   
                                imprimirBorrarAlumnos();
                            break;
                            case 'InscribirProfesores':
                                echo "<br>"; 
                                echo "<hr/>";
                                imprimirIncribirProfesor();
                            break;
                            case 'BorrarProfesores':
                                echo "<br>";
                                echo "<hr/>";
                                imprimirBorrarProfesor();
                            break;
                            case 'AsignarProfesores':
                                echo "<br>";
                                echo "<hr/>";
                                imprimirAsignarProfesor();
                            break;
                            case 'verProfesores':
                                echo "<br>";
                                echo "<hr/>";
                                imprimirVerProfesores();
                            break;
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

    
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['InscribirAlumno'])) {  //si se ha enviado el formulario de inscribir alumno
        if (empty($_POST['nombre']) || empty($_POST['email']) || empty($_POST['fecha_nacimiento']) || empty($_POST['id_curso'])) {
            echo "Por favor, complete todos los campos.";
            exit;
        }

        $nombre = $_POST['nombre'];
        $email = $_POST['email'];
        $fechaNacimiento = $_POST['fecha_nacimiento'];
        $idCurso = $_POST['id_curso'];



        if ($bd->insertarAlumno($nombre, $email, $fechaNacimiento, $idCurso)) {
            echo "Alumno inscrito exitosamente.";
        } else {
            echo "Error al inscribir al alumno.";
        }
        
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['BorrarAlumno'])) { //si se ha enviado el formulario de borrar alumno
        if (!isset($_POST['id_alumno']) || empty($_POST['id_alumno'])) {
            echo "Por favor, ingrese el ID del alumno a borrar.";
            exit;
        }
        $idAlumno = $_POST['id_alumno'];

        if ($bd->borrarAlumno($idAlumno)) {
            echo "Alumno borrado exitosamente.";
        } else {
            echo "Error al borrar al alumno.";
        }
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['InscribirProfesor'])) { //si se ha enviado el formulario de inscribir profesor
        if (empty($_POST['nombre']) || empty($_POST['apellidos']) || empty($_POST['user']) || empty($_POST['pass'])) {
            echo "Por favor, complete todos los campos.";
            exit;
        }

        $nombre = $_POST['nombre'];
        $apellidos = $_POST['apellidos'];
        $user = $_POST['user'];
        $pass = $_POST['pass'];
        if ($bd->insertarProfesor($nombre, $apellidos, $user, $pass)) {
            echo "Profesor inscrito exitosamente.";
        } else {
            echo "Error al inscribir al profesor.";
        }
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['BorrarProfesor'])) { //si se ha enviado el formulario de borrar profesor
        if (!isset($_POST['id_profesor']) || empty($_POST['id_profesor'])) {
            echo "Por favor, ingrese el ID del profesor a borrar.";
            exit;
        }
        $idProfesor = $_POST['id_profesor'];

        if ($bd->borrarProfesor($idProfesor)) {
            echo "Profesor borrado exitosamente.";
        } else {
            echo "Error al borrar al profesor.";
        }
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['AsignarProfesor'])) {//si se ha enviado el formulario de asignar profesor a curso
        if (empty($_POST['id_profesor']) || empty($_POST['id_curso'])) {
            echo "Por favor, complete todos los campos.";
            exit;
        }

        $idProfesor = $_POST['id_profesor'];
        $idCurso = $_POST['id_curso'];

        if ($bd->asignarProfesorACurso($idProfesor, $idCurso)) {
            echo "Profesor asignado al curso exitosamente.";
        } else {
            echo "Error al asignar al profesor al curso.";
        }
    }


    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['CerrarSesion'])) { //Cerrar sesion
        session_unset();
        session_destroy();
        header("Location: login.php");
        exit;
    }
?>


