@include('admin/menu')
        <div class="container">
          <div class="page-inner">
            <div class="page-header">
              <h4 class="page-title">Tableau de Bord Administrateur</h4>
              <ul class="breadcrumbs">
                <li class="nav-home">
                  <a href="{{ route('dashboard')}}">
                    <i class="fas fa-home"></i>
                  </a>
                </li>
                <li class="separator">
                  <i class="fas fa-chevron-right"></i>
                </li>
                <li class="nav-item">
                  <a href="#">Tableau de Bord</a>
                </li>
              </ul>
            </div>

            <div class="row">
              <div class="col-sm-6 col-md-3">
                <div class="card card-stats card-round">
                  <div class="card-body">
                    <div class="row align-items-center">
                      <div class="col-icon">
                        <div
                          class="icon-big text-center icon-primary bubble-shadow-small"
                        >
                          <i class="fas fa-users"></i>
                        </div>
                      </div>
                      <div class="col col-stats ml-3 ml-sm-0">
                        <div class="numbers">
                          <p class="card-category">Croyants</p>
                          <h4 class="card-title">{{ $totagent }}</h4>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-sm-6 col-md-3">
                <div class="card card-stats card-round">
                  <div class="card-body">
                    <div class="row align-items-center">
                      <div class="col-icon">
                        <div
                          class="icon-big text-center icon-success bubble-shadow-small"
                        >
                          <i class="fas fa-user-tie"></i>
                        </div>
                      </div>
                      <div class="col col-stats ml-3 ml-sm-0">
                        <div class="numbers">
                          <p class="card-category">Pasteurs</p>
                          <h4 class="card-title">18</h4>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-sm-6 col-md-3">
                <div class="card card-stats card-round">
                  <div class="card-body">
                    <div class="row align-items-center">
                      <div class="col-icon">
                        <div
                          class="icon-big text-center icon-warning bubble-shadow-small"
                        >
                          <i class="fas fa-calendar-alt"></i>
                        </div>
                      </div>
                      <div class="col col-stats ml-3 ml-sm-0">
                        <div class="numbers">
                          <p class="card-category">Rendez-vous</p>
                          <h4 class="card-title">542</h4>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-sm-6 col-md-3">
                <div class="card card-stats card-round">
                  <div class="card-body">
                    <div class="row align-items-center">
                      <div class="col-icon">
                        <div
                          class="icon-big text-center icon-secondary bubble-shadow-small"
                        >
                          <i class="fas fa-user-shield"></i>
                        </div>
                      </div>
                      <div class="col col-stats ml-3 ml-sm-0">
                        <div class="numbers">
                          <p class="card-category">Administrateurs</p>
                          <h4 class="card-title">5</h4>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-md-12">
                <div class="card">
                  <div class="card-header">
                    <div class="card-title">Accès Rapide</div>
                  </div>
                  <div class="card-body">
                    <div class="row">
                      <div class="col-md-6 col-lg-3 mb-3">
                        <a href="{{ route('croyants')}}" class="btn btn-primary btn-block">
                          <i class="fas fa-users mr-2"></i> Gérer les Croyants
                        </a>
                      </div>
                      <div class="col-md-6 col-lg-3 mb-3">
                        <a href="{{ route('pasteurs')}}" class="btn btn-success btn-block">
                          <i class="fas fa-user-tie mr-2"></i> Gérer les Pasteurs
                        </a>
                      </div>
                      <div class="col-md-6 col-lg-3 mb-3">
                        <a href="{{ route('admin')}}" class="btn btn-warning btn-block">
                          <i class="fas fa-user-shield mr-2"></i> Gérer les Admins
                        </a>
                      </div>
                      <div class="col-md-6 col-lg-3 mb-3">
                        <a href="{{ route('roles')}}" class="btn btn-secondary btn-block">
                          <i class="fas fa-key mr-2"></i> Gérer les Rôles
                        </a>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <footer class="footer">
          <div class="container-fluid d-flex justify-content-between">
            <div class="copyright">
              2024, made with <i class="fa fa-heart heart text-danger"></i> by
              <a href="#">Plateforme de Rendez-vous</a>
            </div>
          </div>
        </footer>
      </div>
    </div>

    <!--   Core JS Files   -->
    <script src="../assets/js/core/jquery-3.7.1.min.js"></script>
    <script src="../assets/js/core/popper.min.js"></script>
    <script src="../assets/js/core/bootstrap.min.js"></script>

    <!-- jQuery Scrollbar -->
    <script src="../assets/js/plugin/jquery-scrollbar/jquery.scrollbar.min.js"></script>

    <!-- Kaiadmin JS -->
    <script src="../assets/js/kaiadmin.min.js"></script>
  </body>
</html>
