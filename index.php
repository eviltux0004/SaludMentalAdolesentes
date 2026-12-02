<?php
/**
 * Sirve para mostrar la pagina de inicio sobre salud mental en adolescentes, con orientacion, habitos, senales y lineas de ayuda.
 *
 * @author David Lorenzo Vazquez
 * @author Ozem Ezbai Juarez Perez
 * @author Ailin Alejandra Hernandez Pacheco
 * @author Alexander Pablo Sanches
 *
 * @param string $SeccionActual Nombre o titulo de la seccion actual
 * @param string $TituloSeccion Titulo limpio y formateado de la seccion
 */

// Limpia los espacios sobrantes del titulo de la seccion
function obtenerTituloSeccion(string $SeccionActual): string
{
    $TituloSeccion = trim($SeccionActual);

    return $TituloSeccion;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inicio - Salud Mental en Adolescentes</title>
    <link rel="stylesheet" href="styles.css?v=3">
</head>
<body>

    <header class="navbar">
        <div class="logo-container">
            <img src="logo.png" alt="Logo" class="logo">
        </div>
        <h1 class="site-title">Salud Mental en Adolescentes</h1>
        <nav class="nav-links">
            <a href="index.php" class="active">Inicio</a>
            <a href="buscador.php">Buscador</a>
            <a href="acerca.php">Acerca de</a>
        </nav>
    </header>

    <main class="index-container">

        <!-- Seccion principal de bienvenida y video orientativo -->
        <section class="card-box hero-index">
            <div class="hero-texto">
                <span class="etiqueta-destacada">Espacio de Bienestar</span>
                <h2>Comprender lo que sientes es el primer paso para estar bien</h2>
                <p>
                    Durante la adolescencia se viven cambios constantes en lo académico, en las amistades, en la familia y en la forma en que te ves a ti mismo. Este espacio está pensado para darte información clara, herramientas rápidas según tu estado de ánimo y contactos de ayuda reales cuando lo necesites.
                </p>
                <a href="buscador.php" class="btn-principal">Ir al Buscador de Emociones →</a>
            </div>
            <div class="hero-video">
                <div class="video-wrapper">
                    <iframe
                        src="https://www.youtube.com/embed/r9YsHnTxt6g"
                        title="Salud Mental en Adolescentes"
                        frameborder="0"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                        allowfullscreen
                    ></iframe>
                </div>
                <p class="video-pie">Video de orientación sobre bienestar emocional y salud mental.</p>
            </div>
        </section>

        <!-- Informacion general sobre salud mental y tres pilares de cuidado -->
        <section class="card-box">
            <h2>¿Qué significa tener buena salud mental?</h2>
            <p class="parrafo-extenso">
                Tener salud mental no significa estar feliz todo el tiempo ni no tener problemas. Significa contar con recursos internos y apoyos externos para afrontar las presiones cotidianas, reconocer lo que sientes, mantener relaciones sanas, aprender y tomar decisiones responsables.
            </p>
            <p class="parrafo-extenso">
                En esta etapa de la vida, las emociones pueden sentirse con mucha fuerza porque el cerebro está desarrollando conexiones clave para la regulación emocional y la planificación. Entender ese proceso te ayuda a no juzgarte tan duro y a buscar formas sanas de responder.
            </p>

            <div class="grid-tres-columnas">
                <div class="info-bloque">
                    <h3>🌱 Hábitos que suman</h3>
                    <p>Dormir horas suficientes, mover el cuerpo, tener pausas de estudio y hablar con personas de confianza sostiene el equilibrio emocional.</p>
                </div>
                <div class="info-bloque">
                    <h3>🥗 Alimentación y mente</h3>
                    <p>Comer a horas regulares, hidratarte bien y reducir el exceso de azúcar o bebidas estimulantes ayuda a mantener la energía y el ánimo más estables.</p>
                </div>
                <div class="info-bloque">
                    <h3>🤝 Pedir ayuda a tiempo</h3>
                    <p>Contar lo que te preocupa a un orientador, familiar o profesional no es señal de debilidad; es una forma concreta de cuidarte.</p>
                </div>
            </div>
        </section>

        <!-- Senales de alerta cotidianas -->
        <section class="card-box">
            <h2>Señales cotidianas a las que vale la pena poner atención</h2>
            <p class="parrafo-extenso">
                Todos pasamos por días pesados, pero cuando el malestar se vuelve constante o interfiere con tu vida diaria, es buena señal detenerse a revisar cómo estás:
            </p>
            <ul class="lista-senales">
                <li>Dificultad persistente para dormir o cansancio constante incluso después de descansar.</li>
                <li>Enojo frecuente, irritabilidad o ganas de aislarte de quienes te rodean.</li>
                <li>Pérdida de interés en actividades o metas que antes disfrutabas.</li>
                <li>Preocupación continua o sensación de estar sobrepasado por lo que ocurre a tu alrededor.</li>
            </ul>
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
                <h3>No tienes que resolverlo solo</h3>
                <p>Si tú o alguien que conoces necesita orientación o contención emocional, recurre a un adulto de confianza, a tu escuela o a estas líneas de apoyo.</p>
            </div>
        </div>
    </footer>

</body>
</html>