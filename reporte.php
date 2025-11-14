<?php
require_once 'Database.php';

class Reporte {
    private $db;

    public function __construct() {
        $this->db = new Database();
        $this->db->getConnection();
    }

    public function generarReporte() {
        $query = "
            SELECT 
                i.id,
                i.nombre,
                i.apellido,
                i.edad,
                i.sexo,
                pr.nombre as pais_residencia,
                pn.nombre as nacionalidad,
                GROUP_CONCAT(ai.nombre SEPARATOR ', ') as temas_interes,
                i.observaciones,
                i.fecha_inscripcion
            FROM inscripciones i
            LEFT JOIN paises pr ON i.pais_residencia_id = pr.id
            LEFT JOIN paises pn ON i.nacionalidad_id = pn.id
            LEFT JOIN inscripcion_areas ia ON i.id = ia.inscripcion_id
            LEFT JOIN areas_interes ai ON ia.area_id = ai.id
            GROUP BY i.id
            ORDER BY i.fecha_inscripcion DESC
        ";

        return $this->db->select($query);
    }

    public function mostrarReporte() {
        $inscripciones = $this->generarReporte();
        
        echo '<!DOCTYPE html>
        <html lang="es">
        <head>
            <meta charset="UTF-8">
            <title>Reporte de Inscripciones</title>
            <style>
                body { font-family: Arial, sans-serif; margin: 20px; background: #f5f5f5; }
                .container { max-width: 1200px; margin: 0 auto; background: white; padding: 20px; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
                h1 { color: #2c3e50; text-align: center; margin-bottom: 30px; }
                table { width: 100%; border-collapse: collapse; margin-top: 20px; }
                th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
                th { background: #34495e; color: white; }
                tr:hover { background: #f9f9f9; }
                .total { margin-top: 20px; padding: 10px; background: #2ecc71; color: white; border-radius: 5px; }
                .btn { display: inline-block; padding: 10px 20px; background: #3498db; color: white; text-decoration: none; border-radius: 5px; margin: 10px 0; }
            </style>
        </head>
        <body>
            <div class="container">
                <h1>📊 Reporte de Inscripciones iTECH</h1>
                <a href="formulario.php" class="btn">➕ Nuevo Registro</a>';

        if (empty($inscripciones)) {
            echo '<p>No hay inscripciones registradas.</p>';
        } else {
            echo '<table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Apellido</th>
                            <th>Edad</th>
                            <th>Sexo</th>
                            <th>País Residencia</th>
                            <th>Nacionalidad</th>
                            <th>Temas de Interés</th>
                            <th>Observaciones</th>
                            <th>Fecha Inscripción</th>
                        </tr>
                    </thead>
                    <tbody>';

            foreach ($inscripciones as $inscripcion) {
                echo '<tr>
                        <td>' . htmlspecialchars($inscripcion['id']) . '</td>
                        <td>' . htmlspecialchars($inscripcion['nombre']) . '</td>
                        <td>' . htmlspecialchars($inscripcion['apellido']) . '</td>
                        <td>' . htmlspecialchars($inscripcion['edad']) . '</td>
                        <td>' . htmlspecialchars($inscripcion['sexo']) . '</td>
                        <td>' . htmlspecialchars($inscripcion['pais_residencia']) . '</td>
                        <td>' . htmlspecialchars($inscripcion['nacionalidad']) . '</td>
                        <td>' . htmlspecialchars($inscripcion['temas_interes']) . '</td>
                        <td>' . htmlspecialchars($inscripcion['observaciones']) . '</td>
                        <td>' . htmlspecialchars($inscripcion['fecha_inscripcion']) . '</td>
                      </tr>';
            }

            echo '</tbody></table>';
            echo '<div class="total">Total de inscripciones: ' . count($inscripciones) . '</div>';
        }

        echo '</div></body></html>';
    }
}

// Mostrar el reporte
$reporte = new Reporte();
$reporte->mostrarReporte();
?>