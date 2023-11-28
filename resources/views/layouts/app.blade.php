<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="keywords" content="">
    <meta name="author" content="">
    <meta name="robots" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="W3crm:Customer Relationship Management Admin Bootstrap 5 Template">
    <meta property="og:title" content="W3crm:Customer Relationship Management Admin Bootstrap 5 Template">
    <meta property="og:description" content="W3crm:Customer Relationship Management Admin Bootstrap 5 Template">
    <meta property="og:image" content="https://w3crm.dexignzone.com/xhtml/social-image.png">
    <meta name="format-detection" content="telephone=no">

    <!-- PAGE TITLE HERE -->
    <title>Maxclean</title>

    <!-- FAVICONS ICON -->
    <link rel="shortcut icon" type="image/png" href="images/favicon.png">
    <link href="tema/css2?family=Material+Icons" rel="stylesheet">
    <link href="tema/xhtml/vendor/datatables/css/jquery.dataTables.min.css" rel="stylesheet">
    <link href="tema/xhtml/vendor/bootstrap-select/dist/css/bootstrap-select.min.css" rel="stylesheet">
    <link href="tema/xhtml/css/style.css" rel="stylesheet">

    <link rel="stylesheet" href="tema/xhtml/vendor/select2/css/select2.min.css">



    @livewireStyles

</head>

<body>

    <style>
        .select2-selection {
            padding: 5px !important;
            height: 40px !important;
        }
    </style>



    <!--*******************
        Preloader start
    ********************-->



    <!--*******************
    Preloader end
********************-->

    <!--**********************************
    Main wrapper start
***********************************-->
    <div id="main-wrapper">

        <!--**********************************
        Nav header start
    ***********************************-->
        <div class="nav-header">
            <a href="/tablero" class="brand-logo">
                <h3 style="color: #fff">MAXCLEAN</h3>
            </a>
            <div class="nav-control">
                <div class="hamburger">
                    <span class="line"></span>
                    <span class="line"></span>
                    <span class="line"></span>
                </div>
            </div>
        </div>
        <!--**********************************
        Nav header end
    ***********************************-->



        <!--**********************************
        Header start
    ***********************************-->
        <div class="header">
            <div class="header-content">
                <nav class="navbar navbar-expand">
                    <div class="collapse navbar-collapse justify-content-between">
                        <div class="header-left">

                        </div>
                        <ul class="navbar-nav header-right">


                            <li class="nav-item dropdown notification_dropdown">
                                <a class="nav-link bell dz-fullscreen" href="javascript:void(0);">
                                    <svg id="icon-full" viewbox="0 0 24 24" width="20" height="20"
                                        stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round"
                                        stroke-linejoin="round" class="css-i6dzq1">
                                        <path
                                            d="M8 3H5a2 2 0 0 0-2 2v3m18 0V5a2 2 0 0 0-2-2h-3m0 18h3a2 2 0 0 0 2-2v-3M3 16v3a2 2 0 0 0 2 2h3"
                                            style="stroke-dasharray: 37, 57; stroke-dashoffset: 0;"></path>
                                    </svg>
                                    <svg id="icon-minimize" width="20" height="20" viewbox="0 0 24 24"
                                        fill="none" stroke="A098AE" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" class="feather feather-minimize">
                                        <path
                                            d="M8 3v3a2 2 0 0 1-2 2H3m18 0h-3a2 2 0 0 1-2-2V3m0 18v-3a2 2 0 0 1 2-2h3M3 16h3a2 2 0 0 1 2 2v3"
                                            style="stroke-dasharray: 37, 57; stroke-dashoffset: 0;"></path>
                                    </svg>
                                </a>
                            </li>
                            <li class="nav-item ps-3">
                                <div class="dropdown header-profile2">
                                    <a class="nav-link" href="javascript:void(0);" role="button"
                                        data-bs-toggle="dropdown" aria-expanded="false">
                                        <div class="header-info2 d-flex align-items-center">
                                            <div class="header-media">
                                                <img src="imagenes/maxclean.jpeg" alt="">
                                            </div>
                                            <div class="header-info">

                                                @if (Auth::user())
                                                    <h6>{{ Auth::user()->name }}</h6>
                                                    <p>{{ Auth::user()->email }}</p>
                                                @else
                                                    <p>Usuario no autenticado</p>
                                                @endif



                                            </div>

                                        </div>
                                    </a>
                                    <div class="dropdown-menu dropdown-menu-end" style="">
                                        <div class="card border-0 mb-0">
                                            <div class="card-header py-2">
                                                <div class="products">
                                                    <img src="imagenes/maxclean.jpeg" class="avatar avatar-md"
                                                        alt="">
                                                    <div>
                                                        @if (Auth::user())
                                                            <h6>{{ Auth::user()->name }}</h6>
                                                            <p>{{ Auth::user()->email }}</p>
                                                        @else
                                                            <p>Usuario no autenticado</p>
                                                        @endif

                                                    </div>
                                                </div>
                                            </div>

                                            <div class="card-footer px-0 py-2">

                                                <a href="/login" class="dropdown-item ai-icon">
                                                    <svg class="profle-logout" xmlns="http://www.w3.org/2000/svg"
                                                        width="18" height="18" viewbox="0 0 24 24"
                                                        fill="none" stroke="#ff7979" stroke-width="2"
                                                        stroke-linecap="round" stroke-linejoin="round">
                                                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                                                        <polyline points="16 17 21 12 16 7"></polyline>
                                                        <line x1="21" y1="12" x2="9"
                                                            y2="12"></line>
                                                    </svg>
                                                    <span class="ms-2 text-danger">Salir </span>
                                                </a>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </li>
                        </ul>
                    </div>
                </nav>
            </div>
        </div>

        <!--**********************************
        Header end ti-comment-alt
    ***********************************-->

        <!--**********************************
        Sidebar start
    ***********************************-->
        <div class="deznav">
            <div class="deznav-scroll">
                <ul class="metismenu" id="menu">
                    <li class="menu-title">MAXCLEAN</li>

                    @if (Auth::user()->rol_id == 1 || Auth::user()->rol_id == 2)
                        <li><a class="" href="/tablero" aria-expanded="false">
                                <div class="menu-icon">
                                    <svg width="20" height="20" viewbox="0 0 20 20" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M2.5 7.49999L10 1.66666L17.5 7.49999V16.6667C17.5 17.1087 17.3244 17.5326 17.0118 17.8452C16.6993 18.1577 16.2754 18.3333 15.8333 18.3333H4.16667C3.72464 18.3333 3.30072 18.1577 2.98816 17.8452C2.67559 17.5326 2.5 17.1087 2.5 16.6667V7.49999Z"
                                            stroke="#888888" stroke-linecap="round" stroke-linejoin="round"></path>
                                        <path d="M7.5 18.3333V10H12.5V18.3333" stroke="#888888" stroke-linecap="round"
                                            stroke-linejoin="round"></path>
                                    </svg>
                                </div>
                                <span class="nav-text">Tablero</span>
                            </a>

                        </li>
                    @endif

                    @if (Auth::user()->rol_id == 1 || Auth::user()->rol_id == 2)
                        <li><a class="" href="/categorias" aria-expanded="false">
                                <div class="menu-icon">
                                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path d="M3 15H6V7H3V15ZM8 15H11V3H8V15ZM13 15H16V10H13V15Z" stroke="#888888"
                                            stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>

                                </div>
                                <span class="nav-text">Categorías</span>
                            </a>

                        </li>
                    @endif


                    @if (Auth::user()->rol_id == 1 || Auth::user()->rol_id == 2)
                        <li><a href="/marcas" class="" aria-expanded="false">
                                <div class="menu-icon">
                                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M4.16666 3.33334H15.8333C16.2753 3.33334 16.6992 3.50893 17.0118 3.82149C17.3243 4.13405 17.5 4.55797 17.5 5V15C17.5 15.442 17.3243 15.8659 17.0118 16.1785C16.6992 16.491 16.2753 16.6667 15.8333 16.6667H4.16666C3.72464 16.6667 3.30072 16.491 2.98816 16.1785C2.67559 15.8659 2.5 15.442 2.5 15V5C2.5 4.55797 2.67559 4.13405 2.98816 3.82149C3.30072 3.50893 3.72464 3.33334 4.16666 3.33334Z"
                                            stroke="#888888" stroke-linecap="round" stroke-linejoin="round" />
                                        <path d="M2.5 5H17.5" stroke="#888888" stroke-linecap="round"
                                            stroke-linejoin="round" />
                                        <path d="M12.5 7.5V12.5" stroke="#888888" stroke-linecap="round"
                                            stroke-linejoin="round" />
                                        <path d="M7.5 7.5V12.5" stroke="#888888" stroke-linecap="round"
                                            stroke-linejoin="round" />
                                    </svg>

                                </div>
                                <span class="nav-text">Marcas</span>
                            </a>
                        </li>
                    @endif

                    @if (Auth::user()->rol_id == 1 || Auth::user()->rol_id == 2 || Auth::user()->rol_id == 3)
                        <li><a class="has-arrow " href="/productos" aria-expanded="false">
                                <div class="menu-icon">
                                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path d="M16.6667 6.66666L10 2.5L3.33333 6.66666" stroke="#888888"
                                            stroke-linecap="round" stroke-linejoin="round" />
                                        <path
                                            d="M16.6667 13.3333V6.66666L10 10.8333L3.33333 6.66666V13.3333L10 17.5L16.6667 13.3333Z"
                                            stroke="#888888" stroke-linecap="round" stroke-linejoin="round" />
                                        <path d="M10 2.5V10.8333" stroke="#888888" stroke-linecap="round"
                                            stroke-linejoin="round" />
                                    </svg>

                                </div>
                                <span class="nav-text">Productos</span>
                            </a>
                            <ul aria-expanded="false">
                                <li><a href="/lista-producto">Lista de productos</a></li>
                                <li><a href="/nuevo-producto">Nuevo producto</a></li>
                                <li><a href="/unidad">Unidad</a></li>
                            </ul>
                        </li>
                    @endif



                    @if (Auth::user()->rol_id == 1)
                        <li><a class="has-arrow " href="/productos" aria-expanded="false">
                                <div class="menu-icon">
                                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <rect x="3" y="10" width="3" height="7" stroke="#888888"
                                            stroke-linecap="round" stroke-linejoin="round" />
                                        <rect x="8" y="7" width="3" height="10" stroke="#888888"
                                            stroke-linecap="round" stroke-linejoin="round" />
                                        <rect x="13" y="4" width="3" height="13" stroke="#888888"
                                            stroke-linecap="round" stroke-linejoin="round" />
                                        <path d="M1 3H4" stroke="#888888" stroke-linecap="round"
                                            stroke-linejoin="round" />
                                        <path d="M6 1H8" stroke="#888888" stroke-linecap="round"
                                            stroke-linejoin="round" />
                                        <path d="M10 3H13" stroke="#888888" stroke-linecap="round"
                                            stroke-linejoin="round" />
                                        <path d="M15 1H17" stroke="#888888" stroke-linecap="round"
                                            stroke-linejoin="round" />
                                    </svg>



                                </div>
                                <span class="nav-text">Ajustes de stock</span>
                            </a>
                            <ul aria-expanded="false">
                                <li><a href="/lista-ajustes">Lista de ajustes</a></li>
                                <li><a href="/nuevo-ajuste">Nuevo ajuste</a></li>

                            </ul>
                        </li>
                    @endif



                    @if (Auth::user()->rol_id == 1 || Auth::user()->rol_id == 2)
                        <li><a class="has-arrow " href="/productos" aria-expanded="false">
                                <div class="menu-icon">
                                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M3.33334 17.5H16.6667C17.1087 17.5 17.5326 17.3244 17.8452 17.0118C18.1577 16.6993 18.3333 16.2754 18.3333 15.8333V7.5C18.3333 7.05795 18.1577 6.63403 17.8452 6.32147C17.5326 6.0089 17.1087 5.83333 16.6667 5.83333H14.5833"
                                            stroke="#888888" stroke-linecap="round" stroke-linejoin="round" />
                                        <path
                                            d="M1.66666 5.83333H5.83333L8.33333 1.66666H11.6667L14.1667 5.83333H18.3333"
                                            stroke="#888888" stroke-linecap="round" stroke-linejoin="round" />
                                        <path
                                            d="M1.66666 5.83333V15.8333C1.66666 16.2754 1.84123 16.6993 2.15379 17.0118C2.46636 17.3244 2.89028 17.5 3.33333 17.5H16.6667"
                                            stroke="#888888" stroke-linecap="round" stroke-linejoin="round" />
                                        <path d="M5 10H6.66667" stroke="#888888" stroke-linecap="round"
                                            stroke-linejoin="round" />
                                        <path d="M13.3333 10H15" stroke="#888888" stroke-linecap="round"
                                            stroke-linejoin="round" />
                                        <path d="M10 7.5V12.5" stroke="#888888" stroke-linecap="round"
                                            stroke-linejoin="round" />
                                    </svg>


                                </div>
                                <span class="nav-text">Ventas</span>
                            </a>
                            <ul aria-expanded="false">
                                <li><a href="/lista-ventas">Lista de ventas</a></li>
                                <li><a href="/nueva-venta">Nueva venta</a></li>

                            </ul>
                        </li>
                    @endif

                    @if (Auth::user()->rol_id == 1 || Auth::user()->rol_id == 2)
                        <li><a class="has-arrow " href="/productos" aria-expanded="false">
                                <div class="menu-icon">
                                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M6.66666 17.5C7.1087 17.5 7.53262 17.3244 7.84518 17.0118C8.15774 16.6993 8.33332 16.2754 8.33332 15.8333C8.33332 15.3913 8.15774 14.9674 7.84518 14.6548C7.53262 14.3422 7.1087 14.1667 6.66666 14.1667C6.22462 14.1667 5.8007 14.3422 5.48814 14.6548C5.17558 14.9674 5 15.3913 5 15.8333C5 16.2754 5.17558 16.6993 5.48814 17.0118C5.8007 17.3244 6.22462 17.5 6.66666 17.5Z"
                                            stroke="#888888" stroke-linecap="round" stroke-linejoin="round" />
                                        <path
                                            d="M16.6667 17.5C17.1087 17.5 17.5326 17.3244 17.8452 17.0118C18.1577 16.6993 18.3333 16.2754 18.3333 15.8333C18.3333 15.3913 18.1577 14.9674 17.8452 14.6548C17.5326 14.3422 17.1087 14.1667 16.6667 14.1667C16.2246 14.1667 15.8007 14.3422 15.4881 14.6548C15.1756 14.9674 15 15.3913 15 15.8333C15 16.2754 15.1756 16.6993 15.4881 17.0118C15.8007 17.3244 16.2246 17.5 16.6667 17.5Z"
                                            stroke="#888888" stroke-linecap="round" stroke-linejoin="round" />
                                        <path
                                            d="M1.66666 1.66666H4.16666L6.66666 14.5833C6.70904 14.7849 6.79419 14.9752 6.9149 15.1418C7.03561 15.3083 7.18903 15.4474 7.36399 15.5499C7.53894 15.6523 7.73179 15.7157 7.92942 15.7364C8.12705 15.757 8.32528 15.7344 8.51166 15.6699L17.5 12.5"
                                            stroke="#888888" stroke-linecap="round" stroke-linejoin="round" />
                                        <path d="M16.6667 10H5.83333" stroke="#888888" stroke-linecap="round"
                                            stroke-linejoin="round" />
                                    </svg>
                                </div>
                                <span class="nav-text">Compras</span>
                            </a>
                            <ul aria-expanded="false">
                                <li><a href="/lista-compras">Lista de compras</a></li>
                                <li><a href="/nueva-compra">Nueva compra</a></li>
                            </ul>
                        </li>
                    @endif


                    @if (Auth::user()->rol_id == 1 || Auth::user()->rol_id == 2)
                        <li><a class="has-arrow " href="/productos" aria-expanded="false">
                                <div class="menu-icon">
                                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path d="M5 10H15" stroke="#888888" stroke-linecap="round"
                                            stroke-linejoin="round" />
                                        <path d="M5 10L8 7" stroke="#888888" stroke-linecap="round"
                                            stroke-linejoin="round" />
                                        <path d="M5 10L8 13" stroke="#888888" stroke-linecap="round"
                                            stroke-linejoin="round" />
                                    </svg>

                                </div>
                                <span class="nav-text">Devoluciones</span>
                            </a>
                            <ul aria-expanded="false">
                                <li><a href="/lista-devoluciones-compras">Compra</a></li>
                                <li><a href="/lista-devoluciones">venta</a></li>
                            </ul>
                        </li>
                        <li><a class="has-arrow " href="/productos" aria-expanded="false">
                                <div class="menu-icon">
                                    <svg width="22" height="22" viewbox="0 0 22 22" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path fill-rule="evenodd" clip-rule="evenodd"
                                            d="M8.79222 13.9396C12.1738 13.9396 15.0641 14.452 15.0641 16.4989C15.0641 18.5458 12.1931 19.0729 8.79222 19.0729C5.40972 19.0729 2.52039 18.5651 2.52039 16.5172C2.52039 14.4694 5.39047 13.9396 8.79222 13.9396Z"
                                            stroke="#888888" stroke-linecap="round" stroke-linejoin="round"></path>
                                        <path fill-rule="evenodd" clip-rule="evenodd"
                                            d="M8.79223 11.0182C6.57206 11.0182 4.77173 9.21874 4.77173 6.99857C4.77173 4.7784 6.57206 2.97898 8.79223 2.97898C11.0115 2.97898 12.8118 4.7784 12.8118 6.99857C12.8201 9.21049 11.0326 11.0099 8.82064 11.0182H8.79223Z"
                                            stroke="#888888" stroke-linecap="round" stroke-linejoin="round"></path>
                                        <path
                                            d="M15.1095 9.9748C16.5771 9.76855 17.7073 8.50905 17.7101 6.98464C17.7101 5.48222 16.6147 4.23555 15.1782 3.99997"
                                            stroke="#888888" stroke-linecap="round" stroke-linejoin="round"></path>
                                        <path
                                            d="M17.0458 13.5045C18.4675 13.7163 19.4603 14.2149 19.4603 15.2416C19.4603 15.9483 18.9928 16.4067 18.2374 16.6936"
                                            stroke="#888888" stroke-linecap="round" stroke-linejoin="round"></path>
                                    </svg>
                                </div>
                                <span class="nav-text">Personas</span>
                            </a>
                            <ul aria-expanded="false">
                                <li><a href="/clientes">Clientes</a></li>
                                <li><a href="/proveedores">Proveedores</a></li>
                            </ul>
                        </li>

                        <li class="menu-title">REPORTES</li>

                        <li><a class="has-arrow " href="/productos" aria-expanded="false">
                                <div class="menu-icon">
                                    <svg width="22" height="22" viewbox="0 0 22 22" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path fill-rule="evenodd" clip-rule="evenodd"
                                            d="M13.5096 2.53165H7.41104C5.50437 2.52432 3.94146 4.04415 3.89654 5.9499V15.7701C3.85437 17.7071 5.38979 19.3121 7.32671 19.3552C7.35512 19.3552 7.38262 19.3561 7.41104 19.3552H14.7343C16.6538 19.2773 18.1663 17.6915 18.1525 15.7701V7.36798L13.5096 2.53165Z"
                                            stroke="#888888" stroke-linecap="round" stroke-linejoin="round"></path>
                                        <path
                                            d="M13.2688 2.52084V5.18742C13.2688 6.48909 14.3211 7.54417 15.6228 7.54784H18.1482"
                                            stroke="#888888" stroke-linecap="round" stroke-linejoin="round"></path>
                                        <path d="M13.0974 14.0786H8.1474" stroke="#888888" stroke-linecap="round"
                                            stroke-linejoin="round"></path>
                                        <path d="M11.2229 10.6388H8.14655" stroke="#888888" stroke-linecap="round"
                                            stroke-linejoin="round"></path>
                                    </svg>
                                </div>
                                <span class="nav-text">Informes</span>
                            </a>
                            <ul aria-expanded="false">
                                <li><a href="/reporte-productos">Productos</a></li>
                                <li><a href="/reporte-stock-alerta">Stock alerta</a></li>
                                <li><a href="/reporte-ganancia">Producto Ganancia</a></li>
                                <li><a href="/reporte-mas-vendido">Producto más vendido</a></li>
                            </ul>
                        </li>
                    @endif



                    @if (Auth::user()->rol_id == 1)
                        <li class="menu-title">CONFIGURACIONES</li>

                        <li><a href="/empresa" class="" aria-expanded="false">
                                <div class="menu-icon">
                                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path d="M2.5 18.3333V1.66666H17.5V18.3333" stroke="#888888"
                                            stroke-linecap="round" stroke-linejoin="round" />
                                        <path d="M2.5 5H17.5" stroke="#888888" stroke-linecap="round"
                                            stroke-linejoin="round" />
                                        <path d="M6.66666 5V18.3333" stroke="#888888" stroke-linecap="round"
                                            stroke-linejoin="round" />
                                        <path d="M13.3333 5V18.3333" stroke="#888888" stroke-linecap="round"
                                            stroke-linejoin="round" />
                                        <path d="M6.66666 8.33333H10" stroke="#888888" stroke-linecap="round"
                                            stroke-linejoin="round" />
                                        <path d="M6.66666 11.6667H10" stroke="#888888" stroke-linecap="round"
                                            stroke-linejoin="round" />
                                        <path d="M6.66666 15H10" stroke="#888888" stroke-linecap="round"
                                            stroke-linejoin="round" />
                                        <path d="M11.6667 15H13.3333" stroke="#888888" stroke-linecap="round"
                                            stroke-linejoin="round" />
                                        <path d="M11.6667 11.6667H13.3333" stroke="#888888" stroke-linecap="round"
                                            stroke-linejoin="round" />
                                        <path d="M11.6667 8.33333H13.3333" stroke="#888888" stroke-linecap="round"
                                            stroke-linejoin="round" />
                                    </svg>

                                </div>
                                <span class="nav-text">Empresa</span>
                            </a>
                        </li>

                        <li><a href="/sucursales" class="" aria-expanded="false">
                                <div class="menu-icon">
                                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <circle cx="5" cy="5" r="2" stroke="#888888"
                                            stroke-linecap="round" stroke-linejoin="round" />
                                        <circle cx="15" cy="5" r="2" stroke="#888888"
                                            stroke-linecap="round" stroke-linejoin="round" />
                                        <circle cx="10" cy="15" r="2" stroke="#888888"
                                            stroke-linecap="round" stroke-linejoin="round" />
                                        <path d="M5 5L10 15" stroke="#888888" stroke-linecap="round"
                                            stroke-linejoin="round" />
                                        <path d="M15 5L10 15" stroke="#888888" stroke-linecap="round"
                                            stroke-linejoin="round" />
                                    </svg>


                                </div>
                                <span class="nav-text">Sucursales</span>
                            </a>
                        </li>

                        <li><a href="/usuarios" class="" aria-expanded="false">
                                <div class="menu-icon">
                                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M10 11C12.7614 11 15 8.76142 15 6C15 3.23858 12.7614 1 10 1C7.23858 1 5 3.23858 5 6C5 8.76142 7.23858 11 10 11Z"
                                            stroke="#888888" stroke-linecap="round" stroke-linejoin="round" />
                                        <path d="M1 19C1 14.0294 5.02944 10 10 10C14.9706 10 19 14.0294 19 19"
                                            stroke="#888888" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                </div>
                                <span class="nav-text">Usuarios</span>
                            </a>
                        </li>
                    @endif
                </ul>

            </div>
        </div>

        <!--**********************************
        Sidebar end
    ***********************************-->

        <!--**********************************
        Content body start
    ***********************************-->
        <div class="content-body">
            <!-- row -->
            <div class="container-fluid">
                @yield('content')
            </div>
        </div>
        <!--**********************************
        Content body end
    ***********************************-->


        <!--**********************************
        Footer start
    ***********************************-->
        <div class="footer out-footer">
            <div class="copyright">
                <p>MAXCLEAN 2023</p>
            </div>
        </div>
        <!--**********************************
        Footer end
    ***********************************-->

        <!--**********************************
       Support ticket button start
    ***********************************-->

        <!--**********************************
       Support ticket button end
    ***********************************-->



    </div>



    <!--**********************************
    Main wrapper end
***********************************-->

    <!--**********************************
    Scripts
***********************************-->
    <!-- Required vendors -->





    <script src="tema/xhtml/vendor/global/global.min.js"></script>
    <script src="tema/xhtml/vendor/chart.js/Chart.bundle.min.js"></script>

    <script src="tema/xhtml/vendor/bootstrap-select/dist/js/bootstrap-select.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>


    <script src="tema/xhtml/vendor/apexchart/apexchart.js"></script>

    <!-- Datatable -->



    <script src="tema/xhtml/vendor/datatables/js/jquery.dataTables.min.js"></script>
    <script src="tema/xhtml/vendor/datatables/js/dataTables.buttons.min.js"></script>
    <script src="tema/xhtml/vendor/datatables/js/buttons.html5.min.js"></script>
    <script src="tema/xhtml/vendor/datatables/js/jszip.min.js"></script>





    <script src="tema/xhtml/js/plugins-init/datatables.init.js"></script>

    <script src="tema/xhtml/vendor/bootstrap-select/dist/js/bootstrap-select.min.js"></script>



    <script src="tema/xhtml/vendor/select2/js/select2.full.min.js"></script>
    <script src="tema/xhtml/js/plugins-init/select2-init.js"></script>



    <script src="tema/xhtml/js/dashboard/dashboard-1.js"></script>
    <script src="tema/xhtml/vendor/draggable/draggable.js"></script>



    <script src="tema/xhtml/js/custom.js"></script>
    <script src="tema/xhtml/js/deznav-init.js"></script>
    <script src="tema/xhtml/js/demo.js"></script>
    <script src="tema/xhtml/js/styleSwitcher.js"></script>



    <script>
        document.addEventListener('DOMContentLoaded', () => {
            window.livewire.on('loading', () => {
                loading();
            });

            window.livewire.on('doneLoading', () => {
                loadingOff();
            });
        });


        function loading() {

        }

        function loadingOff() {

            //subir la pantalla al inicio
            window.scrollTo(0, 0);
        }
    </script>

    @livewireScripts
</body>

</html>
