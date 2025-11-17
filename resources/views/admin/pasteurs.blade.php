@include('admin/menu')
@if (session('succes'))
    <div class="alert alert-success">
        {{ session('succes') }}
    </div>
@endif
        <div class="container">
          <div class="page-inner">
            <div class="page-header">
              <h4 class="page-title">Gestion des Pasteurs</h4>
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
                  <a href="#">Gestion des Pasteurs</a>
                </li>
              </ul>
            </div>
@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@if (session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

            <div class="row">
              <div class="col-md-12">
                <div class="card">
                  <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title">Liste des Pasteurs</h4>
                    <button
                      class="btn btn-success btn-sm"
                      data-bs-toggle="modal"
                      data-bs-target="#addPastorModal"
                    >
                      <i class="fas fa-plus mr-2"></i> Ajouter un Pasteur
                    </button>
                  </div>
                  <div class="card-body">
                    <div class="table-responsive">
                      <table id="pastorTable" class="display table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Prénom</th>
                                <th>Nom</th>
                                <th>Téléphone</th>
                                <th>Date d'inscription</th>
                                <th>Statut</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($pasteurs as $pasteur)
                                <tr>
                                    <td>{{ $pasteur->id }}</td>
                                    <td>{{ $pasteur->prenom }}</td>
                                    <td>{{ $pasteur->nom }}</td>
                                    <td>{{ $pasteur->telephone }}</td>
                                    <td>{{ $pasteur->created_at->format('Y-m-d') }}</td>
                                    <td>
                                        @if ($pasteur->statut ?? true)
                                            <span class="badge bg-success">Actif</span>
                                        @else
                                            <span class="badge bg-danger">Inactif</span>
                                        @endif
                                    </td>
                                    <td>
                                        <button class="btn btn-sm btn-info" title="Éditer">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="btn btn-sm btn-danger" title="Supprimer" onclick="return confirm('Supprimer ce pasteur ?')">
                                          <i class="fas fa-trash"></i>
                                        </button>
                                        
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

    <!-- Modal Ajouter Pasteur -->
    <div
      class="modal fade"
      id="addPastorModal"
      tabindex="-1"
      role="dialog"
      aria-labelledby="addPastorModalLabel"
      aria-hidden="true"
    >
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="addPastorModalLabel">
              Ajouter un Nouveau Pasteur
            </h5>
            <button
              type="button"
              class="btn-close"
              data-bs-dismiss="modal"
              aria-label="Close"
            ></button>
          </div>
          <div class="modal-body">
            <form id="addPastorForm" action="{{ route('ajoutpasteur') }}" method="post">
              @csrf
              <div class="form-group mb-3">
                  <label for="prenom">Prénom</label>
                  <input type="text" class="form-control" name="prenom" id="prenom" required>
              </div>
              <div class="form-group mb-3">
                  <label for="nom">Nom</label>
                  <input type="text" class="form-control" name="nom" id="nom" required>
              </div>
              <div class="form-group mb-3">
                  <label for="telephone">Téléphone</label>
                  <input type="tel" class="form-control" name="telephone" id="telephone" required>
              </div>
              <div class="form-group mb-3">
                  <label for="password">Mot de passe</label>
                  <input type="password" class="form-control" name="password" id="password" required>
              </div>
              <div class="modal-footer">
                  <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                  <button type="submit" class="btn btn-primary">Ajouter</button>
              </div>
          </form>

          </div>
          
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

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>

    <script>
        $(document).ready(function() {
            $('#pastorTable').DataTable({
                language: {
                    url: "//cdn.datatables.net/plug-ins/1.13.4/i18n/fr-FR.json"
                }
            });
        });
    </script>

  </body>
</html>
