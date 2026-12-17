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
