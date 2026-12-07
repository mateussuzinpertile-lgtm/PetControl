<h1 align="center">🐾 Dog Pet Shop</h1>

<p align="center">
  <strong>Sistema web de gerenciamento para Pet Shop</strong><br/>
  Organizando atendimentos, tutores, pets, produtos e rotinas do negócio em um só lugar.
</p>

<p align="center">
  <img src="https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white" />
  <img src="https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white" />
  <img src="https://img.shields.io/badge/JavaScript-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black" />
  <img src="https://img.shields.io/badge/Bootstrap-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white" />
  <img src="https://img.shields.io/badge/Arquitetura-MVC-263238?style=for-the-badge" />
</p>

---

## 📖 Sobre o projeto

O **Dog Pet Shop** é um sistema web desenvolvido para apoiar o gerenciamento de um estabelecimento do segmento pet. A proposta é reunir em uma única aplicação as principais rotinas administrativas, facilitando o acesso às informações e a organização dos atendimentos.

O sistema utiliza **PHP** no back-end e **MySQL** para armazenamento dos dados, seguindo uma estrutura baseada no padrão arquitetural **MVC (Model-View-Controller)**. No front-end, utiliza HTML, CSS, JavaScript e Bootstrap para construir uma interface simples e organizada.

Além dos módulos administrativos, o projeto apresenta uma área de loja virtual para exibição dos produtos cadastrados.

---

## 🖥️ Telas do sistema

### 📊 Dashboard administrativo

Painel inicial com indicadores do Pet Shop, apresentando informações como quantidade de pets e tutores cadastrados, produtos, consultas, agendamentos, estoque, pedidos e faturamento. Os gráficos permitem acompanhar visualmente os dados exibidos pelo sistema.

<p align="center">
  <img src="docs/images/dashboard.webp" alt="Dashboard do Dog Pet Shop" width="100%" />
</p>

### 📅 Agenda de atendimentos

Calendário para visualizar os compromissos registrados e acompanhar os agendamentos por mês, semana ou dia.

<p align="center">
  <img src="docs/images/agenda.webp" alt="Agenda de atendimentos" width="100%" />
</p>

### 🛒 Loja Pet Shop

Vitrine de produtos cadastrados no estoque, com campo de busca, apresentação de preço e disponibilidade, além da opção de adicionar itens ao carrinho.

<p align="center">
  <img src="docs/images/ecommerce.webp" alt="Loja virtual do Pet Shop" width="100%" />
</p>

### 📝 Cadastro de agendamento

Formulário para registrar atendimentos, relacionando pet, tutor, veterinário e serviço, com definição de data, horário, duração e observações.

<p align="center">
  <img src="docs/images/novo-agendamento.webp" alt="Formulário de agendamento" width="100%" />
</p>

### 👤 Perfil do usuário

Área para visualizar e personalizar os dados da conta, incluindo nome completo, e-mail, telefone e alteração de senha.

<p align="center">
  <img src="docs/images/perfil.webp" alt="Perfil do usuário" width="100%" />
</p>

---

## ⚙️ Funcionalidades e módulos

| Módulo | Descrição |
|---|---|
| 🏠 **Dashboard** | Indicadores e gráficos para acompanhamento das informações do Pet Shop. |
| 👥 **Tutores** | Cadastro, consulta, edição e organização dos responsáveis pelos animais. |
| 🐶 **Pets** | Gerenciamento dos animais e vínculo com seus tutores. |
| 🩺 **Consultas** | Registro e consulta de informações relacionadas aos atendimentos veterinários. |
| 📅 **Agenda** | Visualização do calendário e registro de agendamentos. |
| 📦 **Produtos** | Cadastro e gerenciamento de produtos e informações de estoque. |
| 📈 **Relatórios** | Área destinada à consulta de informações administrativas. |
| 👤 **Usuário** | Visualização e personalização dos dados do perfil. |
| 🛍️ **E-commerce** | Vitrine de produtos, pesquisa e interface de carrinho. |

> **Observação:** as imagens representam telas da aplicação. A existência de uma interface não significa, por si só, que todos os fluxos estejam totalmente integrados. O checkout e a integração com meios de pagamento, por exemplo, não são demonstrados nas telas apresentadas.

---

## 🧰 Tecnologias utilizadas

### 💻 Back-end
- **PHP** — lógica da aplicação e processamento das requisições.
- **MySQL / MariaDB** — banco de dados relacional.
- **MySQLi** — comunicação entre PHP e banco de dados.

### 🎨 Front-end
- **HTML5** — estrutura das páginas.
- **CSS3** — estilização e identidade visual.
- **JavaScript** — interatividade.
- **Bootstrap 5** — componentes e construção de interfaces responsivas.
- **Bootstrap Icons** — ícones da interface.
- **Chart.js** — gráficos e visualização de indicadores.
- **FullCalendar** — calendário de agendamentos.

### 🛠️ Ferramentas
- **Laragon** — ambiente de desenvolvimento local.
- **phpMyAdmin** — administração do banco de dados.
- **Visual Studio Code** — editor de código.
- **Git** — controle de versão.
- **GitHub** — hospedagem do repositório.

---

## 🏗️ Arquitetura do projeto

O sistema utiliza uma organização baseada no padrão **MVC**, separando as responsabilidades da aplicação:

| Camada | Responsabilidade |
|---|---|
| **Models** | Operações relacionadas aos dados e comunicação com o banco. |
| **Views** | Páginas, formulários e componentes apresentados ao usuário. |
| **Controllers** | Recebimento das requisições e coordenação das ações do sistema. |
| **Databases** | Scripts SQL utilizados para estruturar o banco de dados. |

### 📁 Organização geral

```text
Dog-PetShop/
│
├── config.php
├── index.php
│
├── controllers/
│   └── arquivos de controle
│
├── models/
│   └── classes e operações de dados
│
├── views/
│   └── páginas e componentes
│
├── databases/
│   └── scripts SQL
│
└── img/
    └── imagens e identidade visual
```

---

## 🚀 Como executar o projeto

### 1. Requisitos

- PHP compatível com a versão utilizada no projeto.
- MySQL ou MariaDB.
- Apache.
- Laragon ou ambiente local equivalente.
- Navegador atualizado.

### 2. Clonar o repositório

```bash
git clone https://github.com/SEU-USUARIO/SEU-REPOSITORIO.git
```

### 3. Configurar o ambiente

Coloque a pasta do projeto no diretório do Laragon:

```text
C:\laragon\www\
```

### 4. Configurar o banco de dados

1. Inicie o Apache e o MySQL pelo Laragon.
2. Acesse o phpMyAdmin.
3. Crie o banco de dados esperado pelo projeto.
4. Importe o script SQL disponível na pasta `databases`, caso esteja incluído no repositório.

### 5. Ajustar a conexão

Confira o arquivo `config.php` e configure host, usuário, senha e nome do banco de dados conforme seu ambiente local.

🔒 **Importante:** não envie senhas, tokens ou credenciais privadas para o GitHub.

### 6. Acessar no navegador

```text
http://localhost/NOME-DA-PASTA/
```

> Os nomes do banco, scripts SQL e parâmetros de conexão devem corresponder aos arquivos reais do projeto.

---

## 🎯 Objetivos de desenvolvimento

- Aplicar conceitos de desenvolvimento de sistemas web.
- Praticar a arquitetura MVC.
- Integrar PHP com banco de dados relacional.
- Desenvolver operações CRUD.
- Trabalhar com relacionamentos entre tabelas.
- Construir interfaces utilizando HTML, CSS, JavaScript e Bootstrap.
- Apresentar indicadores por meio de gráficos e calendário.
- Utilizar Git e GitHub no versionamento do código.

---

## 🔭 Melhorias e próximos passos

- Aprimorar os indicadores e filtros do dashboard.
- Expandir os relatórios administrativos e financeiros.
- Evoluir o controle de estoque e histórico de movimentações.
- Completar o fluxo de compras do e-commerce.
- Implementar gerenciamento de pedidos e checkout.
- Avaliar integração com meios de pagamento.
- Reforçar validações, permissões e segurança.
- Adicionar testes e documentação técnica.

---

## 👨‍💻 Desenvolvimento

Projeto desenvolvido como aplicação prática de conhecimentos em **Desenvolvimento de Sistemas**, envolvendo programação back-end, desenvolvimento front-end, banco de dados e organização de aplicações web.

<p align="center">
  <img src="https://img.shields.io/badge/Projeto-Dog%20Pet%20Shop-263238?style=for-the-badge&logo=github" />
  <img src="https://img.shields.io/badge/Status-Em%20desenvolvimento-orange?style=for-the-badge" />
</p>

<p align="center">
  <i>“Tecnologia e organização para cuidar melhor dos pets.”</i> 🐾
</p>
