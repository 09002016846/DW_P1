<?php
// pagos.php - Validación inicial de sesión

session_start();

// Verificar que las 3 variables de sesión existan y no estén vacías:
// $_SESSION['IdInquilino'], $_SESSION['Nombre'], $_SESSION['Casa']
if (
    !isset($_SESSION['IdInquilino']) || trim((string)$_SESSION['IdInquilino']) === '' ||
    !isset($_SESSION['Nombre'])     || trim((string)$_SESSION['Nombre']) === '' ||
    !isset($_SESSION['Casa'])       || trim((string)$_SESSION['Casa']) === ''
) {
    // Si no están, redirige a VerificarDatos.php
    header('Location: VerificarDatos.php');
    exit;
}

// Si llega hasta aquí, las variables de sesión existen y puedes continuar con la página de pagos.
// A partir de este punto colocarás el resto del código para mostrar los pagos.

// Mostrar valores de las variables de sesión
echo "IdInquilino: " . $_SESSION['IdInquilino'] . "<br>";
echo "Nombre: " . $_SESSION['Nombre'] . "<br>";
echo "Casa: " . $_SESSION['Casa'] . "<br>";