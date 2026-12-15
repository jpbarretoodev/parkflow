<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard | ParkFlow</title>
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
                    <a class="menu-item" href="#dashboard" aria-current="page">
                        <span class="icon icon-grid" aria-hidden="true"></span>
                        <span class="menu-label">Dashboard</span>
                        <span class="short-label">Início</span>
                    </a>
                </li>
                <li>
                    <span class="menu-item" role="link" aria-disabled="true" title="Em breve">
                        <span class="icon icon-list" aria-hidden="true"></span>
                        <span class="menu-label">Fila de espera</span>
                        <span class="short-label">Fila</span>
                    </span>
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

    <main id="dashboard" tabindex="-1">
        <header class="page-header">
            <div>
                <h1>Dashboard</h1>
                <p>Visão geral do estacionamento</p>
            </div>
            <time datetime="2026-12-15">
                <span class="icon icon-calendar" aria-hidden="true"></span>
                Terça-feira, 15 de dezembro de 2026
            </time>
        </header>

        <!-- Indicadores de exemplo para a capacidade de 12 vagas. -->
        <dl class="metrics" aria-label="Indicadores do estacionamento">
            <div class="card metric">
                <dt>
                    Capacidade total
                    <span class="metric-icon" aria-hidden="true">
                        <span class="icon icon-parking"></span>
                    </span>
                </dt>
                <dd>12</dd>
            </div>
            <div class="card metric">
                <dt>
                    Vagas livres
                    <span class="metric-icon available" aria-hidden="true">
                        <span class="icon icon-check"></span>
                    </span>
                </dt>
                <dd>4</dd>
            </div>
            <div class="card metric">
                <dt>
                    Vagas ocupadas
                    <span class="metric-icon occupied" aria-hidden="true">
                        <span class="icon icon-car"></span>
                    </span>
                </dt>
                <dd>8</dd>
            </div>
            <div class="card metric">
                <dt>
                    Veículos na fila
                    <span class="metric-icon waiting" aria-hidden="true">
                        <span class="icon icon-clock"></span>
                    </span>
                </dt>
                <dd>3</dd>
            </div>
        </dl>

        <div class="overview">
            <section class="card" aria-labelledby="spaces-title">
                <header class="card-header">
                    <h2 id="spaces-title">Mapa de vagas</h2>
                    <ul class="legend" aria-hidden="true">
                        <li class="available">Livre</li>
                        <li class="occupied">Ocupada</li>
                    </ul>
                </header>

                <!-- Cada linha representa um setor e cada célula, uma vaga. -->
                <table class="space-map" aria-labelledby="spaces-title">
                    <tbody>
                        <tr>
                            <th scope="row">Setor A</th>
                            <td>
                                <div class="space occupied">
                                    <span class="parked-car" role="img" aria-label="Ocupada"></span>
                                    A1
                                </div>
                            </td>
                            <td>
                                <div class="space occupied">
                                    <span class="parked-car" role="img" aria-label="Ocupada"></span>
                                    A2
                                </div>
                            </td>
                            <td>
                                <div class="space available">
                                    <span class="icon icon-check" role="img" aria-label="Livre"></span>
                                    A3
                                </div>
                            </td>
                            <td>
                                <div class="space occupied">
                                    <span class="parked-car" role="img" aria-label="Ocupada"></span>
                                    A4
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <th scope="row">Setor B</th>
                            <td>
                                <div class="space available">
                                    <span class="icon icon-check" role="img" aria-label="Livre"></span>
                                    B1
                                </div>
                            </td>
                            <td>
                                <div class="space occupied">
                                    <span class="parked-car" role="img" aria-label="Ocupada"></span>
                                    B2
                                </div>
                            </td>
                            <td>
                                <div class="space occupied">
                                    <span class="parked-car" role="img" aria-label="Ocupada"></span>
                                    B3
                                </div>
                            </td>
                            <td>
                                <div class="space available">
                                    <span class="icon icon-check" role="img" aria-label="Livre"></span>
                                    B4
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <th scope="row">Setor C</th>
                            <td>
                                <div class="space occupied">
                                    <span class="parked-car" role="img" aria-label="Ocupada"></span>
                                    C1
                                </div>
                            </td>
                            <td>
                                <div class="space available">
                                    <span class="icon icon-check" role="img" aria-label="Livre"></span>
                                    C2
                                </div>
                            </td>
                            <td>
                                <div class="space occupied">
                                    <span class="parked-car" role="img" aria-label="Ocupada"></span>
                                    C3
                                </div>
                            </td>
                            <td>
                                <div class="space occupied">
                                    <span class="parked-car" role="img" aria-label="Ocupada"></span>
                                    C4
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </section>

            <section class="card occupancy" aria-labelledby="occupancy-title">
                <h2 id="occupancy-title">Ocupação geral</h2>
                <div class="occupancy-ring">
                    <strong>67%</strong>
                    <span>8 de 12 vagas</span>
                </div>
                <ul class="sector-summary" aria-label="Ocupação por setor">
                    <li>
                        Setor A
                        <meter value="3" max="4" aria-label="Vagas ocupadas no setor A"></meter>
                        <span>3/4</span>
                    </li>
                    <li>
                        Setor B
                        <meter value="2" max="4" aria-label="Vagas ocupadas no setor B"></meter>
                        <span>2/4</span>
                    </li>
                    <li>
                        Setor C
                        <meter value="3" max="4" aria-label="Vagas ocupadas no setor C"></meter>
                        <span>3/4</span>
                    </li>
                </ul>
            </section>
        </div>
    </main>
</body>
</html>
