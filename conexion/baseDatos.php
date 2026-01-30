<?php
    class BaseDatos {
        private $conexion;

        public function __construct($conexion) {
            $this->conexion = $conexion;
        }

        public function login($user, $pass) {
            try {
                $sql = "
                    SELECT id_administrativo AS id, nombre, apellidos, user, password, 'administrativo' AS tipo 
                    FROM administrativos 
                    WHERE user = :user AND password = :pass
                    UNION
                    SELECT id_profesor AS id, nombre, apellidos, user, password, 'profesor' AS tipo 
                    FROM profesores 
                    WHERE user = :user AND password = :pass
                "; /* Consulta unificada para ambos tipos de usuarios, id_administrativo e id_profesor son mapeados a id común, 
                   UNION me unificaba id_administrativo y id_profesor a id_administrativo. 
                   al hacer $_SESSION['usuario'] en profesor.php daba error al no encontrar id_administrativo en
                   vez de id_profesor.
                   */

                $stmt = $this->conexion->prepare($sql);
                $stmt->bindParam(':user', $user);
                $stmt->bindParam(':pass', $pass);
                $stmt->execute();

                $resultado = $stmt->fetch(PDO::FETCH_ASSOC);

                if ($resultado) {
                    unset($resultado['password']); // seguridad básica
                    return $resultado;
                }

                return false;

            } catch (PDOException $e) {
                echo "Error en el login: " . $e->getMessage();
                return false;
            }
        }


        public function insertarAlumno($nombre, $email,$fechaNacimiento,$idCurso) {
            try {
                
                $sql = "INSERT INTO alumnos (nombre, email, fecha_nacimiento, id_curso) VALUES (:nombre, :email, :fecha_nacimiento, :id_curso)";
                $stmt = $this->conexion->prepare($sql);
                $stmt->bindParam(':nombre', $nombre);
                $stmt->bindParam(':email', $email);
                $stmt->bindParam(':fecha_nacimiento', $fechaNacimiento);
                $stmt->bindParam(':id_curso', $idCurso);
                $stmt->execute();
                return $stmt->execute();
            } catch (PDOException $e) {
                echo "Error al insertar el alumno: " . $e->getMessage();
                return false;
            }
        }

        public function borrarAlumno($idAlumno) {
            try {
                
                $sql = "DELETE FROM alumnos WHERE id_alumno = :id";
                $stmt = $this->conexion->prepare($sql);
                $stmt->bindParam(':id', $idAlumno);
                return $stmt->execute();
            } catch (PDOException $e) {
                echo "Error al borrar el alumno: " . $e->getMessage();
                return false;
            }
        }  
        
        public function insertarProfesor($nombre, $apellidos, $user, $pass) {
            try {
                
                $sql = "INSERT INTO profesores (nombre, apellidos, user, password) VALUES (:nombre, :apellidos, :user, :pass)";
                $stmt = $this->conexion->prepare($sql);
                $stmt->bindParam(':nombre', $nombre);
                $stmt->bindParam(':apellidos', $apellidos);
                $stmt->bindParam(':user', $user);
                $stmt->bindParam(':pass', $pass);
                return $stmt->execute();
            } catch (PDOException $e) {
                echo "Error al insertar el profesor: " . $e->getMessage();
                return false;
            }
        }

        public function borrarProfesor($idProfesor) {
            try {
                
                $sql = "DELETE FROM profesores WHERE id_profesor = :id";
                $stmt = $this->conexion->prepare($sql);
                $stmt->bindParam(':id', $idProfesor);
                return $stmt->execute();
            } catch (PDOException $e) {
                echo "Error al borrar el profesor: " . $e->getMessage();
                return false;
            }
        }  

        public function asignarProfesorACurso($idProfesor, $idCurso) {
            try {
                
                $sql = "UPDATE cursos SET id_profesor = :id_profesor WHERE id_curso = :id_curso";
                $stmt = $this->conexion->prepare($sql);
                $stmt->bindParam(':id_profesor', $idProfesor);
                $stmt->bindParam(':id_curso', $idCurso);
                return $stmt->execute();
            } catch (PDOException $e) {
                echo "Error al asignar el profesor al curso: " . $e->getMessage();
                return false;
            }
        }

        public function obtenerProfesores() {
            try {
                
                $sql = "SELECT * FROM profesores";
                $stmt = $this->conexion->prepare($sql);
                $stmt->execute();
                return $stmt->fetchAll(PDO::FETCH_ASSOC);
            } catch (PDOException $e) {
                echo "Error al obtener los profesores: " . $e->getMessage();
                return [];
            }
        }

        public function obtenerCursos() {
            try {
                
                $sql = "SELECT * FROM cursos";
                $stmt = $this->conexion->prepare($sql);
                $stmt->execute();
                return $stmt->fetchAll(PDO::FETCH_ASSOC);
            } catch (PDOException $e) {
                echo "Error al obtener los cursos: " . $e->getMessage();
                return [];
            }
        }

        public function obtenerAlumnos() {
            try {
                
                $sql = "SELECT * FROM alumnos";
                $stmt = $this->conexion->prepare($sql);
                $stmt->execute();
                return $stmt->fetchAll(PDO::FETCH_ASSOC);
            } catch (PDOException $e) {
                echo "Error al obtener los alumnos: " . $e->getMessage();
                return [];
            }
        }

        public function crearCurso($nombreCurso, $descripcion, $duracion, $id_profesor=null) {
            try {
                
                $sql = "INSERT INTO cursos (nombre_curso, descripcion, duracion,id_profesor) VALUES (:nombre, :descripcion, :duracion,:id_profesor)";
                $stmt = $this->conexion->prepare($sql);
                $stmt->bindParam(':nombre', $nombreCurso);
                $stmt->bindParam(':descripcion', $descripcion);
                $stmt->bindParam(':duracion', $duracion);
                $stmt->bindParam(':id_profesor', $id_profesor);
                return $stmt->execute();
            } catch (PDOException $e) {
                echo "Error al crear el curso: " . $e->getMessage();
                return false;
            }

        }

        public function asignarAlumnoACurso($idAlumno, $idCurso) {
            try {
                
                $sql = "UPDATE alumnos SET id_curso = :id_curso WHERE id_alumno = :id_alumno";
                $stmt = $this->conexion->prepare($sql);
                $stmt->bindParam(':id_curso', $idCurso);
                $stmt->bindParam(':id_alumno', $idAlumno);
                return $stmt->execute();
            } catch (PDOException $e) {
                echo "Error al asignar el alumno al curso: " . $e->getMessage();
                return false;
            }
        }


        public function eliminarCurso($idCurso) {
            try {
                
                $sql = "DELETE FROM cursos WHERE id_curso = :id_curso";
                $stmt = $this->conexion->prepare($sql);
                $stmt->bindParam(':id_curso', $idCurso);
                return $stmt->execute();
            } catch (PDOException $e) {
                echo "Error al eliminar el curso: " . $e->getMessage();
                return false;
            }
        }

        public function calificarAlumno($idAlumno, $idCurso, $calificacion, $fecha) {
            try {

                $sql="INSERT INTO calificaciones (id_alumno, id_curso, nota, fecha_calificacion) VALUES (:id_alumno, :id_curso, :nota, :fecha_calificacion)";
                $stmt = $this->conexion->prepare($sql);
                $stmt->bindParam(':nota', $calificacion);
                $stmt->bindParam(':id_alumno', $idAlumno);
                $stmt->bindParam(':id_curso', $idCurso);
                $stmt->bindParam(':fecha_calificacion', $fecha);
                return $stmt->execute();
            } catch (PDOException $e) {
                echo "Error al calificar al alumno: " . $e->getMessage();
                return false;
            }
        }

        public function modificarPerfilProfesor($idProfesor, $nombre, $apellidos, $user, $pass) {
            try {
                
                $sql = "UPDATE profesores SET nombre = :nombre, apellidos = :apellidos, user = :user, password = :pass WHERE id_profesor = :id_profesor";
                $stmt = $this->conexion->prepare($sql);
                $stmt->bindParam(':nombre', $nombre);
                $stmt->bindParam(':apellidos', $apellidos);
                $stmt->bindParam(':user', $user);
                $stmt->bindParam(':pass', $pass);
                $stmt->bindParam(':id_profesor', $idProfesor);
                return $stmt->execute();
            } catch (PDOException $e) {
                echo "Error al modificar el perfil del profesor: " . $e->getMessage();
                return false;
            }
        }


    }
?>