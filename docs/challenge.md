# LÓGICA DE PROGRAMAÇÃO • PROJETO PRÁTICO INDIVIDUAL

## ParkFlow — Sistema de Gerenciamento de Estacionamento

**Especificação técnica, diretrizes de implementação, roteiro e barema de avaliação**  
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
| Matriz | 3 × 4; cada célula guarda `NULL` para vaga livre ou o registro do veículo ocupante. |
| Saída | Registro do veículo e identificação da vaga original (setor e posição). |
| Histórico | Coleção de saídas que funciona como pilha. |
| Estado | Fila, matriz e histórico, mantidos em um único arquivo JSON. |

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
- Separar responsabilidades: fila, vagas, histórico, relatórios e persistência.
- Preferir funções pequenas, com uma responsabilidade, parâmetros e retornos claros. Evitar dependência de variáveis globais e repetição desnecessária de regras.
- Validar entradas antes de mudar dados. Operações recusadas não alteram fila, vagas ou histórico.
- Evitar números mágicos: centralizar dimensões e outros valores fixos em constantes ou configuração.
- Não usar `@` para esconder erros, nem deixar avisos PHP sem tratamento em cenários previstos.
- É permitido usar `array_push`, `array_pop`, `array_shift`, `count`, `trim`, `strtoupper`, `json_encode`, `json_decode` e outras utilidades nativas. Elas não substituem o raciocínio do exercício.
- É proibido usar `sort`, `asort`, `usort` e similares para o Bubble Sort; não usar `array_search` ou equivalente para substituir a busca linear exigida.
- Usar apenas dados fictícios. Não publicar placas reais ou dados pessoais no GitHub.

### Git e documentação

- Criar repositório Git desde a primeira etapa, antes da implementação.
- Versionar entregas pequenas e funcionais; usar commits que descrevam uma alteração. Exemplos: `docs: add project specification`, `feat: implement waiting queue`, `fix: prevent duplicate plates`, `test: document full parking scenario`.
- Ignorar `data/state.json` e outros arquivos locais desnecessários com `.gitignore`; manter `data/.gitkeep` para preservar a pasta vazia.
- Atualizar o README conforme as funcionalidades forem concluídas. Não marcar o que ainda não funciona.
- Registrar testes manuais (entrada, resultado esperado, resultado observado e situação) em `docs/tests.md` ao final. Testes automatizados são bônus, não obrigação.

## 7. Estrutura inicial sugerida

```text
parkflow/
├── public/
│   ├── index.php       # entrada e navegação web
│   └── assets/
│       └── style.css   # aparência
├── views/
│   ├── dashboard.php   # painel inicial
│   ├── queue.php       # cadastro e fila
│   ├── parking.php     # mapa, busca e saída
│   ├── history.php     # histórico e desfazer
│   └── reports.php     # relatórios
├── src/
│   ├── queue.php       # operações da fila
│   ├── parking.php     # matriz, chamadas, buscas e saídas
│   ├── history.php     # pilha e desfazer
│   ├── reports.php     # relatórios e ordenação
│   └── storage.php     # leitura e gravação JSON
├── data/
│   └── .gitkeep
├── docs/
│   └── challenge.md
├── .gitignore
└── README.md
```

Criar arquivos aos poucos. A divisão é sugerida e pode ser ajustada com justificativa. `data/state.json` será gerado pela aplicação. Usar a pasta `public/` como raiz do servidor, mantendo os dados e módulos fora do acesso direto pelo navegador.

## 8. Cronograma e entregas incrementais

A regra é terminar e testar uma etapa antes de começar a próxima. O cronograma é sugerido, não uma data-limite real.

| Etapa | Dias | Trabalho | Critério para avançar |
| --- | --- | --- | --- |
| 0 — Planejamento | 1 | Criar repositório, desenhar estado, fluxo e telas. | Explicar as estruturas principais sem código. |
| 1 — Interface inicial | 2 | Iniciar servidor, criar painel e navegação HTML/CSS com dados fictícios. | Navegador abre o painel e permite navegar. |
| 2 — Fila e JSON básico | 3–4 | Implementar carregamento e gravação mínimos, cadastro POST, validações e listagem FIFO. | Três veículos ficam na ordem correta após recarregar; inválidos são recusados. |
| 3 — Matriz e chamada | 5–6 | Criar mapa dinâmico, verificar disponibilidade e chamar o próximo. | Primeiros veículos ocupam A1, A2; lotação não perde veículo. |
| 4 — Busca e saída | 7–8 | Buscar em fila/vagas, registrar saída e liberar vaga. Registrar saída na pilha. | Busca informa posição certa; saída libera a vaga e não chama ninguém. |
| 5 — Pilha e desfazer | 9 | Listar histórico e desfazer última saída, com bloqueios. | LIFO funciona; falhas não alteram estado. |
| 6 — Ordenação e relatório | 10–11 | Bubble Sort, vetor de contagens e soma recursiva; renderizar relatório. | Ordem correta sem alterar mapa; livres + ocupadas = 12. |
| 7 — Confiabilidade | 12 | Reforçar validação do JSON, falhas de escrita, GET/POST, redirecionamento e escape HTML. | Estado permanece; arquivo corrompido não é sobrescrito; atualizar não repete cadastro. |
| 8 — Qualidade e entrega | 13–14 | Revisar código, testar casos extremos, atualizar README e enviar commits. | Testes registrados, repositório compreensível e código explicável pelo autor. |

Na etapa 1, usar somente dados fictícios para visualizar a interface. A partir da etapa 2, carregar e salvar o estado a cada operação pertinente: variáveis PHP não persistem entre requisições. Na etapa 7, consolidar o tratamento de erros e revisar a consistência entre fila e matriz. Testes de lógica isolados em memória são permitidos, mas não substituem a integração web. O prazo de 14 dias é sugerido.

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
- Na revisão, explicar o problema e solicitar que o aluno faça a correção antes de avaliar novamente.
- Ao finalizar cada etapa, o aluno deve conseguir explicar o que acontece com os dados e por quê.

## 13. Evoluções opcionais, somente depois da versão 1

Cobrança por tempo, reservas, busca binária sobre uma lista previamente ordenada, testes automatizados ou relatórios adicionais. Não fazem parte da avaliação obrigatória.

## Referências

- [PHP-FIG: PSR-1](https://www.php-fig.org/psr/psr-1/)
- [PHP-FIG: PSR-12](https://www.php-fig.org/psr/psr-12/)
- [PHP-FIG: PER Coding Style](https://www.php-fig.org/per/coding-style/)
- [GitHub Docs: About READMEs](https://docs.github.com/en/repositories/managing-your-repositorys-settings-and-features/customizing-your-repository/about-readmes)
- [Git: Recording Changes](https://git-scm.com/book/en/v2/Git-Basics-Recording-Changes-to-the-Repository)
