# ParkFlow — Sistema de Gerenciamento de Estacionamento

> Projeto individual de lógica de programação em PHP. **Status: em desenvolvimento.**

O ParkFlow é um projeto educacional que propõe o gerenciamento de um pequeno estacionamento por meio de uma interface web local. O objetivo é aplicar estruturas de dados, algoritmos, modularização, persistência local e boas práticas de desenvolvimento sem depender de frameworks ou bancos de dados.

## Objetivos de aprendizagem

- Modelar problemas reais e dividir requisitos em pequenas entregas.
- Utilizar filas (FIFO), pilhas (LIFO), vetores e matrizes.
- Implementar busca linear, Bubble Sort e uma operação recursiva.
- Trabalhar com funções, procedimentos, validação e arquivos JSON.
- Organizar o código, versionar alterações com Git e testar regras de negócio.

## Funcionalidades planejadas

- [ ] Cadastrar veículos na fila de espera.
- [ ] Chamar o próximo veículo e alocá-lo em uma vaga livre.
- [ ] Consultar o mapa de vagas de três setores, com quatro vagas cada.
- [ ] Buscar veículos ativos por placa.
- [ ] Registrar a saída de um veículo.
- [ ] Consultar o histórico e desfazer a última saída, quando possível.
- [ ] Listar veículos estacionados em ordem alfabética de placa.
- [ ] Exibir estatísticas de ocupação e de espera.
- [ ] Salvar e restaurar o estado local em JSON.

## Tecnologias e ferramentas

- PHP 8.x (procedural)
- HTML5 e CSS3
- Servidor web local (PHP integrado ou XAMPP)
- JSON
- Git e GitHub
- Visual Studio Code

Não requer banco de dados, JavaScript, Composer, frameworks ou dependências externas.

## Estrutura planejada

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

A estrutura acima representa a arquitetura adotada; alguns arquivos ainda estão pendentes. O Dashboard estático e a persistência básica foram desenvolvidos; as funcionalidades completas e seus testes ainda estão em andamento. `data/state.json` é gerado pela aplicação e não deve ser versionado.

## Como executar (após a implementação)

1. Clone o repositório ou baixe os arquivos.
2. Abra o PowerShell na raiz do projeto e verifique o PHP com `php -v`.
3. Inicie o servidor local: `php -S localhost:8000 -t public`.
4. Abra [http://localhost:8000](http://localhost:8000) no navegador.

Se o PHP não estiver no PATH e o XAMPP estiver instalado no caminho padrão do Windows, execute `& "C:\xampp\php\php.exe" -S localhost:8000 -t public` no PowerShell. Não é necessário iniciar o Apache para usar esse servidor. Encerre-o com `Ctrl+C`.

A aplicação é educacional, local e destinada a um único usuário. Apenas `public/` deve ser exposta pelo servidor; `data/`, `src/` e `views/` permanecem fora da raiz pública. Não publicar o servidor de desenvolvimento na internet.

## Regras principais

- O estacionamento possui 12 vagas e utiliza a ordem de chegada.
- Um veículo não pode ocupar duas vagas nem estar simultaneamente estacionado e na fila.
- A placa identifica o veículo ativo e deve ser normalizada e validada.
- A saída libera a vaga e registra a operação no histórico.
- Uma saída só pode ser desfeita quando sua vaga original estiver livre e o veículo não estiver ativo.
- Os dados devem permanecer disponíveis após o encerramento do programa.

## Desenvolvimento e qualidade

O código será desenvolvido de forma procedural e modular, com nomes em inglês, mensagens em português, indentação de quatro espaços, funções pequenas e commits descritivos. As convenções são inspiradas em PSR-1 e PSR-12/PER Coding Style e adaptadas ao escopo educacional.

O HTML e CSS podem ser produzidos com auxílio de IA; a lógica PHP, o tratamento de formulários, a integração dinâmica e a persistência serão desenvolvidos pelo aluno com mentoria por pistas. O projeto não exige design profissional para aprovação.

A validação será realizada com cenários de teste manuais registrados no projeto, incluindo filas vazias, estacionamento lotado, placas repetidas, histórico vazio e recuperação de estado.

## Documentação

A especificação técnica, requisitos, critérios de aceitação e barema estão em [docs/challenge.md](docs/challenge.md). A modelagem, arquitetura e roteiro autônomo estão em [docs/planning.md](docs/planning.md). As evidências de teste serão registradas em `docs/tests.md`.

## Referências

- [Manual do PHP](https://www.php.net/manual/pt_BR/)
- [PHP-FIG — PSR-1](https://www.php-fig.org/psr/psr-1/)
- [PHP-FIG — PSR-12](https://www.php-fig.org/psr/psr-12/)
- [PHP-FIG — PER Coding Style](https://www.php-fig.org/per/coding-style/)
- [Git — Recording Changes to the Repository](https://git-scm.com/book/en/v2/Git-Basics-Recording-Changes-to-the-Repository)

## Autor

João Pedro Barreto — estudante de Desenvolvimento de Sistemas no SENAI.
