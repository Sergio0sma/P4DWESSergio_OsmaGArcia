<?php
    require_once 'conexion/conexion.php';
    require_once 'conexion/baseDatos.php';
    
    $con = new conexion("localhost", "root", "", "practica4");
    $pdo = $con->conectar();
    $bd = new BaseDatos($pdo);

    function imprimirIncribirAlumnos() {
        echo '
            <h2>Inscribir Alumnos:</h2>
            <p>Ingrese los datos del alumno:</p>
            <form action="#" method="POST">
                <label for="nombre">Nombre:</label>
                <input type="text" id="nombre" name="nombre" required><br><br>
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required><br><br>
                <label for="fecha_nacimiento">Fecha de Nacimiento:</label>
                <input type="date" id="fecha_nacimiento" name="fecha_nacimiento" required><br><br>
                <label for="id_curso">ID del Curso:</label>
                <input type="number" id="id_curso" name="id_curso" required><br><br>
                <input type="submit" value="Inscribir Alumno" name="InscribirAlumno" id="InscribirAlumno">
            </form>
        ';
    }

    function imprimirBorrarAlumnos() {
        echo '
            <h2>Borrar Alumnos:</h2>
            <p>Ingrese el ID del alumno:</p>
            <form action="#" method="POST">
                <label for="id_alumno">ID del Alumno:</label>
                <input type="number" id="id_alumno" name="id_alumno" required><br><br>
                <input type="submit" value="Borrar Alumno" name="BorrarAlumno" id="BorrarAlumno">
            </form>
        ';
    }

    function imprimirIncribirProfesor() {
        echo '
            <h2>Inscribir Profesor:</h2>
            <p>Ingrese los datos del profesor:</p>
            <form action="#" method="POST">
                <label for="nombre">Nombre:</label>
                <input type="text" id="nombre" name="nombre" required><br><br>

                <label for="apellidos">Apellidos:</label>
                <input type="text" id="apellidos" name="apellidos" required><br><br>

                
                <label for="user">Usuario:</label>
                <input type="text" id="user" name="user" required><br><br>

                <label for="pass">Contraseña:</label>
                <input type="password" id="pass" name="pass" required><br><br>

                <input type="submit" value="Inscribir Profesor" name="InscribirProfesor" id="InscribirProfesor">
            </form>
        ';
    }

    function imprimirBorrarProfesor() {
        echo '
            <h2>Borrar profesor:</h2>
            <p>Ingrese el ID del profesor:</p>
            <form action="#" method="POST">
                <label for="id_profesor">ID del Profesor:</label>
                <input type="number" id="id_profesor" name="id_profesor" required><br><br>
                <input type="submit" value="Borrar Profesor" name="BorrarProfesor" id="BorrarProfesor">
            </form>
        ';
    }

    function imprimirAsignarProfesor() {
        echo '<h2>Asignar Profesores a Cursos</h2>';
        // form que pide el id del profesor y el id del curso
        echo '
            <form action="#" method="POST">
                <label for="id_profesor">ID del Profesor:</label>
                <input type="number" id="id_profesor" name="id_profesor" required><br><br>
                <label for="id_curso">ID del Curso:</label>
                <input type="number" id="id_curso" name="id_curso" required><br><br>
                <input type="submit" value="Asignar Profesor" name="AsignarProfesor" id="AsignarProfesor">
            </form>
        ';
    }

    function imprimirVerProfesores() {
        echo '<h2>Lista de Profesores:</h2>';
        echo' <table border="1">
                <tr>
                    <th>ID Profesor</th>
                    <th>Nombre</th>
                    <th>Apellidos</th>
                    <th>Usuario</th>
                </tr>
            ';
        // Obtener la lista de profesores desde la base de datos

        $profesores = $GLOBALS["bd"]->obtenerProfesores();

        foreach ($profesores as $profesor) {
            echo '<tr>';
            echo '<td>' . $profesor['id_profesor'] . '</td>';
            echo '<td>' . $profesor['nombre'] . '</td>';
            echo '<td>' . $profesor['apellidos'] . '</td>';
            echo '<td>' . $profesor['user'] . '</td>';
            echo '</tr>';
        }
        echo '</table>';
    }

    function imprimirVerCursos() {
        echo '<h2>Lista de Cursos:</h2>';
        echo' <table border="1">
                <tr>
                    <th>ID Curso</th>
                    <th>Nombre del Curso</th>
                    <th>ID Profesor</th>
                </tr>
            ';
        // Obtener la lista de cursos desde la base de datos

        $cursos = $GLOBALS["bd"]->obtenerCursos();

        foreach ($cursos as $curso) {
            echo '<tr>';
            echo '<td>' . $curso['id_curso'] . '</td>';
            echo '<td>' . $curso['nombre_curso'] . '</td>';
            echo '<td>' . $curso['id_profesor'] . '</td>';
            echo '</tr>';
        }
        echo '</table>';
    }

    function imprimirVerAlumnos() {
        echo '<h2>Lista de Alumnos:</h2>';
        echo' <table border="1">
                <tr>
                    <th>ID Alumno</th>
                    <th>Nombre</th>
                    <th>Email</th>
                    <th>Fecha de Nacimiento</th>
                    <th>ID Curso</th>
                </tr>
            ';
        // Obtener la lista de alumnos desde la base de datos

        $alumnos = $GLOBALS["bd"]->obtenerAlumnos();

        foreach ($alumnos as $alumno) {
            echo '<tr>';
            echo '<td>' . $alumno['id_alumno'] . '</td>';
            echo '<td>' . $alumno['nombre'] . '</td>';
            echo '<td>' . $alumno['email'] . '</td>';
            echo '<td>' . $alumno['fecha_nacimiento'] . '</td>';
            echo '<td>' . $alumno['id_curso'] . '</td>';
            echo '</tr>';
        }
        echo '</table>';
    }

    function imprimirCrearCurso() {
        echo '
            <h2>Crear Curso:</h2>
            <p>Ingrese los datos del curso:</p>
            <form action="#" method="POST">
                <label for="nombre_curso">Nombre del Curso:</label>
                <input type="text" id="nombre_curso" name="nombre_curso" required><br><br>

                <label for="descripcion_curso">Descripción del Curso:</label>
                <input type="text" id="descripcion_curso" name="descripcion_curso" required><br><br>

                <label for="duracion_curso">Duración del Curso (en horas):</label>
                <input type="number" id="duracion_curso" name="duracion_curso" required><br><br>
                <label for="id_profesor">ID del Profesor (opcional):</label>
                <input type="number" id="id_profesor" name="id_profesor"><br><br>
                
                <input type="submit" value="Crear Curso" name="CrearCurso" id="CrearCurso">
            </form>
        ';
    }

    function imprimirAsignarAlumno() {
        echo '
            <h2>Asignar Alumno a Curso</h2>
            <form action="#" method="POST">
                <label for="id_alumno">ID del Alumno:</label>
                <input type="number" id="id_alumno" name="id_alumno" required><br><br>
                <label for="id_curso">ID del Curso:</label>
                <input type="number" id="id_curso" name="id_curso" required><br><br>
                <input type="submit" value="Asignar Alumno" name="AsignarAlumno" id="AsignarAlumno">
            </form>
        ';
    }

    function imprimirEliminarCurso() {
        echo '
            <h2>Eliminar Curso:</h2>
            <p>Ingrese el ID del curso:</p>
            <form action="#" method="POST">
                <label for="id_curso">ID del Curso:</label>
                <input type="number" id="id_curso" name="id_curso" required><br><br>
                <input type="submit" value="Eliminar Curso" name="EliminarCurso" id="EliminarCurso">
            </form>
        ';
    }

    function imprimirCalificarAlumnos() {
        echo '
            <h2>Calificar Alumnos:</h2>
            <p>Ingrese los datos para calificar al alumno:</p>
            <form action="#" method="POST">
                <label for="id_alumno">ID del Alumno:</label>
                <input type="number" id="id_alumno" name="id_alumno" required><br>

                <label for="id_curso">ID del Curso:</label>
                <input type="number" id="id_curso" name="id_curso" required><br>

                <label for="calificacion">Calificación:</label>
                <input type="number" id="calificacion" name="calificacion" step="any" required><br><br>
                
                <LABEL for="fecha_calificacion">Fecha de Calificación (opcional):</LABEL>
                <input type="date" id="fecha_calificacion" name="fecha_calificacion"><br><br>

                <input type="submit" value="Calificar Alumno" name="CalificarAlumno" id="CalificarAlumno">
            </form>
        ';
    }

    function imprimirModificarPerfil() {
        echo '
            <h2>Modificar Perfil:</h2>
            <p>Ingrese los nuevos datos del perfil:</p>
            <form action="#" method="POST">
                <label for="nombre">Nombre:</label>
                <input type="text" id="nombre" name="nombre" required><br><br>

                <label for="apellidos">Apellidos:</label>
                <input type="text" id="apellidos" name="apellidos" required><br><br>

                
                <label for="user">Usuario:</label>
                <input type="text" id="user" name="user" required><br><br>

                <label for="pass">Contraseña:</label>
                <input type="password" id="pass" name="pass" required><br><br>
                <input type="submit" value="Modificar Perfil" name="ModificarPerfil" id="ModificarPerfil">
            </form>
        ';
    }
?>