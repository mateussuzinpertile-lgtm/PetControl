
<?php
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    if (isset($_SESSION['user'])) {
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Pet Shop</title>

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
          rel="stylesheet"
          integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
          crossorigin="anonymous">

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>

    <!-- FullCalendar -->
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.js"></script>

    <style>

        body {
            min-height: 100vh;
            padding-top: 76px;
        }

        /* Cabeçalho */
        .navbar {
            min-height: 76px;
            padding: 5px 15px;
        }

        /* Logo Pet Shop */
        .logo-petshop-navbar {
            display: block;
            width: 100px;
            height: 66px;
            object-fit: contain;
            border-radius: 5px;
        }

        .navbar-brand {
            display: flex;
            align-items: center;
            padding: 0;
            margin: 0;
        }

        /* Menu lateral */
        .sidebar {
            min-height: calc(100vh - 76px);
            box-shadow: 4px 0 12px rgba(0, 0, 0, 0.08);
        }

        .navbar-nav .nav-link {
            display: none;
        }

        .accordion {
            width: 100%;
        }

        .accordion-button,
        .accordion-body .nav-link {
            transition: background-color 0.2s ease, color 0.2s ease;
            box-shadow: none !important;
            outline: none !important;
        }

        .accordion-button:focus,
        .accordion-body .nav-link:focus {
            box-shadow: none !important;
            outline: none !important;
        }

        .accordion-button:hover,
        .accordion-body .nav-link {
            background-color: #e9ecef;
            color: #212529;
        }

        .accordion-body .nav-link:hover {
            background-color: #dee2e6;
        }

        /* Calendário */
        #calendar {
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        }

        .fc-toolbar-title {
            font-size: 1.4rem !important;
            font-weight: bold;
        }

        main.main-content {
            margin-left: 290px !important;
        }

        /* Responsividade */
        @media (min-width: 768px) {

            .sidebar {
                position: fixed;
                top: 76px;
                bottom: 0;
                left: 0;
                width: 260px;
                z-index: 100;
                overflow-y: auto;
            }

            .main-content {
                margin-left: 240px;
            }
        }

        @media (max-width: 767px) {

            .logo-petshop-navbar {
                width: 90px;
                height: 62px;
            }

        }

    </style>

</head>

<body>

    <!-- Barra superior -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">

        <div class="container-fluid">

            <!-- Logo original do Pet Shop -->
            <a class="navbar-brand"
               href="main.php"
               aria-label="Dog Pet Shop - Início">

                <img
                    src="../img/image.png"
                    alt="Dog Pet Shop"
                    class="logo-petshop-navbar"
                >

            </a>

            <!-- Botão do menu mobile -->
            <button
                class="btn btn-outline-light d-md-none me-2"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#sidebarMenu"
                aria-controls="sidebarMenu"
                aria-expanded="false"
                aria-label="Abrir menu lateral">

                <i class="bi bi-list"></i>
                Menu

            </button>

        </div>

    </nav>

    <!-- Estrutura principal -->
    <div class="container-fluid">

        <div class="row">

            <!-- Menu lateral -->
            <nav id="sidebarMenu"
                 class="col-md-3 col-lg-2 d-md-block bg-light sidebar collapse">

                <div class="position-sticky pt-3">

                    <div class="accordion" id="sidebarAccordion">

                        <!-- Início -->
                        <div class="accordion-item border-0">

                            <h2 class="accordion-header bilu"
                                style="background-color: #dadada; border-right: 4px solid #3b3b3b;">

                                <a class="nav-link px-3 py-2"
                                   href="../index.php"
                                   style="text-decoration: none; font-size: 1.1rem;">

                                    <span class="me-2">
                                        <i class="bi bi-house-door-fill"></i>
                                    </span>

                                    Início

                                </a>

                            </h2>

                        </div>

                        <!-- Tutores -->
                        <div class="accordion-item border-0">

                            <h2 class="accordion-header">

                                <button class="accordion-button collapsed py-2 px-3"
                                        type="button"
                                        data-bs-toggle="collapse"
                                        data-bs-target="#collapsePessoas"
                                        aria-expanded="false"
                                        aria-controls="collapsePessoas">

                                    <span class="me-2">
                                        <i class="bi bi-people-fill"></i>
                                    </span>

                                    Tutores

                                </button>

                            </h2>

                            <div id="collapsePessoas"
                                 class="accordion-collapse collapse"
                                 data-bs-parent="#sidebarAccordion">

                                <div class="accordion-body p-0">

                                    <a class="nav-link px-3 py-2"
                                       href="listar_tutores.php">

                                        <span class="me-2">
                                            <i class="bi bi-list"></i>
                                        </span>

                                        Listar Tutores

                                    </a>

                                    <a class="nav-link px-3 py-2"
                                       href="novo_tutor.php">

                                        <span class="me-2">
                                            <i class="bi bi-plus-circle"></i>
                                        </span>

                                        Novo Tutor

                                    </a>

                                </div>

                            </div>

                        </div>

                        <!-- Pets -->
                        <div class="accordion-item border-0">

                            <h2 class="accordion-header">

                                <button class="accordion-button collapsed py-2 px-3"
                                        type="button"
                                        data-bs-toggle="collapse"
                                        data-bs-target="#collapsePets"
                                        aria-expanded="false"
                                        aria-controls="collapsePets">

                                    <span class="me-2">
                                        <i class="bi bi-android"></i>
                                    </span>

                                    Pets

                                </button>

                            </h2>

                            <div id="collapsePets"
                                 class="accordion-collapse collapse"
                                 data-bs-parent="#sidebarAccordion">

                                <div class="accordion-body p-0">

                                    <a class="nav-link px-3 py-2"
                                       href="listar_pets.php">

                                        <span class="me-2">
                                            <i class="bi bi-list"></i>
                                        </span>

                                        Listar Pets

                                    </a>

                                    <a class="nav-link px-3 py-2"
                                       href="novo_pet.php">

                                        <span class="me-2">
                                            <i class="bi bi-plus-circle"></i>
                                        </span>

                                        Novo Pet

                                    </a>

                                </div>

                            </div>

                        </div>

                        <!-- Consultas -->
                        <div class="accordion-item border-0">

                            <h2 class="accordion-header">

                                <button class="accordion-button collapsed py-2 px-3"
                                        type="button"
                                        data-bs-toggle="collapse"
                                        data-bs-target="#collapseProdutos"
                                        aria-expanded="false"
                                        aria-controls="collapseProdutos">

                                    <span class="me-2">
                                        <i class="bi bi-journal-medical"></i>
                                    </span>

                                    Consultas

                                </button>

                            </h2>

                            <div id="collapseProdutos"
                                 class="accordion-collapse collapse"
                                 data-bs-parent="#sidebarAccordion">

                                <div class="accordion-body p-0">

                                    <a class="nav-link px-3 py-2"
                                       href="listar_consultas.php">

                                        <span class="me-2">
                                            <i class="bi bi-list"></i>
                                        </span>

                                        Listar Consultas

                                    </a>

                                    <a class="nav-link px-3 py-2"
                                       href="nova_consulta.php">

                                        <span class="me-2">
                                            <i class="bi bi-plus-circle"></i>
                                        </span>

                                        Nova Consulta

                                    </a>

                                </div>

                            </div>

                        </div>

                        <!-- Agenda -->
                        <div class="accordion-item border-0">

                            <h2 class="accordion-header">

                                <button class="accordion-button collapsed py-2 px-3"
                                        type="button"
                                        data-bs-toggle="collapse"
                                        data-bs-target="#collapseVendas"
                                        aria-expanded="false"
                                        aria-controls="collapseVendas">

                                    <span class="me-2">
                                        <i class="bi bi-calendar-week"></i>
                                    </span>

                                    Agenda

                                </button>

                            </h2>

                            <div id="collapseVendas"
                                 class="accordion-collapse collapse"
                                 data-bs-parent="#sidebarAccordion">

                                <div class="accordion-body p-0">

                                    <a class="nav-link px-3 py-2"
                                       href="agendamentos.php">

                                        <span class="me-2">
                                            <i class="bi bi-list"></i>
                                        </span>

                                        Agendamentos

                                    </a>

                                    <a class="nav-link px-3 py-2"
                                       href="novo_agendamento.php">

                                        <span class="me-2">
                                            <i class="bi bi-plus-circle"></i>
                                        </span>

                                        Novo Agendamento

                                    </a>

                                </div>

                            </div>

                        </div>

                        <!-- Produtos -->
                        <div class="accordion-item border-0">

                            <h2 class="accordion-header">

                                <button class="accordion-button collapsed py-2 px-3"
                                        type="button"
                                        data-bs-toggle="collapse"
                                        data-bs-target="#collapseProdutos2"
                                        aria-expanded="false"
                                        aria-controls="collapseProdutos2">

                                    <span class="me-2">
                                        <i class="bi bi-box-seam"></i>
                                    </span>

                                    Produtos

                                </button>

                            </h2>

                            <div id="collapseProdutos2"
                                 class="accordion-collapse collapse"
                                 data-bs-parent="#sidebarAccordion">

                                <div class="accordion-body p-0">

                                    <a class="nav-link px-3 py-2"
                                       href="listar_produtos.php">

                                        <span class="me-2">
                                            <i class="bi bi-list"></i>
                                        </span>

                                        Produtos

                                    </a>

                                    <a class="nav-link px-3 py-2"
                                       href="novo_produto.php">

                                        <span class="me-2">
                                            <i class="bi bi-plus-circle"></i>
                                        </span>

                                        Novo Produto

                                    </a>

                                    <a class="nav-link px-3 py-2"
                                       href="ecommerce.php">

                                        <span class="me-2">
                                            <i class="bi bi-cart4"></i>
                                        </span>

                                        E-commerce

                                    </a>

                                    <a class="nav-link px-3 py-2"
                                       href="pedidos.php">

                                        <span class="me-2">
                                            <i class="bi bi-bag-check"></i>
                                        </span>

                                        Pedidos

                                    </a>

                                </div>

                            </div>

                        </div>

                        <!-- Relatórios -->
                        <div class="accordion-item border-0">

                            <h2 class="accordion-header">

                                <button class="accordion-button collapsed py-2 px-3"
                                        type="button"
                                        data-bs-toggle="collapse"
                                        data-bs-target="#collapseRelatorios"
                                        aria-expanded="false"
                                        aria-controls="collapseRelatorios">

                                    <span class="me-2">
                                        <i class="bi bi-bar-chart-line-fill"></i>
                                    </span>

                                    Relatórios

                                </button>

                            </h2>

                            <div id="collapseRelatorios"
                                 class="accordion-collapse collapse"
                                 data-bs-parent="#sidebarAccordion">

                                <div class="accordion-body p-0">

                                    <a class="nav-link px-3 py-2"
                                       href="relatorios.php">

                                        <span class="me-2">
                                            <i class="bi bi-cash-coin"></i>
                                        </span>

                                        Geral

                                    </a>

                                </div>

                            </div>

                        </div>

                        <!-- Usuário -->
                        <div class="accordion-item border-0">

                            <h2 class="accordion-header">

                                <button class="accordion-button collapsed py-2 px-3"
                                        type="button"
                                        data-bs-toggle="collapse"
                                        data-bs-target="#collapseUsuario"
                                        aria-expanded="false"
                                        aria-controls="collapseUsuario">

                                    <span class="me-2">
                                        <i class="bi bi-person-fill"></i>
                                    </span>

                                    Usuário

                                </button>

                            </h2>

                            <div id="collapseUsuario"
                                 class="accordion-collapse collapse"
                                 data-bs-parent="#sidebarAccordion">

                                <div class="accordion-body p-0">

                                    <a class="nav-link px-3 py-2"
                                       href="perfil.php">

                                        <span class="me-2">
                                            <i class="bi bi-person-circle"></i>
                                        </span>

                                        Perfil

                                    </a>

                                    <a class="btn btn-outline-danger btn-sm w-100 rounded-pill mt-5"
                                       href="../controllers/logout.php">

                                        <span class="me-2">
                                            <i class="bi bi-box-arrow-left"></i>
                                        </span>

                                        Sair

                                    </a>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </nav>

<?php
    } else {
        header("Location: views/login.php");
        exit();
    }
?>
