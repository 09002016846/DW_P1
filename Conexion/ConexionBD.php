<?php
header('Content-Type: application/json');

$db_path = __DIR__ . '/../BaseDatos/DWP1_RESIDENCIAL.DB';

try {
    $pdo = new PDO('sqlite:' . $db_path);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

    // Traer todos los eventos del calendario
    $stmt = $pdo->query("SELECT Fecha, Titulo FROM Calendario ORDER BY Fecha ASC");
    $calendario = $stmt->fetchAll();

    //var_dump($calendario);
    $events = [];
    $hoy = date('Y-m-d');

    foreach ($calendario as $evento) {
        $fechaEvento = $evento['Fecha'];
        $color = '#28a745'; // Verde por defecto (futuro)

        if ($fechaEvento < $hoy) {
            $color = '#dc3545'; // Rojo si ya pasó
        } elseif ($fechaEvento === $hoy) {
            $color = '#ffc107'; // Amarillo si es hoy
        }

        $events[] = [
            'title' => $evento['Titulo'],
            'start' => $fechaEvento,
            //'description' => $evento['Nota'] ?? '',
            'backgroundColor' => $color,
            'borderColor' => $color
        ];
    }

    echo json_encode($events, JSON_UNESCAPED_UNICODE);

} catch (PDOException $e) {
    echo json_encode(['error' => 'Error de conexión a la base de datos: ' . $e->getMessage()]);
}
?>
