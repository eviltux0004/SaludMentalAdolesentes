<?php
/**
 * hoja  mostrar el buscador interactivo de emociones y obtener consejos segun la emocion elegida.
 *
 * @author David Lorenzo Vazquez
 * @author Ozem Ezbai Juarez Perez
 * @author Ailin Alejandra Hernandez Pacheco
 * @author Alexander Pablo Sanches
 *
 * @param string $ClaveEmocion Clave de la emocion seleccionada
 * @param array $CatalogoEmociones Arreglo con la informacion de las emociones
 */

// Busca y devuelve los datos de la emocion segun su clave
function obtenerEmocionPorClave(string $ClaveEmocion, array $CatalogoEmociones): ?array
{
    return $CatalogoEmociones[$ClaveEmocion] ?? null;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buscador - Salud Mental en Adolescentes</title>
    <link rel="stylesheet" href="styles.css?v=8">
</head>
<body>

    <header class="navbar">
        <div class="logo-container">
            <img src="logo.png" alt="Logo" class="logo">
        </div>
        <h1 class="site-title">Salud Mental en Adolescentes</h1>
        <nav class="nav-links">
            <a href="index.php">Inicio</a>
            <a href="buscador.php" class="active">Buscador</a>
            <a href="acerca.php">Acerca de</a>
        </nav>
    </header>

    <main class="buscador-layout">
        <div class="columna-principal">

            <section class="card-box">
                <h2>¿Cómo te sientes hoy?</h2>
                <div class="tabla-wrapper">
                    <table class="tabla-emociones">
                        <tbody>
                            <tr>
                                <td>
                                    <button type="button" class="btn-emocion" data-emocion="bien">
                                        <span class="emoji">👍</span>
                                        <span>Bien</span>
                                    </button>
                                </td>
                                <td>
                                    <button type="button" class="btn-emocion" data-emocion="genial">
                                        <span class="emoji">🤩</span>
                                        <span>Genial</span>
                                    </button>
                                </td>
                                <td>
                                    <button type="button" class="btn-emocion" data-emocion="enojado">
                                        <span class="emoji">😡</span>
                                        <span>Enojado</span>
                                    </button>
                                </td>
                                <td>
                                    <button type="button" class="btn-emocion" data-emocion="al100">
                                        <span class="emoji">💯</span>
                                        <span>Al 100</span>
                                    </button>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <button type="button" class="btn-emocion" data-emocion="ansioso">
                                        <span class="emoji">😰</span>
                                        <span>Ansioso</span>
                                    </button>
                                </td>
                                <td>
                                    <button type="button" class="btn-emocion" data-emocion="triste">
                                        <span class="emoji">😭</span>
                                        <span>Triste</span>
                                    </button>
                                </td>
                                <td>
                                    <button type="button" class="btn-emocion" data-emocion="apoyo">
                                        <span class="emoji">🙌</span>
                                        <span>Necesito Apoyo</span>
                                    </button>
                                </td>
                                <td>
                                    <button type="button" class="btn-emocion" data-emocion="decaido">
                                        <span class="emoji">😟</span>
                                        <span>Decaído</span>
                                    </button>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <button type="button" class="btn-emocion" data-emocion="estresado">
                                        <span class="emoji">🤯</span>
                                        <span>Estresado</span>
                                    </button>
                                </td>
                                <td>
                                    <button type="button" class="btn-emocion" data-emocion="agradecido">
                                        <span class="emoji">🙏</span>
                                        <span>Agradecido</span>
                                    </button>
                                </td>
                                <td>
                                    <button type="button" class="btn-emocion" data-emocion="confundido">
                                        <span class="emoji">🤔</span>
                                        <span>Confundido</span>
                                    </button>
                                </td>
                                <td>
                                    <button type="button" class="btn-emocion" data-emocion="cansado">
                                        <span class="emoji">🥱</span>
                                        <span>Cansado</span>
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>

            <!-- Muestra informacion general o los consejos segun el boton presionado -->
            <section class="card-box" id="contenedor-dinamico">
                <div id="info-inicial">
                    <h2>¿Qué es la Salud Mental y por qué es importante?</h2>
                    <p class="texto-base">
                        La salud mental abarca nuestro bienestar emocional, psicológico y social. Influye en cómo pensamos, sentimos y actuamos ante los retos cotidianos, además de ayudar a regular el estrés, relacionarnos sanamente con los demás y tomar decisiones en la adolescencia.
                    </p>
                    <div class="pilares-grid">
                        <div class="pilar-item">
                            <strong>Equilibrio Emocional</strong>
                            <p>Reconocer tus emociones a tiempo te permite responder con calma en lugar de actuar por impulso.</p>
                        </div>
                        <div class="pilar-item">
                            <strong>Crecimiento Personal</strong>
                            <p>Cuidar tu mente fortalece tu concentración, tu motivación y tu capacidad para superar obstáculos.</p>
                        </div>
                    </div>
                    <p class="indicacion-click">👆 Haz clic en cualquier emoción de la tabla para ver rectángulos con consejos prácticos.</p>
                </div>

                <div id="resultados-emocion" style="display: none;">
                    <div class="cabecera-resultados">
                        <h2 id="titulo-emocion">Consejos para tu emoción</h2>
                        <button type="button" id="btn-reset" class="btn-secundario">Ver info general</button>
                    </div>
                    <div id="lista-rectangulos" class="rectangulos-container"></div>
                </div>
            </section>

        </div>
    </main>

    <footer class="footer-ayuda">
        <div class="footer-contenido">
            <div class="footer-col">
                <h3>Líneas de Ayuda y Emergencia Psicológica</h3>
                <ul>
                    <li><strong>Línea de la Vida (México):</strong> 800 911 2000 (Atención 24/7, gratuita)</li>
                    <li><strong>SAPTEL:</strong> 55 5259 8121 (Apoyo psicológico y orientación)</li>
                    <li><strong>Emergencias:</strong> 911 (Atención inmediata nacional)</li>
                    <li><strong>Línea UNAM de Ayuda Psicológica:</strong> 55 5025 0855</li>
                </ul>
            </div>
            <div class="footer-col">
                <h3>Acompañamiento Juvenil</h3>
                <p>Hablar con un profesional, orientador escolar o persona de confianza es una forma valiente de cuidar tu bienestar.</p>
            </div>
        </div>
    </footer>

    <script src="script.js?v=8"></script>
</body>
</html>