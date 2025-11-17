@include('pasteur/menu_p')
@if (session('succes'))
    <div class="alert alert-success">
        {{ session('succes') }}
    </div>
@endif
        <div class="container">
          <div class="page-inner">
            <div class="page-header">
              <h4 class="page-title">Gestion des Rendez-vous</h4>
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
                  <a href="#">Gestion des Rendez-vous</a>
                </li>
              </ul>
            </div>

            <div class="row">
              <div class="col-md-12">
                <div class="card">
                  <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title">Liste des Rendez-vous Programmés</h4>
                    <a href="{{ route('creer_rdv') }}" class="btn btn-primary btn-sm">
                      <i class="fas fa-plus mr-2"></i> Nouveau Rendez-vous
                    </a>
                  </div>
                  <div class="card-body">
                    <div class="table-responsive">
                      <table id="appointmentTable" class="display table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Date</th>
                                <th>Heure</th>
                                <th>Statut</th>
                                <th>Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($rdvs as $rdv)
                            <tr>
                                <td>{{ $rdv->id }}</td>
                                <td>{{ $rdv->jours }}</td>
                                <td>{{ $rdv->h_debut }} - {{ $rdv->h_fin }}</td>
                                <td>
                                    @if($rdv->statut == 'confirmé')
                                        <span class="badge badge-success">Confirmé</span>
                                    @elseif($rdv->statut == 'disponible')
                                        <span class="badge badge-warning">Disponible</span>
                                    @elseif($rdv->statut == 'en_cours')
                                        <span class="badge badge-info">En cours</span>
                                    @else
                                        <span class="badge badge-secondary">Inconnu</span>
                                    @endif
                                </td>

                                <td>
                                    <a href=""
                                      class="btn btn-sm btn-info" title="Éditer">
                                        <i class="fas fa-edit"></i>
                                    </a>

                                    <form action=""
                                          method="POST"
                                          style="display:inline-block;">
                                        @csrf
                                        @method('DELETE')

                                        <button class="btn btn-sm btn-danger" title="Supprimer"
                                                onclick="return confirm('Supprimer ce rendez-vous ?')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>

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
        $("#appointmentTable").DataTable({
          pageLength: 10,
          language: {
            url: "//cdn.datatables.net/plug-ins/1.10.24/i18n/French.json",
          },
        });
      });
    </script>
  </body>
</html>
