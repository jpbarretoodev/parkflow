# ParkFlow — Planejamento e modelagem

> Projeto individual de lógica de programação em PHP. Este documento registra as decisões de planejamento e orienta a implementação. Nenhuma funcionalidade está sendo declarada como concluída.

## 1. Objetivo e escopo

Desenvolver um sistema web local de estacionamento com 12 vagas, fila de espera, registro de saídas, histórico, busca e relatórios. Utilizar PHP procedural, HTML5, CSS3 e JSON, sem JavaScript, frameworks ou banco de dados. A IA poderá auxiliar na interface estática, mas a lógica e a integração serão implementadas pelo desenvolvedor.

## 2. Modelagem dos dados

### 2.1. Veículo

Cada veículo será representado por um array associativo. Vários veículos poderão ser armazenados em uma coleção de arrays associativos.

| Campo | Informação | Exemplo |
| --- | --- | --- |
| `plate` | Placa, identificador do veículo ativo | ABC1D23 |
| `model` | Modelo do veículo | Honda Civic |
| `type` | Tipo do veículo | car ou motorcycle |

Não é necessário criar um ID numérico. Os horários de cadastro, entrada e saída são melhorias opcionais, reservadas para depois da implementação das funcionalidades obrigatórias.

### 2.2. Fila de espera (FIFO)

A fila armazenará os registros completos dos veículos que aguardam uma vaga, em ordem de chegada.

- Todo cadastro válido entra no final da fila, mesmo que existam vagas livres.
- O primeiro veículo da fila será atendido primeiro. Não há prioridades.
- A placa não pode estar duplicada entre veículos ativos (fila e estacionamento).
- Se a fila estiver vazia ou todas as vagas estiverem ocupadas, a chamada será recusada sem alterar os dados.

### 2.3. Matriz de vagas (2D)

O estacionamento será representado por uma matriz de três linhas e quatro colunas. Cada linha representa um setor e cada coluna representa uma vaga.

| Setor | Vaga 1 | Vaga 2 | Vaga 3 | Vaga 4 |
| --- | --- | --- | --- | --- |
| A | A1 | A2 | A3 | A4 |
| B | B1 | B2 | B3 | B4 |
| C | C1 | C2 | C3 | C4 |

**Decisão de modelagem:** uma vaga livre será representada por `null`; uma vaga ocupada armazenará o registro completo do veículo. A posição na matriz identifica sua vaga. Assim, será possível localizar o veículo pela placa sem manter uma segunda lista permanente de veículos estacionados.

A alocação seguirá a ordem A1, A2, A3, A4, B1 até C4. Qualquer tipo permitido de veículo poderá ocupar qualquer vaga.

Esta decisão substitui o valor `0` previsto originalmente na seção 3 de `docs/challenge.md`. Todas as operações e verificações de disponibilidade deverão respeitar a mesma representação.

### 2.4. Histórico de saídas (LIFO)

O histórico será uma pilha de registros de saída. Cada registro deverá preservar:

- Todas as informações originais do veículo, incluindo placa, modelo e tipo.
- A identificação da vaga original (setor e posição).

Apenas a última saída poderá ser desfeita. Se sua vaga original estiver ocupada ou a placa já estiver ativa, a operação será recusada, mantendo a matriz e a pilha intactas. Uma restauração bem-sucedida devolve o veículo à vaga original e remove o registro correspondente do topo da pilha.

### 2.5. Vetores e informações calculadas

Utilizar vetores para os tipos de veículos permitidos, as contagens de vagas livres por setor e a lista temporária de veículos estacionados para ordenação.

Capacidade, quantidade de vagas livres, ocupadas, veículos em espera e saídas registradas serão obtidas das estruturas existentes, sem salvar contadores redundantes no JSON. Isso evita conflitos entre informações.

## 3. Persistência JSON

O arquivo `data/state.json` preservará as três estruturas completas:

| Estrutura | Responsabilidade |
| --- | --- |
| `waitingQueue` | Veículos aguardando atendimento e sua ordem. |
| `parkingMatrix` | Estado das 12 vagas e dados dos ocupantes. |
| `exitHistory` | Registros de saídas ainda não desfeitas e sua ordem. |

Os nomes acima são a convenção adotada neste planejamento. Na primeira execução, o estado será iniciado com fila e histórico vazios e as 12 vagas livres. Os dados deverão ser carregados nas requisições que precisam deles e salvos após alterações válidas, antes da confirmação de sucesso.

Um arquivo inválido ou uma falha de leitura/escrita deve gerar uma mensagem de erro, sem substituir silenciosamente dados existentes nem informar sucesso indevido. O JSON ficará fora da pasta pública e não será versionado no Git.

## 4. Fluxo e regras de negócio

| Operação | Resultado esperado | Situações de recusa |
| --- | --- | --- |
| Cadastro | Veículo adicionado ao final da fila. | Dados inválidos ou placa ativa duplicada. |
| Chamada | Primeiro veículo da fila passa à primeira vaga livre. | Fila vazia ou estacionamento lotado. |
| Busca linear | Identificação da posição na fila ou da vaga pela placa. | Veículo não encontrado: informar, sem alterar dados. |
| Saída | Vaga liberada e registro adicionado ao histórico. | Veículo não estacionado. |
| Desfazer | Veículo da última saída restaurado à vaga original. | Pilha vazia, vaga ocupada ou placa ativa. |
| Ordenação | Lista temporária de estacionados em ordem de placa, via Bubble Sort. | Não alterar a matriz nem a fila. |
| Relatórios | Indicadores e contagens por setor; soma de vagas livres por recursividade. | Não modificar o estado. |

A saída não chama automaticamente o próximo veículo. A chamada é uma operação separada. Operações recusadas não podem alterar o estado. As regras detalhadas de validação permanecem em `docs/challenge.md`.

## 5. Interface e organização

| Página | Conteúdo |
| --- | --- |
| Dashboard | Indicadores e visão geral das vagas. |
| Fila de espera | Cadastro, listagem FIFO e chamada. |
| Estacionamento | Mapa de vagas, busca por placa e registro de saída. |
| Histórico | Saídas da mais recente para a mais antiga e opção de desfazer. |
| Relatórios | Estatísticas por setor e veículos ordenados. |

- `public/index.php`: entrada, navegação e coordenação das requisições.
- `public/assets/style.css`: aparência da aplicação.
- `views/`: apresentação das páginas.
- `src/`: funções e regras de negócio, separadas por responsabilidade.
- `data/`: persistência local.
- `docs/`: documentação, planejamento e testes.

GET será utilizado para navegação e busca; POST, para alterações. As validações serão feitas no PHP. Após POST bem-sucedido, redirecionar para GET. Escapar os dados dinâmicos exibidos em HTML.

## 6. Roteiro de implementação

Criar os arquivos aos poucos. Avançar apenas quando conseguir testar e explicar a etapa atual.

- [x] Etapa 0 — Organizar ambiente, Git, GitHub e Issues.
- [x] Etapa 1 — Planejar dados, estruturas e regras de negócio.
- [ ] Etapa 2 — Criar a interface estática. Começar pelo Dashboard; utilizar IA apenas no HTML e CSS.
- [ ] Etapa 3 — Implementar inicialização, leitura e gravação do estado em JSON.
- [ ] Etapa 4 — Implementar cadastro e fila FIFO; testar entradas inválidas e duplicadas.
- [ ] Etapa 5 — Implementar a matriz, disponibilidade e chamada; testar fila vazia e estacionamento lotado.
- [ ] Etapa 6 — Implementar busca linear e registro de saída.
- [ ] Etapa 7 — Implementar pilha e desfazer; testar conflitos de restauração.
- [ ] Etapa 8 — Implementar vetores, Bubble Sort, recursividade e relatórios.
- [ ] Etapa 9 — Revisar integração, tratamento de erros, documentação e testes finais.

Integrar cada funcionalidade à interface conforme for desenvolvida, sem esperar que toda a lógica esteja pronta.

## 7. Método para desenvolver cada funcionalidade

Antes de escrever código, responder:

1. Entrada: quais dados preciso receber?
2. Validação: o que preciso verificar antes de agir?
3. Processamento: quais estruturas precisam ser consultadas ou modificadas?
4. Saída: qual resultado preciso produzir ou informar?
5. Testes: o que deve acontecer se a operação falhar? O que deve permanecer inalterado?

Depois, escrever uma pequena parte do código, testar, revisar e registrar um commit. Em caso de dificuldade, pedir pistas e explicações, sem solicitar a solução pronta.

## 8. Padrões de desenvolvimento

- Variáveis, funções, arquivos, pastas e chaves de dados em inglês; variáveis e funções em camelCase e constantes em UPPER_SNAKE_CASE.
- Interface, documentação, comentários e descrições de commits em português.
- Indentação de quatro espaços, nomes claros, tipagem quando aplicável e funções com responsabilidades específicas.
- Separar apresentação, regras de negócio e persistência. Evitar variáveis globais, código duplicado e números mágicos.
- Usar commits pequenos, com prefixos como `feat:`, `fix:`, `docs:`, `refactor:` e `test:`.
- Utilizar dados fictícios nos testes e no portfólio.

## 9. Critério de conclusão

O projeto estará pronto quando atender aos requisitos de `docs/challenge.md`, preservar seu estado após reiniciar, tratar operações inválidas sem perder dados e possuir testes documentados. O desenvolvedor deverá conseguir explicar a lógica implementada, sem depender de código gerado por IA.
