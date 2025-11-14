<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario iTECH</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;
            background: linear-gradient(135deg, #a4e2b1ff 0%, #999972ff 100%);
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            overflow: hidden;
        }

        .header {
            background: linear-gradient(45deg, #b9c2cbff, #717274ff);
            color: white;
            padding: 30px;
            text-align: center;
        }

        .header h1 {
            font-size: 2.5em;
            margin-bottom: 10px;
        }

        .header p {
            font-size: 1.1em;
            opacity: 0.9;
        }

        .form-container {
            padding: 40px;
        }

        .form-group {
            margin-bottom: 25px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #2c3e50;
        }

        input[type="text"],
        input[type="number"],
        input[type="date"],
        select,
        textarea {
            width: 100%;
            padding: 12px;
            border: 2px solid #bdc3c7;
            border-radius: 8px;
            font-size: 16px;
            transition: border-color 0.3s ease;
            font-family: Arial, sans-serif;
        }

        input[type="text"]:focus,
        input[type="number"]:focus,
        input[type="date"]:focus,
        select:focus,
        textarea:focus {
            border-color: #3498db;
            outline: none;
            box-shadow: 0 0 5px rgba(52, 152, 219, 0.5);
        }

        textarea {
            resize: vertical;
            min-height: 100px;
        }

        .checkbox-group {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 10px;
            margin-top: 10px;
        }

        .checkbox-item {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .checkbox-item input[type="checkbox"] {
            transform: scale(1.2);
        }

        .btn-submit {
            background: linear-gradient(45deg, #e74c3c, #c0392b);
            color: white;
            padding: 15px 40px;
            border: none;
            border-radius: 8px;
            font-size: 18px;
            font-weight: bold;
            cursor: pointer;
            transition: transform 0.3s ease;
            display: block;
            margin: 30px auto 0;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        .footer {
            background: #2c3e50;
            color: white;
            text-align: center;
            padding: 20px;
            margin-top: 30px;
        }

        .required {
            color: #e74c3c;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        @media (max-width: 768px) {
            .form-row {
                grid-template-columns: 1fr;
            }
            
            .checkbox-group {
                grid-template-columns: 1fr;
            }
        }

        .error-message {
            background: #e74c3c;
            color: white;
            padding: 15px;
            margin: 20px 0;
            border-radius: 5px;
            border-left: 5px solid #c0392b;
        }

        .error-message h3 {
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>iTECH Formulario de Registro</h1>
            <p>Únete a nuestra comunidad tecnológica</p>
        </div>

        <div class="form-container">
            <!-- Mostrar errores si existen -->
            <?php
            session_start();
            if (isset($_SESSION['errors']) && !empty($_SESSION['errors'])) {
                echo '<div class="error-message">';
                echo '<h3>Errores encontrados:</h3>';
                foreach ($_SESSION['errors'] as $error) {
                    echo "<p>• $error</p>";
                }
                echo '</div>';
                unset($_SESSION['errors']);
            }
            ?>

            <form action="procesar_formulario.php" method="POST">
                <!-- Fila 1: Nombre y Apellido -->
                <div class="form-row">
                    <div class="form-group">
                        <label for="nombre">Nombre <span class="required">*</span></label>
                        <input type="text" id="nombre" name="nombre" required 
                               value="<?php echo isset($_SESSION['old_data']['nombre']) ? htmlspecialchars($_SESSION['old_data']['nombre']) : ''; ?>">
                    </div>
                    <div class="form-group">
                        <label for="apellido">Apellido <span class="required">*</span></label>
                        <input type="text" id="apellido" name="apellido" required
                               value="<?php echo isset($_SESSION['old_data']['apellido']) ? htmlspecialchars($_SESSION['old_data']['apellido']) : ''; ?>">
                    </div>
                </div>

                <!-- Fila 2: Edad y Sexo -->
                <div class="form-row">
                    <div class="form-group">
                        <label for="edad">Edad <span class="required">*</span></label>
                        <input type="number" id="edad" name="edad" min="1" max="120" required
                               value="<?php echo isset($_SESSION['old_data']['edad']) ? htmlspecialchars($_SESSION['old_data']['edad']) : ''; ?>">
                    </div>
                    <div class="form-group">
                        <label for="sexo">Sexo <span class="required">*</span></label>
                        <select id="sexo" name="sexo" required>
                            <option value="">Seleccionar...</option>
                            <option value="masculino" <?php echo (isset($_SESSION['old_data']['sexo']) && $_SESSION['old_data']['sexo'] == 'masculino') ? 'selected' : ''; ?>>Masculino</option>
                            <option value="femenino" <?php echo (isset($_SESSION['old_data']['sexo']) && $_SESSION['old_data']['sexo'] == 'femenino') ? 'selected' : ''; ?>>Femenino</option>
                            <option value="otro" <?php echo (isset($_SESSION['old_data']['sexo']) && $_SESSION['old_data']['sexo'] == 'otro') ? 'selected' : ''; ?>>Otro</option>
                            <option value="prefiero_no_decir" <?php echo (isset($_SESSION['old_data']['sexo']) && $_SESSION['old_data']['sexo'] == 'prefiero_no_decir') ? 'selected' : ''; ?>>Prefiero no decir</option>
                        </select>
                    </div>
                </div>

                <!-- Fila 3: País y Nacionalidad -->
                <div class="form-row">
                    <div class="form-group">
                        <label for="pais">País de Residencia <span class="required">*</span></label>
                        <select id="pais" name="pais" required>
                            <option value="">Seleccionar país...</option>
                            <option value="Argentina" <?php echo (isset($_SESSION['old_data']['pais']) && $_SESSION['old_data']['pais'] == 'Argentina') ? 'selected' : ''; ?>>Argentina</option>
                            <option value="Brasil" <?php echo (isset($_SESSION['old_data']['pais']) && $_SESSION['old_data']['pais'] == 'Brasil') ? 'selected' : ''; ?>>Brasil</option>
                            <option value="Chile" <?php echo (isset($_SESSION['old_data']['pais']) && $_SESSION['old_data']['pais'] == 'Chile') ? 'selected' : ''; ?>>Chile</option>
                            <option value="Colombia" <?php echo (isset($_SESSION['old_data']['pais']) && $_SESSION['old_data']['pais'] == 'Colombia') ? 'selected' : ''; ?>>Colombia</option>
                            <option value="México" <?php echo (isset($_SESSION['old_data']['pais']) && $_SESSION['old_data']['pais'] == 'México') ? 'selected' : ''; ?>>México</option>
                            <option value="Perú" <?php echo (isset($_SESSION['old_data']['pais']) && $_SESSION['old_data']['pais'] == 'Perú') ? 'selected' : ''; ?>>Perú</option>
                            <option value="España" <?php echo (isset($_SESSION['old_data']['pais']) && $_SESSION['old_data']['pais'] == 'España') ? 'selected' : ''; ?>>España</option>
                            <option value="Estados Unidos" <?php echo (isset($_SESSION['old_data']['pais']) && $_SESSION['old_data']['pais'] == 'Estados Unidos') ? 'selected' : ''; ?>>Estados Unidos</option>
                            <option value="Otro" <?php echo (isset($_SESSION['old_data']['pais']) && $_SESSION['old_data']['pais'] == 'Otro') ? 'selected' : ''; ?>>Otro</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="nacionalidad">Nacionalidad <span class="required">*</span></label>
                        <select id="nacionalidad" name="nacionalidad" required>
                            <option value="">Seleccionar nacionalidad...</option>
                            <option value="Argentina" <?php echo (isset($_SESSION['old_data']['nacionalidad']) && $_SESSION['old_data']['nacionalidad'] == 'Argentina') ? 'selected' : ''; ?>>Argentina</option>
                            <option value="Brasil" <?php echo (isset($_SESSION['old_data']['nacionalidad']) && $_SESSION['old_data']['nacionalidad'] == 'Brasil') ? 'selected' : ''; ?>>Brasil</option>
                            <option value="Chile" <?php echo (isset($_SESSION['old_data']['nacionalidad']) && $_SESSION['old_data']['nacionalidad'] == 'Chile') ? 'selected' : ''; ?>>Chile</option>
                            <option value="Colombia" <?php echo (isset($_SESSION['old_data']['nacionalidad']) && $_SESSION['old_data']['nacionalidad'] == 'Colombia') ? 'selected' : ''; ?>>Colombia</option>
                            <option value="Mexicana" <?php echo (isset($_SESSION['old_data']['nacionalidad']) && $_SESSION['old_data']['nacionalidad'] == 'Mexicana') ? 'selected' : ''; ?>>Mexicana</option>
                            <option value="Peruana" <?php echo (isset($_SESSION['old_data']['nacionalidad']) && $_SESSION['old_data']['nacionalidad'] == 'Peruana') ? 'selected' : ''; ?>>Peruana</option>
                            <option value="Española" <?php echo (isset($_SESSION['old_data']['nacionalidad']) && $_SESSION['old_data']['nacionalidad'] == 'Española') ? 'selected' : ''; ?>>Española</option>
                            <option value="Estadounidense" <?php echo (isset($_SESSION['old_data']['nacionalidad']) && $_SESSION['old_data']['nacionalidad'] == 'Estadounidense') ? 'selected' : ''; ?>>Estadounidense</option>
                            <option value="Otra" <?php echo (isset($_SESSION['old_data']['nacionalidad']) && $_SESSION['old_data']['nacionalidad'] == 'Otra') ? 'selected' : ''; ?>>Otra</option>
                        </select>
                    </div>
                </div>

                <!-- Temas Tecnológicos -->
                <div class="form-group">
                    <label>Temas Tecnológicos de Interés <span class="required">*</span></label>
                    <div class="checkbox-group">
                        <?php
                        $temas = [
                            'c' => 'Lenguaje C',
                            'html' => 'Lenguaje HTML',
                            'robotica' => 'Robótica',
                            'ml' => 'Machine Learning',
                            'php' => 'Lenguaje PHP',
                            'js' => 'JavaScript'
                        ];
                        
                        $selectedTemas = isset($_SESSION['old_data']['temas']) ? $_SESSION['old_data']['temas'] : [];
                        
                        foreach ($temas as $key => $tema) {
                            $checked = in_array($tema, $selectedTemas) ? 'checked' : '';
                            echo "<div class='checkbox-item'>
                                    <input type='checkbox' id='$key' name='temas[]' value='$tema' $checked>
                                    <label for='$key'>$tema</label>
                                  </div>";
                        }
                        ?>
                    </div>
                </div>

                <!-- Observaciones-->
                <div class="form-group">
                    <label for="observaciones">Observaciones o Consulta sobre el evento</label>
                    <textarea id="observaciones" name="observaciones" rows="5" 
                              placeholder="Escribe tus comentarios, preguntas o sugerencias aquí..."><?php echo isset($_SESSION['old_data']['observaciones']) ? htmlspecialchars($_SESSION['old_data']['observaciones']) : ''; ?></textarea>
                </div>

                <!-- Fecha del formulario-->
                <div class="form-group">
                    <label for="fecha">Fecha del Formulario <span class="required">*</span></label>
                    <input type="date" id="fecha" name="fecha" required
                           value="<?php echo isset($_SESSION['old_data']['fecha']) ? htmlspecialchars($_SESSION['old_data']['fecha']) : date('Y-m-d'); ?>">
                </div>

                <button type="submit" class="btn-submit">Enviar Formulario</button>
            </form>
        </div>

        <div class="footer">
            <p>&copy; <?php echo date('Y'); ?> iTECH. All rights reserved.</p>
            <p>Contacto: info@itech.com | Tel: +1 234 567 8900</p>
        </div>
    </div>

    <script>
        // Validación básica del formulario
        document.querySelector('form').addEventListener('submit', function(e) {
            const checkboxes = document.querySelectorAll('input[name="temas[]"]:checked');
            if (checkboxes.length === 0) {
                e.preventDefault();
                alert('Por favor, selecciona al menos un tema tecnológico de interés.');
            }
        });

        // Limpiar datos de sesión al cargar la página
        window.addEventListener('load', function() {
            // Los datos se mantienen hasta que se procesen correctamente
        });
    </script>
    <?php
// Mostrar errores si existen
if (!empty($errors)) {
    echo '<div style="background: #e74c3c; color: white; padding: 15px; margin: 20px; border-radius: 5px;">';
    echo '<h3>Errores encontrados:</h3>';
    foreach ($errors as $error) {
        echo "<p>$error</p>";
    }
    echo '</div>';
}
?>
</body>
</html>
<?php
// Limpiar datos antiguos después de mostrarlos
if (isset($_SESSION['old_data'])) {
    unset($_SESSION['old_data']);
}
?>