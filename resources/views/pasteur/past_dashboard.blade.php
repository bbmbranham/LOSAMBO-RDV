@include('pasteur/menu_p')
        <div class="container">
          <div class="page-inner">
            <div class="page-header">
              <h4 class="page-title">Tableau de Bord Pasteur</h4>
              <ul class="breadcrumbs">
                <li class="nav-home">
                  <a href="{{ route('past_dashboard') }}">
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
                          <i class="fas fa-calendar-alt"></i>
                        </div>
                      </div>
                      <div class="col col-stats ml-3 ml-sm-0">
                        <div class="numbers">
                          <p class="card-category">Rendez-vous</p>
                          <h4 class="card-title">28</h4>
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
                          <i class="fas fa-check-circle"></i>
                        </div>
                      </div>
                      <div class="col col-stats ml-3 ml-sm-0">
                        <div class="numbers">
                          <p class="card-category">Acceptés</p>
                          <h4 class="card-title">24</h4>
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
                          <i class="fas fa-clock"></i>
                        </div>
                      </div>
                      <div class="col col-stats ml-3 ml-sm-0">
                        <div class="numbers">
                          <p class="card-category">En attente</p>
                          <h4 class="card-title">5</h4>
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
                          <i class="fas fa-users"></i>
                        </div>
                      </div>
                      <div class="col col-stats ml-3 ml-sm-0">
                        <div class="numbers">
                          <p class="card-category">Croyants</p>
                          <h4 class="card-title">156</h4>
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
                        <a href="{{ route('creer_rdv') }}" class="btn btn-primary btn-block">
                          <i class="fas fa-calendar-plus mr-2"></i> Créer Rendez-vous
                        </a>
                      </div>
                      <div class="col-md-6 col-lg-3 mb-3">
                        <a href="gestion_rdv" class="btn btn-success btn-block">
                          <i class="fas fa-calendar-check mr-2"></i> Gérer Rendez-vous
                        </a>
                      </div>
                      <div class="col-md-6 col-lg-3 mb-3">
                        <a href="{{ route('demande_rdv') }}" class="btn btn-warning btn-block">
                          <i class="fas fa-bell mr-2"></i> Demandes (5)
                        </a>
                      </div>
                      <div class="col-md-6 col-lg-3 mb-3">
                        <a href="{{ route('reprogrammation') }}" class="btn btn-secondary btn-block">
                          <i class="fas fa-sync-alt mr-2"></i> Reprogrammations
                        </a>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-md-6">
                <div class="card">
                  <div class="card-header">
                    <h4 class="card-title">Rendez-vous Programmés (Semaine)</h4>
                  </div>
                  <div class="card-body">
                    <div class="list-group">
                      <div class="list-group-item">
                        <div class="d-flex justify-content-between">
                          <div>
                            <h6 class="mb-1">Jean Dupont</h6>
                            <small class="text-muted">Lundi 10h00 - 11h00</small>
                          </div>
                          <span class="badge badge-success">Confirmé</span>
                        </div>
                      </div>
                      <div class="list-group-item">
                        <div class="d-flex justify-content-between">
                          <div>
                            <h6 class="mb-1">Marie Martin</h6>
                            <small class="text-muted">Mercredi 14h00 - 15h00</small>
                          </div>
                          <span class="badge badge-success">Confirmé</span>
                        </div>
                      </div>
                      <div class="list-group-item">
                        <div class="d-flex justify-content-between">
                          <div>
                            <h6 class="mb-1">Pierre Bernard</h6>
                            <small class="text-muted">Vendredi 09h00 - 10h00</small>
                          </div>
                          <span class="badge badge-warning">En attente</span>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <div class="col-md-6">
                <div class="card">
                  <div class="card-header">
                    <h4 class="card-title">Demandes Récentes</h4>
                  </div>
                  <div class="card-body">
                    <div class="list-group">
                      <div class="list-group-item">
                        <div class="d-flex justify-content-between">
                          <div>
                            <h6 class="mb-1">Sophie Leclerc</h6>
                            <small class="text-muted">Demande de rendez-vous</small>
                          </div>
                          <div>
                            <button class="btn btn-sm btn-success">Accepter</button>
                            <button class="btn btn-sm btn-secondary">Refuser</button>
                          </div>
                        </div>
                      </div>
                      <div class="list-group-item">
                        <div class="d-flex justify-content-between">
                          <div>
                            <h6 class="mb-1">Luc Rousseau</h6>
                            <small class="text-muted">Demande de reprogrammation</small>
                          </div>
                          <div>
                            <button class="btn btn-sm btn-success">Accepter</button>
                            <button class="btn btn-sm btn-secondary">Refuser</button>
                          </div>
                        </div>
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
