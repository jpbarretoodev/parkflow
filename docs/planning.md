# ParkFlow — Planejamento e modelagem

> Projeto individual de lógica de programação em PHP. Este documento registra as decisões de planejamento e orienta a implementação. Revisão 3 — referência operacional. O andamento indicado no roteiro distingue entregas demonstradas de testes ainda não confirmados.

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

Esta decisão está alinhada à seção 3 de `docs/challenge.md` (revisão 3). Todas as operações e verificações de disponibilidade deverão respeitar a mesma representação.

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

Um arquivo inválido ou uma falha de leitura/escrita deve gerar uma mensagem de erro, sem substituir silenciosamente dados existentes nem informar sucesso indevido. O JSON ficará fora da pasta pública e não será versionado no Git. A ausência do arquivo na primeira execução permite a inicialização; um arquivo existente inválido ou ilegível não pode ser confundido com a primeira execução. O estado recuperado deve conter as três estruturas, com os tipos e dimensões definidos na seção 2, registros compatíveis e consistência das placas ativas. Não deixar testes ou salvamentos automáticos no corpo de um módulo que é incluído por outras páginas.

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

## 5. Arquitetura e interface

### 5.1. Árvore completa de arquivos

```text
parkflow/
├── public/
│   ├── index.php
│   └── assets/
│       └── style.css
├── views/
│   ├── dashboard.php
│   ├── queue.php
│   ├── parking.php
│   ├── history.php
│   ├── reports.php
│   └── components/
│       ├── header.php
│       ├── sidebar.php
│       └── footer.php
├── src/
│   ├── storage.php
│   ├── vehicles.php
│   ├── queue.php
│   ├── parking.php
│   ├── history.php
│   └── reports.php
├── data/
│   ├── .gitkeep
│   └── state.json      # gerado localmente; ignorado pelo Git
├── docs/
│   ├── challenge.md
│   ├── planning.md
│   └── tests.md        # registros de testes; preencher durante o projeto
├── .gitignore
└── README.md
```

### 5.2. Responsabilidades

| Arquivo | Responsabilidade e entrega esperada |
| --- | --- |
| `src/storage.php` | Estado inicial, leitura e gravação JSON, validação da estrutura recuperada e falhas de acesso. |
| `src/vehicles.php` | Representação e cadastro do veículo, normalização da placa, validação dos campos e verificação de duplicidade entre veículos ativos. O cadastro válido encaminha o veículo à fila, sem manter um cadastro permanente separado. |
| `src/queue.php` | Inserção ao final, consulta FIFO e remoção do primeiro veículo quando a chamada puder ser concluída. |
| `src/parking.php` | Matriz 3 × 4, disponibilidade, alocação, busca nas vagas e liberação de vaga. A chamada e a saída envolvem coordenação com fila e histórico. |
| `src/history.php` | Registros de saída, consulta LIFO e desfazer com validação de conflitos. |
| `src/reports.php` | Indicadores, vetor de contagens por setor, soma recursiva e Bubble Sort da lista temporária. |
| `public/index.php` | Entrada da aplicação, navegação, coordenação das operações GET/POST, carregamento, persistência e respostas. Não concentra as regras de negócio. |
| `public/assets/style.css` | Estilos compartilhados, responsividade e componentes visuais. |
| `views/dashboard.php` | Indicadores dinâmicos, ocupação e mapa resumido. |
| `views/queue.php` | Formulário de cadastro, listagem FIFO, botão de chamada e mensagens. |
| `views/parking.php` | Mapa completo, busca ativa por placa e formulário de saída. |
| `views/history.php` | Lista LIFO e ação de desfazer a última saída. |
| `views/reports.php` | Estatísticas por setor, totais e lista ordenada. |
| `views/components/header.php` | Início do HTML e elementos comuns do cabeçalho. |
| `views/components/sidebar.php` | Menu compartilhado e identificação da área atual. |
| `views/components/footer.php` | Encerramento da estrutura HTML compartilhada. |
| `data/.gitkeep` | Preservar a pasta no Git. |
| `data/state.json` | Único estado persistido, criado pela aplicação; não enviar ao GitHub. |
| `docs/challenge.md` | Requisitos, regras e barema. |
| `docs/planning.md` | Modelagem, arquitetura e roteiro de trabalho. |
| `docs/tests.md` | Evidências dos testes (cenário, resultado esperado, observado e situação). |
| `.gitignore` | Ignorar dados locais e arquivos de ambiente desnecessários. |
| `README.md` | Apresentação pública, instruções de execução e progresso real. |

Os nomes dos arquivos são a convenção adotada para este projeto; nomes de funções, parâmetros, retornos e algoritmos ficam a cargo do aluno. Os arquivos em `src/` não devem renderizar a interface; as telas não devem duplicar regras de negócio. Operações envolvendo vários módulos devem ser coordenadas de modo a preservar o estado inteiro, sem confirmar sucesso antes da persistência. Não criar `vehicles.json` ou outras bases de dados paralelas. A busca ativa pode ser coordenada entre os módulos de veículos, fila e estacionamento, sem duplicar sua implementação.

### 5.3. Integração web

O Dashboard estático existente em `public/index.php` será separado em `views/dashboard.php` e nos componentes compartilhados quando a navegação for integrada. Não apagar ou substituir a interface que já funciona sem preservar o conteúdo. A IA pode produzir apenas o HTML/CSS estático das próximas telas e componentes; o desenvolvedor integra o PHP, os formulários e os dados reais. As cinco áreas devem estar acessíveis na versão final.

GET será utilizado para navegação e busca; POST, para alterações. Validar os dados no PHP, mostrar mensagens claras de sucesso/erro e estados vazios, redirecionar após POST bem-sucedido e escapar os dados dinâmicos exibidos em HTML. Nenhuma operação de consulta modifica o estado. Não usar JavaScript, banco de dados ou dependências externas.

## 6. Roteiro de implementação autônoma

As entregas abaixo descrevem **o que** precisa funcionar, não **como** programar. Você escolhe funções, parâmetros, retornos, instruções e algoritmos. Os arquivos novos podem ser criados vazios desde o início; o trabalho continua incremental. Consulte os requisitos RF e os cenários T na especificação.

### Etapa 0 — Ambiente
- [x] Ambiente, estrutura inicial, repositório, GitHub e Issues organizados (conforme informado pelo desenvolvedor).
- Entrega: servidor local disponível e repositório com documentação.

### Etapa 1 — Planejamento
- [x] Modelagem de veículo, fila, matriz com `null`, histórico e estado JSON definida.
- Entrega: documentação consistente com as decisões adotadas.

### Etapa 2 — Dashboard estático
- [x] Dashboard inicial criado e apresentado para revisão.
- [ ] Verificar responsividade no navegador e separar componentes quando integrar a navegação.
- Entrega: painel visual estático funcional, sem lógica de negócio gerada por IA.

### Etapa 3 — Persistência (RF08; `src/storage.php`)
- [x] Estado inicial 3 × 4, fila e histórico vazios.
- [x] Salvamento básico demonstrado com arquivo JSON.
- [x] Carregamento básico, existência e tipo do JSON implementados e revisados.
- [ ] Diferenciar primeira execução de arquivo inválido/ilegível; integrar inicialização sem apagar dados existentes.
- [ ] Validar chaves, tipos, dimensões e consistência do estado; revisar falhas de acesso e gravação.
- [ ] Confirmar testes de leitura, escrita e reinicialização; remover chamadas de teste do módulo.
- Aceitação: T01, T15, T16, T18, T21. T15/T18 podem ser repetidos após integrar operações reais.
- Situação: base pronta para desenvolver cadastro; pendências de confiabilidade continuam abertas. Não declarar todos os testes aprovados sem executá-los.

### Etapa 4 — Cadastro e fila (RF01; `src/vehicles.php`, `src/queue.php`, `views/queue.php`)
- [ ] Cadastro de placa, modelo e tipo; aceitar formatos antigo e Mercosul conforme RF01.
- [ ] Normalizar placas, rejeitar dados inválidos e placas duplicadas na fila ou nas vagas.
- [ ] Inserir todo cadastro válido no fim da fila, inclusive com vagas disponíveis.
- [ ] Listar a fila na ordem de chegada e apresentar estado vazio.
- [ ] Persistir alterações e integrar formulário e tabela; evitar reenvio ao atualizar a página.
- Aceitação: T02, T03, T19, T20 e parte de T04 (ordem da fila). Três cadastros válidos devem continuar na mesma ordem após recarregar. O botão de chamada será integrado na etapa 5.

### Etapa 5 — Estacionamento e chamada (RF02; `src/parking.php`, `src/queue.php`, `views/parking.php`, `views/queue.php`)
- [ ] Exibir 12 vagas reais com seus estados e placas de ocupantes.
- [ ] Chamar um único veículo, em ordem FIFO, para a primeira vaga disponível de A1 a C4.
- [ ] Recusar chamadas com fila vazia ou lotação sem perder registros.
- [ ] Persistir e integrar mapa e botão de chamada.
- Aceitação: T04, T05, T06.

### Etapa 6 — Busca e saída (RF03/RF04; `src/vehicles.php`, `src/queue.php`, `src/parking.php`, `src/history.php`, `views/parking.php`)
- [ ] Busca linear ativa por placa: posição na fila, vaga ou não encontrado.
- [ ] Registrar saída somente de veículo estacionado, liberando a vaga e registrando os dados completos e a localização original na pilha.
- [ ] Manter fila inalterada; a saída não chama automaticamente ninguém.
- [ ] Persistir e integrar busca e saída.
- Aceitação: T07, T08, T17.

### Etapa 7 — Histórico e desfazer (RF05; `src/history.php`, `src/parking.php`, `src/vehicles.php`, `views/history.php`)
- [ ] Consultar saídas da mais recente para a mais antiga, sem modificar a pilha.
- [ ] Desfazer somente a última saída, restaurando o veículo à vaga original.
- [ ] Recusar pilha vazia, vaga ocupada ou placa ativa, preservando todas as estruturas.
- [ ] Persistir e integrar a operação.
- Aceitação: T09, T10, T11, T12.

### Etapa 8 — Indicadores e relatórios (RF06/RF07; `src/reports.php`, `views/reports.php`, `views/dashboard.php`)
- [ ] Consolidar lista temporária de estacionados e ordenar por placa com Bubble Sort próprio.
- [ ] Exibir placa, modelo e vaga sem alterar o estado original.
- [ ] Calcular indicadores e vetor de vagas livres por setor, somando por recursividade conforme RF07.
- [ ] Substituir números, gráfico de ocupação e mapa fictícios do Dashboard por dados reais.
- [ ] Integrar os relatórios e conferir consistência dos totais.
- Aceitação: T13, T14; livres + ocupadas = 12.

### Etapa 9 — Confiabilidade e entrega (todos os arquivos)
- [ ] Finalizar pendências da persistência e revisar consistência das operações entre módulos.
- [ ] Conferir as cinco páginas, navegação, GET/POST, mensagens, escape HTML, redirecionamentos e responsividade.
- [ ] Executar T01–T21 e registrar evidências em `docs/tests.md`.
- [ ] Revisar padrões profissionais da seção 6 do challenge, remover código de teste e dados fictícios da interface final.
- [ ] Atualizar README, capturas de tela (opcionais), commits e Issues conforme o progresso real.
- Aceitação: requisitos RF01–RF08 atendidos, estado preservado, testes documentados e lógica explicável pelo autor.

### 6.1. Como começar e testar uma entrega

- Trabalhar com o PowerShell aberto na raiz de `parkflow`. Iniciar o servidor com `php -S localhost:8000 -t public` e abrir `http://localhost:8000`. Se PHP não estiver no PATH, utilizar `& "C:\xampp\php\php.exe" -S localhost:8000 -t public` (se instalado nesse local). Encerrar com Ctrl+C.
- Ler a etapa, os requisitos RF e os testes T relacionados. Implementar e testar antes de marcar uma tarefa concluída. Não há necessidade de pedir aprovação a cada linha.
- Usar somente dados fictícios e cópias do JSON em testes destrutivos. Não versionar o JSON local. Registrar alterações com `git status`, `git add` dos arquivos pertinentes, `git commit -m "feat: descrição em português"` e `git push`.
- Para `docs/tests.md`, registrar ID do cenário, preparação/entrada, resultado esperado, resultado observado, situação e observação ou evidência. Não declarar testes não executados como aprovados.
- Quando travar, consultar a documentação PHP ou procurar o mentor com o requisito, código tentado, resultado observado e dúvida específica. O mentor oferece pistas graduais, revisão e correções pontuais quando solicitadas, sem antecipar a solução por padrão.

## 7. Método para desenvolver cada funcionalidade

Antes de escrever código, responder:

1. Entrada: quais dados preciso receber?
2. Validação: o que preciso verificar antes de agir?
3. Processamento: quais estruturas precisam ser consultadas ou modificadas?
4. Saída: qual resultado preciso produzir ou informar?
5. Testes: o que deve acontecer se a operação falhar? O que deve permanecer inalterado?

Depois, escrever uma pequena parte do código, testar, revisar e registrar um commit. Em caso de dificuldade, pedir a menor pista necessária. Ajustes técnicos pontuais podem ser solicitados explicitamente; o objetivo é não delegar o raciocínio principal.

## 8. Padrões de desenvolvimento

- Variáveis, funções, arquivos, pastas e chaves de dados em inglês; variáveis e funções em camelCase e constantes em UPPER_SNAKE_CASE.
- Interface, documentação, comentários e descrições de commits em português.
- Indentação de quatro espaços, nomes claros, tipagem quando aplicável e funções com responsabilidades específicas.
- Separar apresentação, regras de negócio e persistência. Evitar variáveis globais, código duplicado e números mágicos.
- Usar commits pequenos, com prefixos como `feat:`, `fix:`, `docs:`, `refactor:` e `test:`.
- Utilizar dados fictícios nos testes e no portfólio.

## 9. Critério de conclusão

O projeto estará pronto quando atender aos requisitos de `docs/challenge.md`, preservar seu estado após reiniciar, tratar operações inválidas sem perder dados e possuir testes documentados. O desenvolvedor deverá conseguir explicar a lógica implementada, sem depender de código gerado por IA.
