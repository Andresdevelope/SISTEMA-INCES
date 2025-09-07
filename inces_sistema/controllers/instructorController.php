<?php
// instructorController.php

// Controlador para gestionar las acciones de los instructores

require_once __DIR__ . '/../models/Instructor.php';
require_once __DIR__ . '/../models/Database.php';

class InstructorController
{
    // Método para registrar un nuevo instructor
    public function registrar($data)
    {
        try {
            $instructorModel = new Instructor();
            if (isset($data['identificacion']) && isset($data['correo'])) {
                $resultado = $instructorModel->registrar(
                    $data['tipo_identificacion'],
                    $data['identificacion'],
                    $data['nombres'],
                    $data['apellidos'],
                    $data['correo'],
                    $data['telefono'],
                    $data['fecha_nacimiento'],
                    $data['grado_instruccion']
                );

                if ($resultado['success'] && isset($resultado['id_instructor']) && !empty($data['id_formacion_instructor'])) {
                    // Asignar el instructor a la formación seleccionada
                    $conn = Database::getInstance()->getConnection();
                    $query = "INSERT INTO instructor_formacion (id_instructor, id_formacion) VALUES (:id_instructor, :id_formacion)";
                    $stmt = $conn->prepare($query);
                    $stmt->bindParam(':id_instructor', $resultado['id_instructor'], PDO::PARAM_INT);
                    $stmt->bindParam(':id_formacion', $data['id_formacion_instructor'], PDO::PARAM_INT);
                    $stmt->execute();
                    $resultado['mensaje'] = "Instructor registrado y asignado a la formación exitosamente.";
                }

                return $resultado;
            } else {
                return ["success" => false, "mensaje" => "Faltan datos requeridos para registrar el instructor."];
            }
        } catch (Exception $e) {
            error_log("Error al registrar el instructor: " . $e->getMessage());
            return ["success" => false, "mensaje" => "Hubo un error al registrar el instructor. Por favor, intente nuevamente."];
        }
    }

    // Método para listar todos los instructores
    public function listar()
    {
        try {
            $instructorModel = new Instructor();
            $result = $instructorModel->listar();
            return $result;
        } catch (Exception $e) {
            error_log("Error al listar los instructores: " . $e->getMessage());
            return ["success" => false, "mensaje" => "Hubo un error al listar los instructores."];
        }
    }

    // Método para obtener un instructor por ID
    public function obtener($id)
    {
        try {
            $instructorModel = new Instructor();
            return $instructorModel->obtener($id);
        } catch (Exception $e) {
            error_log("Error al obtener el instructor: " . $e->getMessage());
            return ["success" => false, "mensaje" => "Error al obtener el instructor."];
        }
    }

    // Método para editar un instructor (actualizado para modificar también la formación asignada)
    public function editar($id, $data)
    {
        try {
            $instructorModel = new Instructor();
            if (isset($data['identificacion']) && isset($data['correo_electronico'])) {
                $result = $instructorModel->editar(
                    $id,
                    $data['tipo_identificacion'],
                    $data['identificacion'],
                    $data['nombres'],
                    $data['apellidos'],
                    $data['correo_electronico'],
                    $data['telefono'],
                    $data['fecha_nacimiento'],
                    $data['grado_instruccion']
                );

                if ($result['success'] && !empty($data['id_formacion_instructor'])) {
                    // Actualizar la formación asignada al instructor
                    $conn = Database::getInstance()->getConnection();
                    $queryCheck = "SELECT id_instructor_formacion FROM instructor_formacion WHERE id_instructor = :id_instructor LIMIT 1";
                    $stmtCheck = $conn->prepare($queryCheck);
                    $stmtCheck->bindParam(':id_instructor', $id, PDO::PARAM_INT);
                    $stmtCheck->execute();

                    if ($stmtCheck->fetch(PDO::FETCH_ASSOC)) {
                        $queryUpdate = "UPDATE instructor_formacion SET id_formacion = :id_formacion WHERE id_instructor = :id_instructor";
                        $stmtUpdate = $conn->prepare($queryUpdate);
                        $stmtUpdate->bindParam(':id_formacion', $data['id_formacion_instructor'], PDO::PARAM_INT);
                        $stmtUpdate->bindParam(':id_instructor', $id, PDO::PARAM_INT);
                        $stmtUpdate->execute();
                    } else {
                        $queryInsert = "INSERT INTO instructor_formacion (id_instructor, id_formacion) VALUES (:id_instructor, :id_formacion)";
                        $stmtInsert = $conn->prepare($queryInsert);
                        $stmtInsert->bindParam(':id_instructor', $id, PDO::PARAM_INT);
                        $stmtInsert->bindParam(':id_formacion', $data['id_formacion_instructor'], PDO::PARAM_INT);
                        $stmtInsert->execute();
                    }
                    $result['mensaje'] .= " Formación actualizada.";
                }

                return $result;
            } else {
                return ["success" => false, "mensaje" => "Faltan datos requeridos para editar el instructor."];
            }
        } catch (Exception $e) {
            error_log("Error al editar el instructor: " . $e->getMessage());
            return ["success" => false, "mensaje" => "Hubo un error al editar el instructor. Por favor, intente nuevamente."];
        }
    }

    // Método para eliminar un instructor
    public function eliminar($id)
    {
        if (empty($id) || !is_numeric($id)) {
            return ["success" => false, "mensaje" => "ID inválido."];
        }

        try {
            $instructorModel = new Instructor();
            if ($instructorModel->eliminar($id)) {
                return ["success" => true, "mensaje" => "Instructor eliminado exitosamente."];
            } else {
                return ["success" => false, "mensaje" => "No se pudo eliminar el instructor."];
            }
        } catch (Exception $e) {
            error_log("Error al eliminar el instructor: " . $e->getMessage());
            return ["success" => false, "mensaje" => "Hubo un error al eliminar el instructor. Por favor, intente nuevamente."];
        }
    }
}
