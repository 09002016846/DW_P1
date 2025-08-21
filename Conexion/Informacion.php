<?php

$members = [
    ['nombre' => 'Juan Pérez', 'rol' => 'Coordinador'],
    ['nombre' => 'María López', 'rol' => 'Administración'],
    ['nombre' => 'Carlos Gómez', 'rol' => 'Seguridad']
];

$residencial = [
    'nombre' => 'Residencial Los Olivos',
    'descripcion' => 'Un residencial tranquilo con amplias áreas verdes, vigilancia 24/7 y accesos controlados.',
    'ubicacion' => 'Km 12.5 Carretera Principal, Ciudad Ejemplo'
];

// Carpeta para las imágenes generales (inventada)
$images_folder = 'assets/uploads/images/';
$news_folder   = 'assets/uploads/news/';

// Imágenes del slider (ejemplos). En la BD guardarías URLs tipo "assets/uploads/images/foto1.jpg"
$images_folder = '../images/';

$imagen = [
    ['url' => $images_folder . 'residencial01.jpg', 'alt' => 'Fachada principal'],
    ['url' => $images_folder . 'residencial02.jpg', 'alt' => 'Área de recreo'],
    ['url' => $images_folder . 'residencial03.jpg', 'alt' => 'Acceso principal'],
    ['url' => $images_folder . 'residencial04.jpg', 'alt' => 'Área de recreo'],
    ['url' => $images_folder . 'residencial05.jpg', 'alt' => 'Acceso principal']
];

// Noticias (solo las 3 más recientes). En la BD guarda la URL de la imagen en la columna image_url.
/*
$news = [
    ['title' => 'Asamblea de vecinos', 'excerpt' => 'Se convoca asamblea para el día 20 de este mes.', 'image_url' => $news_folder . 'asamblea.jpg', 'created_at' => '2025-08-01'],
    ['title' => 'Mantenimiento de áreas verdes', 'excerpt' => 'Programa de riego y poda general.', 'image_url' => $news_folder . 'mantenimiento.jpg', 'created_at' => '2025-07-25'],
    ['title' => 'Instalación de cámaras', 'excerpt' => 'Nuevas cámaras instaladas en las entradas.', 'image_url' => $news_folder . 'camaras.jpg', 'created_at' => '2025-07-10']
];
*/
// Si usas BD, reemplaza los arreglos $members, $images y $news por las consultas a la BD que están comentadas arriba.
?>

<?php
// Ruta al archivo de la base de datos SQLite
// Puede ser absoluta o relativa. Ejemplo con carpeta "database" en el mismo nivel que este script:
$db_path = __DIR__ . '/../BaseDatos/DWP1_RESIDENCIAL.DB';

try {
    // Conexión PDO a SQLite
    $pdo = new PDO('sqlite:' . $db_path);

    // Opciones recomendadas
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); // Errores como excepciones
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC); // Fetch como arreglo asociativo

} catch (PDOException $e) {
    die("Error de conexión a la base de datos: " . $e->getMessage());
}

// Noticias: sólo 3 más recientes
$noticias = [];
try {
    $stmt = $pdo->query("SELECT Noticia, Fecha, Imagen, Descripcion
    FROM Noticias
    ORDER BY Fecha DESC
    LIMIT 3");
    $noticias = $stmt->fetchAll();

    //var_dump($noticias);

} catch (Exception $e) {
    $noticias = [];
}


?>

<!-- start page title -->
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Bienvenidos</h4>

            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="javascript: void(0);">Inicio</a></li>
                </ol>
            </div>

        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="container py-4">
                <div class="row mb-4">
                    <div class="col-12 d-flex justify-content-between align-items-center">
                        <h1 class="h3 mb-0">Información - <?php echo htmlspecialchars($residencial['nombre']); ?></h1>
                        <small class="text-muted">Última actualización: <?php echo date('Y-m-d'); ?></small>
                    </div>
                </div>

                <div class="row">
                    <div class="col-lg-8">
                        <div class="card mb-4">
                            <div class="card-body">
                                <h5 class="card-title">Descripción</h5>
                                <p class="card-text">Un <strong> residencial </strong> tranquilo con amplias áreas verdes, vigilancia 24/7 y accesos controlados.</p>

                                <h6>Ubicación</h6>
                                <p class="text-muted">Km 12.5 Carretera Principal, Ciudad de Guatemala</p>

                                <h6>Miembros del grupo</h6>
                                <ul class="member-list list-unstyled">
                                    <li><?php echo "Christian Sierra"; ?> — <small class="text-muted"><?php echo "0900221815"; ?></small></li>
                                </ul>

                            </div>
                        </div>

                        <!-- Slider de imágenes generales -->
                        <div class="card mb-4">
                            <div class="card-body">
                                <h5 class="card-title">Galería</h5>
                                <br>
                                <div class="swiper image-swiper">
                                    <br>
                                    <div class="swiper-wrapper">
                                        <?php foreach ($imagen as $img): ?>
                                            <div class="swiper-slide">
                                                <img src="<?php echo htmlspecialchars($img['url']); ?>" alt="<?php echo htmlspecialchars($img['alt']);?>">
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                    <!-- Pagination and navigation -->
                                    <div class="swiper-pagination"></div>
                                    <div class="swiper-button-next"></div>
                                    <div class="swiper-button-prev"></div>
                                </div>

                            </div>
                        </div>

                    </div>

                    <div class="col-lg-4">
                        <!-- Sección de videos e imágenes (puedes reemplazar con embed o enlaces reales) -->
                        <div class="card mb-4">
                            <div class="card-body">
                                <h5 class="card-title">Videos</h5>
                                <p class="small text-muted">Inserta aquí enlaces a YouTube o videos locales.</p>
                                <!-- Ejemplo embed -->
                                <div class="ratio ratio-16x9 mb-2">
                                    <iframe src="https://www.youtube.com/embed/dQw4w9WgXcQ" title="Video" allowfullscreen></iframe>
                                </div>
                            </div>
                        </div>

                        <!-- Slider de Noticias (solo 3 más recientes) -->
                        <div class="card mb-4">
                            <div class="card-body">
                                <h5 class="card-title">Noticias</h5>

                                <div class="swiper news-swiper">
                                    <div class="swiper-wrapper">
                                        <?php foreach ($noticias as $n): ?>
                                            <div class="swiper-slide">
                                                <div class="card news-card">
                                                    <div class="row g-0">
                                                        <div class="col-5">
                                                            <img src="<?php echo '../Noticias/' . htmlspecialchars($n['Imagen']); ?>"
                                                                class="img-fluid h-100"
                                                                style="object-fit:cover;"
                                                                alt="<?php echo htmlspecialchars($n['Noticia']); ?>">
                                                        </div>
                                                        <div class="col-7">
                                                            <div class="card-body py-2">
                                                                <h6 class="card-title mb-1">
                                                                    <?php echo htmlspecialchars($n['Noticia']); ?>
                                                                </h6>
                                                                <p class="card-text small text-muted mb-1">
                                                                    <?php echo htmlspecialchars($n['Descripcion'] ?? ''); ?>
                                                                </p>
                                                                <p class="card-text">
                                                                    <small class="text-muted">
                                                                        <?php echo htmlspecialchars($n['Fecha']); ?>
                                                                    </small>
                                                                </p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                    <div class="swiper-pagination"></div>
                                    <div class="swiper-button-next"></div>
                                    <div class="swiper-button-prev"></div>
                                </div>

                            </div>
                        </div>


                    </div>
                </div>
            </div>

        </div>
    </div><!--end col-->
</div><!--end row-->

<!-- JS: jQuery + Bootstrap + Swiper -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.js"></script>

<script>
    $(function() {
        // Slider de imágenes
        if (typeof Swiper !== 'undefined') {
            new Swiper('.image-swiper', {
                loop: true,
                slidesPerView: 1,
                spaceBetween: 12,
                autoplay: {
                    delay: 60000,
                    disableOnInteraction: false,
                },
                pagination: {
                    el: '.image-swiper .swiper-pagination',
                    clickable: true,
                },
                navigation: {
                    nextEl: '.image-swiper .swiper-button-next',
                    prevEl: '.image-swiper .swiper-button-prev',
                },
            });

            // Slider de noticias (muestra 1 por slide)
            new Swiper('.news-swiper', {
                loop: true,
                slidesPerView: 1,
                spaceBetween: 12,
                autoplay: {
                    delay: 60000, // 60 segundos según tu requerimiento
                    disableOnInteraction: false,
                },
                pagination: {
                    el: '.news-swiper .swiper-pagination',
                    clickable: true,
                },
                navigation: {
                    nextEl: '.news-swiper .swiper-button-next',
                    prevEl: '.news-swiper .swiper-button-prev',
                },
            });
        }
    });
</script>

</body>

</html>