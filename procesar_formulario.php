<?php
require_once 'Database.php';

class FormProcessor {
    private $db;
    private $errors = [];

    public function __construct() {
        $this->db = new Database();
        $this->db->getConnection();
    }

    // Función para capitalizar nombres y apellidos
    private function capitalizarTexto($texto) {
        $texto = strtolower(trim($texto));
        $texto = ucwords($texto);
        return $texto;
    }

    // Validación de datos
    public function validarDatos($data) {
        $this->errors = [];

        // Nombre
        if (empty($data['nombre'])) {
            $this->errors['nombre'] = "El nombre es requerido";
        } elseif (!preg_match("/^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$/", $data['nombre'])) {
            $this->errors['nombre'] = "El nombre solo puede contener letras y espacios";
        }

        // Apellido
        if (empty($data['apellido'])) {
            $this->errors['apellido'] = "El apellido es requerido";
        } elseif (!preg_match("/^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$/", $data['apellido'])) {
            $this->errors['apellido'] = "El apellido solo puede contener letras y espacios";
        }

        // Edad
        if (empty($data['edad'])) {
            $this->errors['edad'] = "La edad es requerida";
        } elseif (!filter_var($data['edad'], FILTER_VALIDATE_INT, array("options" => array("min_range" => 1, "max_range" => 120)))) {
            $this->errors['edad'] = "La edad debe ser un número entre 1 y 120";
        }

        // Sexo
        if (empty($data['sexo'])) {
            $this->errors['sexo'] = "El sexo es requerido";
        }

        // País y Nacionalidad
        if (empty($data['pais'])) {
            $this->errors['pais'] = "El país de residencia es requerido";
        }
        if (empty($data['nacionalidad'])) {
            $this->errors['nacionalidad'] = "La nacionalidad es requerida";
        }

        // Temas de interés
        if (empty($data['temas'])) {
            $this->errors['temas'] = "Debe seleccionar al menos un tema de interés";
        }

        return empty($this->errors);
    }

    public function getErrors() {
        return $this->errors;
    }

    public function procesarFormulario($data) {
        if (!$this->validarDatos($data)) {
            return false;
        }

        try {
            // Capitalizar nombre y apellido
            $nombre = $this->capitalizarTexto($data['nombre']);
            $apellido = $this->capitalizarTexto($data['apellido']);

            // Obtener IDs de países
            $pais_id = $this->getPaisId($data['pais']);
            $nacionalidad_id = $this->getPaisId($data['nacionalidad']);

            // Insertar en la tabla principal
            $query = "INSERT INTO inscripciones (nombre, apellido, edad, sexo, pais_residencia_id, nacionalidad_id, observaciones) 
                      VALUES (?, ?, ?, ?, ?, ?, ?)";
            
            $params = [
                $nombre,
                $apellido,
                $data['edad'],
                $data['sexo'],
                $pais_id,
                $nacionalidad_id,
                htmlspecialchars($data['observaciones'])
            ];

            $this->db->execute($query, $params);
            $inscripcion_id = $this->db->lastInsertId();

            // Insertar áreas de interés
            foreach ($data['temas'] as $tema) {
                $area_id = $this->getAreaId($tema);
                $query = "INSERT INTO inscripcion_areas (inscripcion_id, area_id) VALUES (?, ?)";
                $this->db->execute($query, [$inscripcion_id, $area_id]);
            }

            return true;

        } catch (Exception $e) {
            $this->errors['database'] = "Error al guardar en la base de datos: " . $e->getMessage();
            return false;
        }
    }

    private function getPaisId($nombre_pais) {
        $query = "SELECT id FROM paises WHERE nombre = ?";
        $result = $this->db->select($query, [$nombre_pais]);
        return $result[0]['id'] ?? null;
    }

    private function getAreaId($nombre_area) {
        $query = "SELECT id FROM areas_interes WHERE nombre = ?";
        $result = $this->db->select($query, [$nombre_area]);
        return $result[0]['id'] ?? null;
    }
}

// Procesar el formulario
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $processor = new FormProcessor();
    
    if ($processor->procesarFormulario($_POST)) {
        header("Location: reporte.php");
        exit();
    } else {
        $errors = $processor->getErrors();
        // Mostrar errores (puedes redirigir al formulario con los errores)
        echo "<h1>Errores en el formulario:</h1>";
        foreach ($errors as $field => $error) {
            echo "<p><strong>$field:</strong> $error</p>";
        }
        echo '<a href="formulario.php">Volver al formulario</a>';
    }
}
?>