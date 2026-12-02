# SALUD MENTAL EN ADOLESCENTES

## PLATAFORMA WEB DE ORIENTACIÓN EMOCIONAL, BUSCADOR DE CONSEJOS Y REGISTRO VOLUNTARIO

### HECHO POR: DAVID LORENZO VAZQUEZ, OZEM EZBAI JUAREZ PEREZ, AILIN ALEJANDRA HERNANDEZ PACHECO Y ALEXANDER PABLO SANCHES

*SALUD MENTAL EN ADOLESENTES* [video de salud mental](https://www.youtube.com/watch?v=rDxor1VudmM)

![Salud Mental en Adolescentes](https://www.coastalkids.com/assets/media/3491/conversions/Adolescent-Mental-Health-Body-1-desktop_1280.jpg)

### Funcionalidades principales:

- Secciones informativas sobre bienestar emocional, hábitos saludables, señales de alerta y líneas de ayuda psicológica
- Buscador interactivo de emociones  con consejos prácticos y enlaces de consulta cargados dinámicamente desde JavaScript
- Formulario opcional de registro para el estudio de la aplicación con validación de campos e inserción en MySQL 

### Flujo de uso del sistema:

1. Explorar la información general, los hábitos de cuidado y las señales cotidianas en la página principal o consultar consejos por estado de ánimo en el buscador.
2. Seleccionar una emoción en la tabla interactiva para mostrar tarjetas con recomendaciones prácticas y regresar a la vista general cuando se desee.
3. Completar el formulario voluntario en la sección de registro para validar los datos y guardar el participante en la base de datos.

> Esta aplicación web fue desarrollada para acercar orientación sobre salud mental, estrategias según el estado de ánimo y líneas de apoyo a estudiantes 

## Estructura del proyecto y comandos Git

- `index.php` — Vista principal con orientación sobre salud mental, video informativo, pilares de cuidado, señales cotidianas y líneas de ayuda.
- `buscador.php` — Buscador interactivo de emociones con tabla de estados de ánimo, contenedor dinámico de consejos y líneas de apoyo.
- `acerca.php` — Información del proyecto, autores, líneas de emergencia y formulario de registro voluntario (`registrarParticipante`).
- `conexion.php` — Establece y configura la conexión a la base de datos mediante `mysqli` (`$ConexionBaseDatos`) en `utf8mb4`.
- `script.js` — Catálogo de consejos por emoción (`DatosEmociones`) y manipulación del DOM para mostrar u ocultar tarjetas.
- `styles.css` — Hoja de estilos principal con diseño adaptable y reglas responsivas.

## Fragmento de un código 

```bash
<?php
/**
 * Sirve para mostrar la informacion del programa de salud mental y registrar participantes voluntarios en la base de datos.
 *
 * @author David Lorenzo Vazquez
 * @author Ozem Ezbai Juarez Perez
 * @author Ailin Alejandra Hernandez Pacheco
 * @author Alexander Pablo Sanches
 *
 * @var mysqli $ConexionBaseDatos Conexion activa a la base de datos
 * @var string $NombreParticipante Nombre completo del participante
 * @var string $CorreoGmail Correo electronico del participante
 * @var int $EdadParticipante Edad del participante
 * @var array $ResultadoRegistro Arreglo con el mensaje y tipo de alerta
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
        || $EdadParticipante <= 0 \vert{}\vert{}$GrupoEscolar === ""
        || $EspecialidadEscolar === ""
    ) {
        return [
            "mensaje" => "Por favor completa todos los campos del formulario si deseas registrarte.",
            "tipo" => "error"
        ];
    }

    try {
        // Prepara y ejecuta la insercion en la tabla de registros
        $ConsultaSQL =$ConexionBaseDatos->prepare(
            "INSERT INTO registros_estudio (nombre, gmail, sexo, edad, grupo, especialidad) VALUES (?, ?, ?, ?, ?, ?)"
        );
        $ConsultaSQL->bind_param(
            "sssiss",
            $NombreParticipante,$CorreoGmail,
            $SexoParticipante,$EdadParticipante,
            $GrupoEscolar,$EspecialidadEscolar
        );
        $ConsultaSQL->execute();$ConsultaSQL->close();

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
```
