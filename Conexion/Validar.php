<?php
// Conexion/verificar_usuario.php
// Simple: recibe POST, verifica en SQLite, guarda datos en sesión y redirige

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo "ERROR: Método no permitido";
    exit;
}

// Leer POST de forma simple
$dpi        = isset($_POST['dpi']) ? $_POST['dpi'] : '';
$casa       = isset($_POST['casa']) ? $_POST['casa'] : '';
$nombre     = isset($_POST['nombre']) ? $_POST['nombre'] : '';
$apellido   = isset($_POST['apellido']) ? $_POST['apellido'] : '';
$nacimiento = isset($_POST['nacimiento']) ? $_POST['nacimiento'] : '';

// Validar campos simples
if ($dpi == '' || $casa == '' || $nombre == '' || $apellido == '' || $nacimiento == '') {
    // Puedes redirigir al formulario con un mensaje simple
    header('Location: ../crear_reserva.php?status=faltan_campos');
    exit;
}

// Iniciar sesión (antes de cualquier header/echo)
session_start();

// Ruta a la base de datos SQLite (ajusta si tu estructura es distinta)
$db_path = __DIR__ . '/../BaseDatos/DWP1_RESIDENCIAL.DB';

try {
    $pdo = new PDO('sqlite:' . $db_path);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Seleccionamos ID y nombres para guardar en sesión si existe
    $sql = "SELECT IdInquilino, PrimerNombre, NumeroCasa
            FROM Inquilino
            WHERE DPI = :dpi
              AND NumeroCasa = :casa
              AND PrimerNombre = :nombre
              AND PrimerApellido = :apellido
              AND FechaNacimiento = :nacimiento
            LIMIT 1";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':dpi' => $dpi,
        ':casa' => $casa,
        ':nombre' => $nombre,
        ':apellido' => $apellido,
        ':nacimiento' => $nacimiento
    ]);

    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($row) {
        // Guardar en sesión datos simples
        $_SESSION['IdInquilino'] = $row['IdInquilino'];
        $_SESSION['Nombre'] = $row['PrimerNombre'];
        $_SESSION['Casa'] = $row['NumeroCasa'];

        // Redirigir a la página donde podrá ver sus pagos
        header('Location: /../Cliente/Pago.php');
        exit;
    } else {
        // No existe, redirigir al formulario con indicador
        header('Location: ../VerificarDatos.php?status=no_existe');
        exit;
    }

} catch (PDOException $e) {
    exit;
}
