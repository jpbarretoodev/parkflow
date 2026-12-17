<main id="queue" class="queue-page" tabindex="-1">
    <header class="page-header">
        <div>
            <h1>Fila de espera</h1>
            <p>Os veículos são chamados por ordem de chegada.</p>
        </div>
        <span class="availability-badge available">
            <span class="icon icon-check" aria-hidden="true"></span>
            4 vagas livres
        </span>
    </header>

    <form method="POST" action="?page=queue" class="card" aria-labelledby="registration-title">
        <header class="card-header">
            <h2 id="registration-title">Cadastrar veículo</h2>
        </header>

        <div class="vehicle-fields">
            <div class="form-field">
                <label for="plate">Placa</label>
                <input id="plate" name="plate" type="text" placeholder="XYZ1A23">
            </div>
            <div class="form-field">
                <label for="model">Modelo</label>
                <input id="model" name="model" type="text" placeholder="Fiat Uno">
            </div>
            <div class="form-field">
                <label for="type">Tipo de veículo</label>
                <select id="type" name="type">
                    <option value="">Selecione</option>
                    <option value="car">Carro</option>
                    <option value="motorcycle">Moto</option>
                </select>
            </div>
            <button class="button button-outline" type="submit">
                <span aria-hidden="true">+</span>
                Adicionar à fila
            </button>
        </div>
    </form>

    <section class="card" aria-labelledby="queue-title">
        <header class="card-header">
            <h2 id="queue-title">Veículos na fila <span class="queue-count">3</span></h2>
            <button class="button" type="button">
                Chamar próximo veículo
                <span aria-hidden="true">→</span>
            </button>
        </header>

        <table class="queue-table" aria-labelledby="queue-title">
            <thead>
                <tr>
                    <th scope="col">Posição</th>
                    <th scope="col">Placa</th>
                    <th scope="col">Modelo</th>
                    <th scope="col">Tipo</th>
                </tr>
            </thead>
            <!-- Veículos fictícios em ordem de chegada. -->
            <tbody>
                <tr class="next-vehicle">
                    <th scope="row">1º <span class="next-label">Próximo</span></th>
                    <td><span class="vehicle-plate">ABC1D23</span></td>
                    <td>Honda Civic</td>
                    <td>Carro</td>
                </tr>
                <tr>
                    <th scope="row">2º</th>
                    <td><span class="vehicle-plate">DEF4567</span></td>
                    <td>Yamaha Fazer</td>
                    <td>Moto</td>
                </tr>
                <tr>
                    <th scope="row">3º</th>
                    <td><span class="vehicle-plate">GHI8J90</span></td>
                    <td>Fiat Argo</td>
                    <td>Carro</td>
                </tr>
            </tbody>
        </table>

        <!-- Mensagem alternativa à tabela quando a fila estiver vazia. -->
        <p class="empty-state" hidden>Nenhum veículo aguardando atendimento.</p>
    </section>
</main>
