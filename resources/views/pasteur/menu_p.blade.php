<!DOCTYPE html>
<html lang="fr">
  <head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>Tableau de Bord Pasteur</title>
    <meta
      content="width=device-width, initial-scale=1.0, shrink-to-fit=no"
      name="viewport"
    />
    <link
      rel="icon"
      href="../assets/img/kaiadmin/favicon.ico"
      type="image/x-icon"
    />

    <!-- Fonts and icons -->
    <script src="../assets/js/plugin/webfont/webfont.min.js"></script>
    <script>
      WebFont.load({
        google: { families: ["Public Sans:300,400,500,600,700"] },
        custom: {
          families: [
            "Font Awesome 5 Solid",
            "Font Awesome 5 Regular",
            "Font Awesome 5 Brands",
            "simple-line-icons",
          ],
          urls: ["../assets/css/fonts.min.css"],
        },
        active: function () {
          sessionStorage.fonts = true;
        },
      });
    </script>

    <!-- CSS Files -->
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css" />
    <link rel="stylesheet" href="../assets/css/plugins.min.css" />
    <link rel="stylesheet" href="../assets/css/kaiadmin.min.css" />

    <!-- CSS Just for demo purpose, don't include it in your project -->
    <link rel="stylesheet" href="../assets/css/demo.css" />
  </head>
  <body>
    <div class="wrapper">
      <!-- Sidebar -->
      <div class="sidebar" data-background-color="dark">
        <div class="sidebar-logo">
          <!-- Logo Header -->
          <div class="logo-header" data-background-color="dark">
            <a href="{{ route('past_dashboard') }}" class="logo">
              <img
                src="../assets/img/kaiadmin/logo_light.svg"
                alt="navbar brand"
                class="navbar-brand"
                height="20"
              />
            </a>
            <div class="nav-toggle">
              <button class="btn btn-toggle toggle-sidebar">
                <i class="gg-menu-right"></i>
              </button>
              <button class="btn btn-toggle sidenav-toggler">
                <i class="gg-menu-left"></i>
              </button>
            </div>
            <button class="topbar-toggler more">
              <i class="gg-more-vertical-alt"></i>
            </button>
          </div>
          <!-- End Logo Header -->
        </div>
        <div class="sidebar-wrapper scrollbar scrollbar-inner">
          <div class="sidebar-content">
            <ul class="nav nav-secondary">
              <li class="nav-item active">
                <a href="{{ route('past_dashboard') }}">
                  <i class="fas fa-home"></i>
                  <p>Tableau de Bord</p>
                </a>
              </li>
              <li class="nav-section">
                <span class="sidebar-mini-icon">
                  <i class="fa fa-ellipsis-h"></i>
                </span>
                <h4 class="text-section">Gestion</h4>
              </li>
              <li class="nav-item">
                <a href="{{ route('creer_rdv') }}">
                  <i class="fas fa-calendar-plus"></i>
                  <p>Créer un Rendez-vous</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{ route('gestion_rdv') }}">
                  <i class="fas fa-calendar-check"></i>
                  <p>Gérer les Rendez-vous</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{ route('demande_rdv') }}">
                  <i class="fas fa-bell"></i>
                  <p>Demandes de Rendez-vous</p>
                  
                </a>
              </li>
              <li class="nav-item">
                <a href="{{ route('reprogrammation') }}">
                  <i class="fas fa-sync-alt"></i>
                  <p>Reprogrammation</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{ route('login') }}">
                  <i class="fas fa-sign-out-alt"></i>
                  <p>Déconnexion</p>
                </a>
              </li>
            </ul>
          </div>
        </div>
      </div>

      <!-- Main Panel -->
      <div class="main-panel">
        <div class="main-header">
          <div class="main-header-logo">
            <!-- Logo Header -->
            <div class="logo-header" data-background-color="dark">
              <a href="{{ route('past_dashboard') }}" class="logo">
                <img
                  src="../assets/img/kaiadmin/logo_light.svg"
                  alt="navbar brand"
                  class="navbar-brand"
                  height="20"
                />
              </a>
              <div class="nav-toggle">
                <button class="btn btn-toggle toggle-sidebar">
                  <i class="gg-menu-right"></i>
                </button>
                <button class="btn btn-toggle sidenav-toggler">
                  <i class="gg-menu-left"></i>
                </button>
              </div>
              <button class="topbar-toggler more">
                <i class="gg-more-vertical-alt"></i>
              </button>
            </div>
            <!-- End Logo Header -->
          </div>
          <!-- Navbar Header -->
          <nav
            class="navbar navbar-header navbar-header-transparent navbar-expand-lg border-bottom"
          >
            <div class="container-fluid">
              <nav
                class="navbar navbar-mobile navbar-color-gray navbar-expand-lg"
              >
                <a class="navbar-brand" href="#">
                  <span class="navbar-logo">
                    <img
                      rel="preload"
                      src="../assets/img/kaiadmin/logo_light.svg"
                      alt="navbar brand"
                      height="20"
                    />
                  </span>
                </a>
                <button
                  class="navbar-toggler sidenav-toggler ml-auto"
                  type="button"
                  data-toggle="collapse"
                  data-target="collapse"
                  aria-expanded="false"
                  aria-label="Toggle navigation"
                >
                  <span class="navbar-toggler-icon">
                    <i class="gg-menu-right"></i>
                  </span>
                </button>
              </nav>
              <div class="collapse navbar-collapse" id="sidenav-header-collapse">
                <ul class="navbar-nav ml-auto">
                  <li class="nav-item">
                    <a class="nav-link" href="#" data-bs-toggle="dropdown">
                      <span class="profile-username">
                        <span class="op-7">Bonjour,</span>
                        <span class="fw-bold">Pasteur Paul</span>
                      </span>
                    </a>
                    <div class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
                      <div class="dropdown-header noti-title">
                        <p class="text-overflow m-0">Profil</p>
                      </div>
                      <a href="#" class="dropdown-item">
                        <span class="notification-icon">
                          <i class="far fa-user"></i>
                        </span>
                        <span class="notification-title">Mon Profil</span>
                      </a>
                      <a href="#" class="dropdown-item">
                        <span class="notification-icon">
                          <i class="fas fa-cog"></i>
                        </span>
                        <span class="notification-title">Paramètres</span>
                      </a>
                      <div class="dropdown-divider"></div>
                      <a href="../login.html" class="dropdown-item">
                        <span class="notification-icon">
                          <i class="fas fa-sign-out-alt"></i>
                        </span>
                        <span class="notification-title">Déconnexion</span>
                      </a>
                    </div>
                  </li>
                </ul>
              </div>
            </div>
          </nav>
          <!-- End Navbar -->
        </div>
