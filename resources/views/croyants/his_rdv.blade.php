@include('croyants/menu_c')
        <div class="container">
          <div class="page-inner">
            <div class="page-header">
              <h4 class="page-title">Historique des Rendez-vous</h4>
              <ul class="breadcrumbs">
                <li class="nav-home">
                  <a href="{{ route('croyant_dashboard')}}">
                    <i class="fas fa-home"></i>
                  </a>
                </li>
                <li class="separator">
                  <i class="fas fa-chevron-right"></i>
                </li>
                <li class="nav-item">
                  <a href="#">Historique</a>
                </li>
              </ul>
            </div>

            <div class="row">
              <div class="col-md-12">
                <div class="card">
                  <div class="card-header">
                    <h4 class="card-title">Tous les Rendez-vous (Passés et Futurs)</h4>
                  </div>
                  <div class="card-body">
                    <div class="table-responsive">
                      <table
                        id="historyTable"
                        class="display table table-striped table-hover"
                      >
                        <thead>
                          <tr>
                            <th>ID</th>
                            <th>Pasteur</th>
                            <th>Date</th>
                            <th>Heure</th>
                            <th>Type</th>
                            <th>Statut</th>
                            <th>Détails</th>
                          </tr>
                        </thead>
                        <tbody>
                          <tr>
                            <td>1</td>
                            <td>Pasteur Paul Leclerc</td>
                            <td>2024-01-15</td>
                            <td>10:00 - 11:00</td>
                            <td>Conseil Spirituel</td>
                            <td>
                              <span class="badge badge-success">Accepté</span>
                            </td>
                            <td>
                              <button class="btn btn-sm btn-info" onclick="showDetails(1)">
                                <i class="fas fa-eye"></i> Voir
                              </button>
                            </td>
                          </tr>
                          <tr>
                            <td>2</td>
                            <td>Pasteur Michel Rousseau</td>
                            <td>2024-01-17</td>
                            <td>14:00 - 15:00</td>
                            <td>Prière et Intercession</td>
                            <td>
                              <span class="badge badge-warning">En attente</span>
                            </td>
                            <td>
                              <button class="btn btn-sm btn-info" onclick="showDetails(2)">
                                <i class="fas fa-eye"></i> Voir
                              </button>
                            </td>
                          </tr>
                          <tr>
                            <td>3</td>
                            <td>Pasteur Sophie Martin</td>
                            <td>2024-01-19</td>
                            <td>18:00 - 19:00</td>
                            <td>Étude Biblique</td>
                            <td>
                              <span class="badge badge-success">Accepté</span>
                            </td>
                            <td>
                              <button class="btn btn-sm btn-info" onclick="showDetails(3)">
                                <i class="fas fa-eye"></i> Voir
                              </button>
                            </td>
                          </tr>
                          <tr>
                            <td>4</td>
                            <td>Pasteur Jean Bernard</td>
                            <td>2023-12-20</td>
                            <td>15:00 - 16:00</td>
                            <td>Accompagnement Personnel</td>
                            <td>
                              <span class="badge badge-secondary">Reprogrammé</span>
                            </td>
                            <td>
                              <button class="btn btn-sm btn-info" onclick="showDetails(4)">
                                <i class="fas fa-eye"></i> Voir
                              </button>
                            </td>
                          </tr>
                          <tr>
                            <td>5</td>
                            <td>Pasteur Paul Leclerc</td>
                            <td>2023-12-10</td>
                            <td>11:00 - 12:00</td>
                            <td>Conseil Spirituel</td>
                            <td>
                              <span class="badge badge-success">Accepté</span>
                            </td>
                            <td>
                              <button class="btn btn-sm btn-info" onclick="showDetails(5)">
                                <i class="fas fa-eye"></i> Voir
                              </button>
                            </td>
                          </tr>
                          <tr>
                            <td>6</td>
                            <td>Pasteur Sophie Martin</td>
                            <td>2023-11-28</td>
                            <td>19:00 - 20:00</td>
                            <td>Étude Biblique</td>
                            <td>
                              <span class="badge badge-danger">Annulé</span>
                            </td>
                            <td>
                              <button class="btn btn-sm btn-info" onclick="showDetails(6)">
                                <i class="fas fa-eye"></i> Voir
                              </button>
                            </td>
                          </tr>
                        </tbody>
                      </table>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="row mt-4">
              <div class="col-md-12">
                <div class="card">
                  <div class="card-header">
                    <h4 class="card-title">Statistiques</h4>
                  </div>
                  <div class="card-body">
                    <div class="row">
                      <div class="col-md-3">
                        <div class="card bg-light">
                          <div class="card-body text-center">
                            <h5 class="card-title">Total</h5>
                            <h3 class="text-primary">6</h3>
                          </div>
                        </div>
                      </div>
                      <div class="col-md-3">
                        <div class="card bg-light">
                          <div class="card-body text-center">
                            <h5 class="card-title">Acceptés</h5>
                            <h3 class="text-success">3</h3>
                          </div>
                        </div>
                      </div>
                      <div class="col-md-3">
                        <div class="card bg-light">
                          <div class="card-body text-center">
                            <h5 class="card-title">En Attente</h5>
                            <h3 class="text-warning">1</h3>
                          </div>
                        </div>
                      </div>
                      <div class="col-md-3">
                        <div class="card bg-light">
                          <div class="card-body text-center">
                            <h5 class="card-title">Autres</h5>
                            <h3 class="text-secondary">2</h3>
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

    <!-- Datatables -->
    <script src="../assets/js/plugin/datatables/datatables.min.js"></script>

    <!-- Kaiadmin JS -->
    <script src="../assets/js/kaiadmin.min.js"></script>

    <script>
      $(document).ready(function () {
        $("#historyTable").DataTable({
          pageLength: 10,
          language: {
            url: "//cdn.datatables.net/plug-ins/1.10.24/i18n/French.json",
          },
        });
      });

      function showDetails(id) {
        alert("Détails du rendez-vous #" + id);
      }
    </script>
  </body>
</html>
