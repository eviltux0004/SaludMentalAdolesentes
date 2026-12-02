
<?php
/**
 * Sirve para establecer y configurar la conexion con la base de datos MySQL usando mysqli.
 *
 * @author David Lorenzo Vazquez
 * @author Ozem Ezbai Juarez Perez
 * @author Ailin Alejandra Hernandez Pacheco
 * @author Alexander Pablo Sanches
 *
 * @param string $ServidorBaseDatos Servidor donde se aloja la base de datos
 * @param string $UsuarioBaseDatos Usuario de acceso a MySQL
 * @param string $ContrasenaBaseDatos Contrasena del usuario de MySQL
 * @param string $NombreBaseDatos Nombre de la base de datos a utilizar
 * @param mysqli $ConexionBaseDatos Objeto de conexion activa en utf8mb4
 */

// Crea y configura la conexion con la base de datos
function conectarBaseDatos(
    string $ServidorBaseDatos = "fdb1029.awardspace.net",
    string $UsuarioBaseDatos = "4794857_pruebadb",
    string $ContrasenaBaseDatos = "Imtuxkart10",
    string $NombreBaseDatos = "4794857_pruebadb"
): mysqli {
    // Activa el reporte estricto de errores en mysqli
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

    try {
        // Abre la conexion y configura el juego de caracteres utf8mb4
        $ConexionBaseDatos = new mysqli(
            $ServidorBaseDatos,
            $UsuarioBaseDatos,
            $ContrasenaBaseDatos,
            $NombreBaseDatos
        );
        $ConexionBaseDatos->set_charset("utf8mb4");

        return $ConexionBaseDatos;
    } catch (mysqli_sql_exception $ErrorConexion) {
        die("Error de conexión con la base de datos: " . $ErrorConexion->getMessage());
    }
}

// Inicializa la conexion principal del sistema
$ConexionBaseDatos = conectarBaseDatos();