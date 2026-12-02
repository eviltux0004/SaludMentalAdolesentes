<?php
/**
 * Sirve para mostrar la informacion del programa de salud mental y registrar participantes voluntarios en la base de datos.
 *
 * @author David Lorenzo Vazquez
 * @author Ozem Ezbai Juarez Perez
 * @author Ailin Alejandra Hernandez Pacheco
 * @author Alexander Pablo Sanches
 *
 * @param mysqli $ConexionBaseDatos Conexion activa a la base de datos
 * @param string $NombreParticipante Nombre completo del participante
 * @param string $CorreoGmail Correo electronico del participante
 * @param int $EdadParticipante Edad del participante
 * @param string $ResultadoRegistro Arreglo con el mensaje y tipo de alerta
 */

// Registra un participante si todos los datos son validos
function registrarParticipante(
    mysqli $ConexionBaseDatos,
    string $NombreParticipante,
    string $CorreoGmail,
    string $SexoParticipante,
    int $EdadParticipante,
    string $GrupoEscolar,
    string $EspecialidadEscolar
): array {
    // Revisa que ningun campo quede vacio ni la edad sea menor o igual a cero
    if (
        $NombreParticipante === ""
        || $CorreoGmail === ""
        || $SexoParticipante === ""
        || $EdadParticipante <= 0
        || $GrupoEscolar === ""
        || $EspecialidadEscolar === ""
    ) {
        return [
            "mensaje" => "Por favor completa todos los campos del formulario si deseas registrarte.",
            "tipo" => "error"
        ];
    }

    try {
        // Prepara y ejecuta la insercion en la tabla de registros
        $ConsultaSQL = $ConexionBaseDatos->prepare(
            "INSERT INTO registros_estudio (nombre, gmail, sexo, edad, grupo, especialidad) VALUES (?, ?, ?, ?, ?, ?)"
        );
        $ConsultaSQL->bind_param(
            "sssiss",
            $NombreParticipante,
            $CorreoGmail,
            $SexoParticipante,
            $EdadParticipante,
            $GrupoEscolar,
            $EspecialidadEscolar
        );
        $ConsultaSQL->execute();
        $ConsultaSQL->close();

        return [
            "mensaje" => "¡Gracias por participar! Tu registro voluntario se guardó en la base de datos.",
            "tipo" => "exito"
        ];
    } catch (mysqli_sql_exception $ErrorBaseDatos) {
        return [
            "mensaje" => "No se pudo guardar el registro: " . $ErrorBaseDatos->getMessage(),
            "tipo" => "error"
        ];
    }
}

$MensajeRegistro = "";
$TipoMensaje = "";

// Procesa el formulario al enviarse por POST

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["enviar_registro"])) {
    require_once __DIR__ . "/conexion.php";

    $ResultadoRegistro = registrarParticipante(
        $ConexionBaseDatos,
        trim($_POST["nombre"] ?? ""),
        trim($_POST["gmail"] ?? ""),
        trim($_POST["sexo"] ?? ""),
        (int) trim($_POST["edad"] ?? "0"),
        trim($_POST["grupo"] ?? ""),
        trim($_POST["especialidad"] ?? "")
    );

    $MensajeRegistro = $ResultadoRegistro["mensaje"];
    $TipoMensaje = $ResultadoRegistro["tipo"];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acerca de - Salud Mental en Adolescentes</title>
    <link rel="stylesheet" href="styles.css?v=7">
</head>
<body>

    <header class="navbar">
        <div class="logo-container">
            <img src="logo.png" alt="Logo" class="logo">
        </div>
        <h1 class="site-title">Salud Mental en Adolescentes</h1>
        <nav class="nav-links">
            <a href="index.php">Inicio</a>
            <a href="buscador.php">Buscador</a>
            <a href="acerca.php" class="active">Acerca de</a>
        </nav>
    </header>

    <main class="acerca-container">

        <section class="card-box acerca-hero">
            <span class="etiqueta-destacada">Sobre el Proyecto</span>
            <h2>Acerca del Programa</h2>
            <p class="parrafo-extenso">
                Plataforma dedicada a la concientización y apoyo emocional estudiantil, diseñada para brindar orientación accesible, estrategias prácticas según el estado de ánimo y contactos de ayuda reales para adolescentes.
            </p>
            <div class="acerca-acciones">
                <a href="buscador.php" class="btn-principal">Ir al Buscador →</a>
                <a href="index.php" class="btn-secundario-link">Regresar al Inicio</a>
            </div>
        </section>

        <section class="card-box">
            <h2>Objetivo y Enfoque</h2>
            <div class="pilares-grid">
                <div class="pilar-item">
                    <strong>Prevención y Orientación</strong>
                    <p>Acercar información clara y confiable sobre salud mental, manejo emocional y bienestar cotidiano a jóvenes estudiantes.</p>
                </div>
                <div class="pilar-item">
                    <strong>Apoyo Oportuno</strong>
                    <p>Facilitar el acceso rápido a líneas de atención gratuita y profesional cuando una situación supera lo cotidiano.</p>
                </div>
            </div>
        </section>

        <section class="card-box">
            <h2>Autores</h2>
            <ul class="lista-autores">
                <li>David Lorenzo Vásquez</li>
                <li>Ailin Alejandra Hernández Pacheco</li>
                <li>Ozem Ezbai Juárez Pérez</li>
                <li>Alexander Pablo Sánchez</li>
            </ul>
        </section>

        <section class="card-box registro-box" id="registro">
            <span class="etiqueta-destacada">Participación Opcional</span>
            <h2>Registro para el Estudio de la Aplicación</h2>
            <p class="texto-base">
                Si gustas apoyar el desarrollo y estudio de esta aplicación, puedes dejar tus datos de forma voluntaria. Esta información nos ayuda a conocer mejor a quienes prueban la plataforma.
            </p>

            <?php if ($MensajeRegistro !== ""): ?>
                <div class="alerta-registro <?php echo $TipoMensaje === 'exito' ? 'alerta-exito' : 'alerta-error'; ?>">
                    <?php echo htmlspecialchars($MensajeRegistro, ENT_QUOTES, "UTF-8"); ?>
                </div>
            <?php endif; ?>

            <form action="acerca.php#registro" method="POST" class="form-registro">
                <div class="form-grid">
                    <div class="campo-form">
                        <label for="nombre">Nombre completo</label>
                        <input type="text" id="nombre" name="nombre" placeholder="Ej. Ana López" required>
                    </div>

                    <div class="campo-form">
                        <label for="gmail">Correo Gmail</label>
                        <input type="email" id="gmail" name="gmail" placeholder="ejemplo@gmail.com" required>
                    </div>

                    <div class="campo-form">
                        <label for="sexo">Sexo</label>
                        <select id="sexo" name="sexo" required>
                            <option value="">Selecciona una opción</option>
                            <option value="Masculino">Masculino</option>
                            <option value="Femenino">Femenino</option>
                            <option value="Prefiero no decir">Prefiero no decir</option>
                        </select>
                    </div>

                    <div class="campo-form">
                        <label for="edad">Edad</label>
                        <input type="number" id="edad" name="edad" min="10" max="99" placeholder="Ej. 17" required>
                    </div>

                    <div class="campo-form">
                        <label for="grupo">Grupo</label>
                        <input type="text" id="grupo" name="grupo" placeholder="Ej. 502" required>
                    </div>

                    <div class="campo-form">
                        <label for="especialidad">Especialidad</label>
                        <input type="text" id="especialidad" name="especialidad" placeholder="Ej. Programación" required>
                    </div>
                </div>

                <div class="acerca-acciones">
                    <button type="submit" name="enviar_registro" class="btn-principal">Registrarme para el estudio</button>
                </div>
            </form>
        </section>

    </main>

    <footer class="footer-ayuda">
        <div class="footer-contenido">
            <div class="footer-col">
                <h3>Líneas de Ayuda y Emergencia Psicológica</h3>
                <ul>
                    <li><strong>Línea de la Vida (México):</strong> 800 911 2000 — Atención gratuita y confidencial las 24 horas.</li>
                    <li><strong>SAPTEL:</strong> 55 5259 8121 — Apoyo psicológico a distancia todo el año.</li>
                    <li><strong>Emergencias:</strong> 911 — Atención inmediata ante situaciones de riesgo.</li>
                    <li><strong>Línea UNAM de Ayuda Psicológica:</strong> 55 5025 0855 — Orientación psicológica.</li>
                </ul>
            </div>
            <div class="footer-col">
                <h3>Acompañamiento Estudiantil</h3>
                <p>Cuidar tu salud mental es parte fundamental de tu formación. Si necesitas orientación, acércate a un profesional o a estas líneas de apoyo.</p>
            </div>
        </div>
    </footer>

</body>
</html>