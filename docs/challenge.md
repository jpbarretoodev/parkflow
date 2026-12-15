# LÓGICA DE PROGRAMAÇÃO • PROJETO PRÁTICO INDIVIDUAL

## ParkFlow — Sistema de Gerenciamento de Estacionamento

**Especificação técnica, diretrizes de implementação, roteiro e barema de avaliação — revisão 3**  
**Prazo sugerido:** 14 dias, com 1–2 horas por dia.  
**Modalidade:** individual, PHP 8.x procedural com interface web local em HTML5 e CSS3.  
**Objetivo:** desenvolver autonomia na resolução de problemas e consolidar lógica de programação.

## 1. Contexto

Um estacionamento de pequeno porte precisa organizar a espera de veículos, controlar a ocupação de vagas, registrar saídas, consultar informações e manter seus dados após o encerramento do programa. O aluno deverá construir uma solução local sem banco de dados ou frameworks.

Não fazem parte da versão 1: cobrança, pagamentos, reservas, autenticação, JavaScript, frameworks, integração externa ou acesso simultâneo. A interface web é obrigatória desde a versão 1; o design é livre.

## 2. Estruturas e conceitos obrigatórios

| Conceito | Aplicação |
| --- | --- |
| Fila (FIFO) | Veículos aguardando vaga, atendidos por ordem de chegada. |
| Pilha (LIFO) | Registro de saídas; consulta do topo e remoção do último registro ao desfazer. |
| Matriz (2D) | Três setores (A, B, C) com quatro vagas cada. |
| Vetor (1D) | Tipos permitidos e contagens de vagas livres por setor. |
| Arrays associativos | Representação dos registros de veículos e saídas. |
| Busca linear | Encontrar placa na fila ou nas vagas ocupadas. |
| Bubble Sort | Ordenar uma cópia da lista de veículos estacionados por placa. |
| Funções e procedimentos | Separar operações com retorno de operações de apresentação. |
| Recursividade | Somar as contagens de vagas livres por setor, sem laço dentro da função recursiva. |
| Persistência | Salvar e carregar o estado em JSON. |

Utilizar também variáveis, operadores relacionais e lógicos, condicionais, `for`, `while`, `do while` e `foreach` em situações em que sejam adequados. Não é necessário usar todas as estruturas de repetição em toda funcionalidade.

## 3. Modelo conceitual dos dados

O aluno deve decidir como representar os registros com arrays. Os campos mínimos estão abaixo, mas a implementação não é fornecida.

| Informação | Campos e responsabilidade |
| --- | --- |
| Veículo | Placa (`plate`), modelo (`model`), tipo (`type`: `car` ou `motorcycle`). |
| Fila | Coleção ordenada de veículos aguardando atendimento. |
| Matriz | 3 × 4; cada célula guarda `null` para vaga livre ou o registro do veículo ocupante. |
| Saída | Registro do veículo e identificação da vaga original (setor e posição). |
| Histórico | Coleção de saídas que funciona como pilha. |
| Estado | Fila (`waitingQueue`), matriz (`parkingMatrix`) e histórico (`exitHistory`), mantidos em um único arquivo JSON. |

Todos os tipos de veículos podem ocupar qualquer vaga. A placa é a chave de identificação de veículos ativos; não é necessário criar ID numérico. Um veículo ativo é aquele que está na fila ou estacionado. Uma placa pode reaparecer no histórico após visitas diferentes.

## 4. Interface web obrigatória

A aplicação deverá apresentar navegação entre cinco áreas (podem ser seções ou páginas):

| Área | Conteúdo e ações |
| --- | --- |
| Dashboard | Capacidade, vagas livres e ocupadas, veículos na fila e acesso às demais áreas. |
| Fila de espera | Formulário de cadastro (placa, modelo, tipo), lista FIFO e botão de chamar próximo. |
| Estacionamento | Mapa das 12 vagas, busca por placa na fila e nas vagas, registro de saída. |
| Histórico | Saídas da mais recente para a mais antiga e botão de desfazer a última. |
| Relatórios | Contagens por setor, estatísticas e lista de veículos ordenada por placa. |

- Usar HTML5 e CSS3, sem JavaScript. Formulários enviam requisições ao PHP e a página é recarregada ou redirecionada.
- Usar GET para navegação e buscas, POST para operações que alteram dados. Após POST bem-sucedido, redirecionar para uma página GET (Post/Redirect/Get), evitando reenvio ao atualizar a página.
- Validar todos os dados no PHP, independentemente de validações HTML; nunca confiar apenas na interface.
- Escapar dados dinâmicos na saída HTML (por exemplo, com `htmlspecialchars`), incluindo placas, modelos e mensagens provenientes da entrada.
- Mostrar mensagens claras de sucesso ou erro e estados vazios. Uma ação inválida não deve modificar o estado.
- Cada requisição PHP termina após responder ao navegador; não usar um laço infinito de menu. Carregar e salvar o JSON desde a primeira operação real para preservar dados entre requisições.
- IA pode produzir HTML e CSS estáticos, layout e estilos. O aluno implementa as regras PHP, validações, processamento de GET/POST, integração dinâmica, estruturas de dados e persistência. O mentor oferece pistas nessas partes, não soluções prontas.
- Não há obrigação de um design sofisticado; interface utilizável e funcional é suficiente. A versão 1 é local, de usuário único, sem publicação na internet.

## 5. Requisitos funcionais e regras de negócio

### RF01 — Cadastro e fila

- Receber placa, modelo e tipo do veículo. Remover espaços externos da placa, converter para maiúsculas e aceitar um hífen opcional na posição correta do formato antigo (ou a mesma separação por conveniência no formato Mercosul).
- A forma normalizada deve ter sete caracteres e seguir um destes padrões simplificados: três letras A–Z e quatro dígitos (ABC1234); ou três letras, um dígito, uma letra e dois dígitos (ABC1D23). Não é necessário consultar uma placa real.
- Modelo não pode ser vazio; tipo deve ser um dos tipos permitidos.
- Rejeitar placa já presente na fila ou estacionada, mesmo que a entrada tenha letras minúsculas ou hífen.
- Todo novo cadastro entra no final da fila, mesmo quando houver vaga livre. Não existe prioridade.
- Listar a fila na ordem de atendimento e informar quando estiver vazia.

### RF02 — Chamada e mapa

- Chamar um único veículo por operação, sempre o primeiro da fila.
- Alocá-lo na primeira vaga livre, seguindo A1, A2, A3, A4, B1 até C4.
- Se a fila estiver vazia ou o estacionamento estiver lotado, informar e não modificar nada.
- Exibir as doze vagas, identificadas por setor e número. Mostrar livre ou ocupada; nas ocupadas, mostrar a placa.

### RF03 — Busca

- Buscar pela placa normalizada entre veículos ativos com busca linear.
- Informar se o veículo está esperando (posição na fila, começando em 1), estacionado (vaga) ou não encontrado.
- Não incluir o histórico nessa pesquisa; uma placa já saída não é necessariamente ativa.

### RF04 — Saída

- Solicitar placa e localizar o veículo estacionado.
- Liberar sua vaga e registrar veículo e vaga original no topo da pilha de saídas.
- Se não estiver estacionado, não alterar o estado.
- Não chamar automaticamente o próximo veículo; essa ação é exclusiva do botão de chamar próximo.

### RF05 — Histórico e desfazer

- Exibir saídas da mais recente para a mais antiga, sem alterar a pilha.
- O desfazer se aplica exclusivamente à saída mais recente e nunca a um registro mais antigo.
- Se a pilha estiver vazia, informar e não modificar nada.
- Se a vaga original estiver livre e a placa não estiver ativa, restaurar o veículo naquela vaga e remover o registro do topo da pilha.
- Caso a vaga esteja ocupada ou a placa esteja ativa na fila ou em outra vaga, bloquear a operação sem remover o histórico.
- A pilha é um histórico das saídas ainda não desfeitas, não uma trilha de auditoria completa.

### RF06 — Ordenação

- Consolidar os veículos estacionados em um vetor temporário.
- Ordenar por placa (A–Z) usando Bubble Sort implementado pelo aluno.
- Exibir a placa, o modelo e a vaga de cada veículo.
- Não modificar a matriz nem a fila para realizar o relatório.

### RF07 — Relatório

- Exibir capacidade total, vagas livres, vagas ocupadas, quantidade na fila e saídas registradas (não desfeitas).
- Exibir quantidade de vagas livres por setor.
- Usar um vetor com as contagens por setor e uma função recursiva para somá-las. A função deve ter condição de parada e não deve usar `for`, `while`, `do while`, `foreach` ou `array_sum` para fazer a soma.
- A soma de livres e ocupadas deve ser sempre 12.

### RF08 — Persistência

- Utilizar `data/state.json` como arquivo único com fila, matriz e pilha, sem duplicar o estado em outros arquivos.
- Na primeira execução, se o arquivo não existir, iniciar fila e pilha vazias e todas as vagas livres.
- Carregar os dados no início de cada requisição que precise deles e salvar após toda operação que modifique o estado, antes de confirmar sucesso.
- Se o JSON existente estiver inválido, ilegível ou estruturalmente incompatível, informar o erro, interromper a operação e não sobrescrever o arquivo.
- Se uma gravação falhar, informar e não apresentar a operação como salva; interromper a operação e não apresentar como persistido um estado que não foi salvo.
- Executar em ambiente web local com um único usuário, sem ações simultâneas. Concorrência e recuperação avançada de arquivos ficam fora do escopo. Manter o JSON fora da raiz pública.

## 6. Padrões de desenvolvimento e qualidade

São requisitos de avaliação deste projeto, inspirados em práticas de equipes de desenvolvimento. Não representam uma lista universal de exigências de todas as empresas.

### Estilo e nomenclatura

- Código, nomes de arquivos, funções, variáveis e chaves de dados em inglês. Mensagens, documentação e explicações podem ser em português.
- Variáveis e funções em `camelCase`: `$vehiclePlate`, `$waitingQueue`, `findVehicleByPlate`. Constantes em `UPPER_SNAKE_CASE`: `TOTAL_SECTORS`.
- Nomes devem indicar significado. Evitar abreviações vagas, exceto contadores convencionais em laços pequenos.
- Indentar com quatro espaços, sem tabs. Espaços ao redor de operadores; uma instrução por linha. Chaves de funções na linha seguinte; chaves de `if`, `else`, `for` e afins na mesma linha da declaração.
- Usar `<?php` e omitir a tag final em arquivos exclusivamente PHP.
- Preferir nomes de arquivos curtos e minúsculos; manter padrão consistente.
- Declarar tipos de parâmetros e retorno quando aplicáveis, incluindo `void` para funções sem retorno de valor. Não é obrigatório usar orientação a objetos ou namespaces.
- Comentários devem explicar decisões não evidentes, não repetir o código.

A escolha de inglês e camelCase para variáveis é uma convenção do ParkFlow. PSR-1 define camelCase para métodos, mas não exige nomes de variáveis em inglês. PSR-12 é uma referência conhecida, e PER Coding Style é a evolução publicada pelo PHP-FIG. Aplicar apenas as regras pertinentes ao PHP procedural.

### Organização e confiabilidade

- `public/index.php` coordena navegação, requisições e respostas, sem concentrar todas as regras. As páginas em `views/` cuidam da apresentação.
- Separar responsabilidades: cadastro e validação de veículos, fila, vagas, histórico, relatórios e persistência.
- Preferir funções pequenas, com uma responsabilidade, parâmetros e retornos claros. Evitar dependência de variáveis globais e repetição desnecessária de regras.
- Validar entradas antes de mudar dados. Operações recusadas não alteram fila, vagas ou histórico.
- Evitar números mágicos: centralizar dimensões e outros valores fixos em constantes ou configuração.
- Não usar `@` para esconder erros, nem deixar avisos PHP sem tratamento em cenários previstos.
- É permitido usar `array_push`, `array_pop`, `array_shift`, `count`, `trim`, `strtoupper`, `json_encode`, `json_decode` e outras utilidades nativas. Elas não substituem o raciocínio do exercício.
- É proibido usar `sort`, `asort`, `usort` e similares para o Bubble Sort; não usar `array_search` ou equivalente para substituir a busca linear exigida.
- Usar apenas dados fictícios. Não publicar placas reais ou dados pessoais no GitHub.

### Git e documentação

- Criar repositório Git desde a primeira etapa, antes da implementação.
- Versionar entregas pequenas e funcionais; usar commits que descrevam uma alteração. Prefixos em inglês e descrições em português. Exemplos: `docs: atualizar especificação`, `feat: implementar fila de espera`, `fix: impedir placas duplicadas`, `test: registrar cenário de lotação`.
- Ignorar `data/state.json` e outros arquivos locais desnecessários com `.gitignore`; manter `data/.gitkeep` para preservar a pasta vazia.
- Atualizar o README conforme as funcionalidades forem concluídas. Não marcar o que ainda não funciona.
- Registrar testes manuais (entrada, resultado esperado, resultado observado e situação) em `docs/tests.md` ao final. Testes automatizados são bônus, não obrigação.

## 7. Estrutura de arquivos adotada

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

Os arquivos de código podem ser criados vazios desde já, sem alterar os existentes. `docs/tests.md` pode ser criado quando começar o registro dos testes. Usar `public/` como raiz do servidor; manter dados e módulos fora do acesso direto pelo navegador.

## 8. Cronograma e entregas incrementais

O prazo de 14 dias permanece uma sugestão, não uma data-limite. Consulte o roteiro operacional em `docs/planning.md` (seção 6), que detalha as entregas e seus critérios de conclusão. A ordem adotada é:

| Etapa | Entrega |
| --- | --- |
| 0 | Ambiente, Git, GitHub e Issues. |
| 1 | Planejamento e modelagem. |
| 2 | Dashboard estático em HTML/CSS. |
| 3 | Persistência JSON básica e inicialização. |
| 4 | Cadastro de veículos e fila FIFO. |
| 5 | Matriz, mapa e chamada. |
| 6 | Busca e saída, com registro no histórico. |
| 7 | Consulta LIFO e desfazer. |
| 8 | Vetores, Bubble Sort, recursividade e relatórios. |
| 9 | Integração final, confiabilidade, testes e entrega. |

A integração web acontece progressivamente, durante as etapas 4 a 8. Testes em memória ou no terminal ajudam a verificar a lógica, mas não substituem a integração no navegador. As validações pendentes da persistência devem ser concluídas antes da entrega final; nenhuma operação real deve usar um estado inválido ou sobrescrever dados existentes por engano.

## 9. Método de organização para cada funcionalidade

Antes de digitar código, responder no papel ou em uma nota:

1. Qual é o objetivo dessa operação?
2. Quais dados ela recebe e quais dados precisa consultar?
3. Quais regras podem impedir a execução?
4. Qual estrutura de dados será modificada, e qual deverá permanecer igual?
5. O que ela deverá devolver ou exibir?
6. Quais três cenários demonstram que funciona?

A seguir, escrever um pseudocódigo próprio em português, simular com dados pequenos e somente depois implementar. Ao travar, localizar a primeira decisão que não consegue explicar em vez de tentar escrever toda a função de uma vez.

## 10. Casos de teste mínimos

Executar cada cenário a partir do estado descrito; pode reinicializar os dados fictícios entre testes.

| ID | Cenário | Resultado esperado |
| --- | --- | --- |
| T01 | Primeira execução, sem arquivo | 12 vagas livres; fila e pilha vazias. |
| T02 | Cadastrar `abc-1234`, depois `ABC1234` | Primeiro aceito e normalizado; segundo recusado. |
| T03 | Cadastrar `ABC1D23`; tentar `AB12345`, modelo vazio e tipo inválido | Mercosul aceito; demais entradas recusadas. |
| T04 | Cadastrar ABC1234, DEF1234, GHI1234; chamar duas vezes | A1=ABC1234, A2=DEF1234; GHI1234 continua na fila. |
| T05 | Lotar 12 vagas; cadastrar um 13º e chamar | 13º permanece na fila; nenhuma vaga ou registro é perdido. |
| T06 | Chamar com fila vazia | Mensagem de fila vazia, estado inalterado. |
| T07 | Buscar placa na fila, na matriz e inexistente | Posição de espera, vaga e não encontrado, respectivamente. |
| T08 | Registrar saída do ocupante de A1 com alguém na fila | A1 livre, saída no topo; fila inalterada. |
| T09 | Registrar duas saídas em sequência; desfazer duas vezes com vagas originais livres | Última saída restaurada primeiro; depois a anterior. |
| T10 | Desfazer saída cuja vaga original foi ocupada por outro veículo | Recusa; pilha e estado inalterados. |
| T11 | Desfazer saída cuja placa voltou à fila, com vaga original livre | Recusa; pilha e estado inalterados. |
| T12 | Desfazer com histórico vazio | Mensagem apropriada; nada muda. |
| T13 | Estacionar placas em ordem inversa e ordenar | Lista em ordem crescente; mapa permanece igual. |
| T14 | Deixar 5 vagas ocupadas | Relatório: 7 livres, 5 ocupadas; soma recursiva igual a 7. |
| T15 | Parar e reiniciar o servidor com fila, vagas e histórico preenchidos | Estado anterior restaurado integralmente. |
| T16 | Colocar conteúdo inválido em um arquivo JSON de teste | Erro claro; arquivo não sobrescrito. |
| T17 | Enviar ação inválida ou saída de placa não estacionada | Mensagem de erro e estado inalterado. |
| T18 | Simular falha de escrita em ambiente de teste | Mensagem de falha; não afirmar que os dados foram salvos nem seguir com alterações não salvas. |
| T19 | Atualizar o navegador após cadastrar um veículo | Cadastro não é reenviado; estado permanece consistente. |
| T20 | Cadastrar modelo com caracteres HTML, como `<b>Teste</b>` | Conteúdo exibido como texto, sem interpretar HTML. |
| T21 | Tentar acessar o JSON diretamente pelo navegador | Arquivo não é servido. |

**Complemento de T16 (mesmo cenário, sem alterar o total de 21 testes):** testar também JSON sintaticamente válido, mas incompatível com o ParkFlow (por exemplo, `123`, `[]`, chave ausente ou matriz de dimensão incorreta). O sistema deve recusar o estado sem sobrescrevê-lo. Usar cópias de teste e restaurar o arquivo válido após cada simulação.

## 11. Barema de avaliação (100 pontos)

| Critério | Pontos |
| --- | ---: |
| Lógica, integração web, condicionais, laços e funções | 15 |
| Fila FIFO e validação de cadastro | 15 |
| Matriz de vagas e consistência de alocação | 15 |
| Pilha LIFO, saída e desfazer | 15 |
| Vetores, busca linear, Bubble Sort e recursividade | 15 |
| Persistência e tratamento de erros | 10 |
| Organização, nomenclatura e legibilidade | 10 |
| Git, README e evidências de testes | 5 |
| **Total** | **100** |

Referência de aprovação sugerida: 70 pontos, sem perda de dados em operações normais. Meta de portfólio: 90 ou mais. A aparência visual não recebe pontuação própria; funcionalidade, integração e legibilidade são avaliadas. A nota só será atribuída após examinar código e evidências; não representa uma avaliação oficial do SENAI.

## 12. Protocolo de mentoria

- O aluno escreve a lógica PHP e toma as decisões de implementação; IA pode gerar HTML e CSS estáticos.
- Ao pedir ajuda, apresentar o requisito, a tentativa e onde o raciocínio travou.
- O mentor começa com perguntas direcionadas ou uma simulação pequena; depois oferece pistas graduais e corrige o raciocínio.
- Não fornecer código da solução, pseudocódigo resolvido ou algoritmo completo por padrão. Se a primeira pista não resolver, dividir o problema em partes menores.
- Na revisão, distinguir erros de raciocínio de pequenos ajustes técnicos. O aluno conduz o projeto a partir da documentação; o mentor não antecipa funções ou algoritmos. Oferecer a menor pista necessária e ampliar o apoio conforme solicitado. Se o aluno pedir explicitamente um ajuste pontual ou solução, explicar a correção e preservar a autoria da lógica restante.
- Ao finalizar cada etapa, o aluno deve conseguir explicar o que acontece com os dados e por quê.

## 13. Evoluções opcionais, somente depois da versão 1

Cobrança por tempo, reservas, busca binária sobre uma lista previamente ordenada, testes automatizados ou relatórios adicionais. Não fazem parte da avaliação obrigatória.

## Referências

- [PHP-FIG: PSR-1](https://www.php-fig.org/psr/psr-1/)
- [PHP-FIG: PSR-12](https://www.php-fig.org/psr/psr-12/)
- [PHP-FIG: PER Coding Style](https://www.php-fig.org/per/coding-style/)
- [GitHub Docs: About READMEs](https://docs.github.com/en/repositories/managing-your-repositorys-settings-and-features/customizing-your-repository/about-readmes)
- [Git: Recording Changes](https://git-scm.com/book/en/v2/Git-Basics-Recording-Changes-to-the-Repository)
