<?php
require_once __DIR__ . '/../src/vehicles.php';

$page = $_GET['page'] ?? 'dashboard';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $vehicle = registerVehicle($_POST);
}

?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php
    if ($page === 'queue') {
        echo "<title>Fila de Espera | ParkFlow</title>";
    } else {
        echo "<title>Dashboard | ParkFlow</title>";
    }
    ?>
    <link rel="icon" href="data:,">
    <link rel="stylesheet" href="assets/style.css">
</head>

<body>
    <a class="skip-link" href="#dashboard">Pular para o conteúdo</a>

    <aside class="sidebar">
        <div class="brand">
            <span class="brand-mark" aria-hidden="true">P</span>
            ParkFlow
        </div>

        <nav aria-label="Menu principal">
            <p class="menu-title">Menu principal</p>
            <!-- As outras áreas ainda não têm páginas de destino. -->
            <ul class="menu">
                <li>
                    <a class="menu-item" href="?page=dashboard"
                        <?php
                         if ($page === 'dashboard') {
                            echo 'aria-current="page"';
                         }

                        ?>
                        >
                        <span class="icon icon-grid" aria-hidden="true"></span>
                        <span class="menu-label">Dashboard</span>
                        <span class="short-label">Início</span>
                    </a>
                </li>
                <li>
                    <a class="menu-item" href="?page=queue"
                        <?php
                        if ($page === 'queue') {
                            echo 'aria-current="page"';
                        }
                        ?>
                        >
                        <span class="icon icon-list" aria-hidden="true"></span>
                        <span class="menu-label">Fila de espera</span>
                        <span class="short-label">Fila</span>
                    </a>
                </li>
                <li>
                    <span class="menu-item" role="link" aria-disabled="true" title="Em breve">
                        <span class="icon icon-parking" aria-hidden="true"></span>
                        <span class="menu-label">Estacionamento</span>
                        <span class="short-label">Vagas</span>
                    </span>
                </li>
                <li>
                    <span class="menu-item" role="link" aria-disabled="true" title="Em breve">
                        <span class="icon icon-history" aria-hidden="true"></span>
                        Histórico
                    </span>
                </li>
                <li>
                    <span class="menu-item" role="link" aria-disabled="true" title="Em breve">
                        <span class="icon icon-chart" aria-hidden="true"></span>
                        Relatórios
                    </span>
                </li>
            </ul>
        </nav>

        <div class="location">
            <span class="icon icon-pin" aria-hidden="true"></span>
            <div>
                <strong>Unidade Central</strong>
                <p>3 setores · 12 vagas</p>
            </div>
        </div>
    </aside>

    <?php
    if ($page === 'queue') {
        include_once __DIR__ . '/../views/queue.php';
    } else {
        include_once __DIR__ . '/../views/dashboard.php';
    }
    ?>
</body>

</html>
