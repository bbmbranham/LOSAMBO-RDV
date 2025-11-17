@include('admin/menu')
@if (session('succes'))
    <div class="alert alert-success">
        {{ session('succes') }}
    </div>
@endif
        <div class="container">
          <div class="page-inner">
            <div class="page-header">
              <h4 class="page-title">Gestion des Administrateurs</h4>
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
                  <a href="#">Gestion des Administrateurs</a>
                </li>
              </ul>
            </div>

            <div class="row">
              <div class="col-md-12">
                <div class="card">
                  <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title">Liste des Administrateurs</h4>
                    <button
                      class="btn btn-warning btn-sm"
                      data-bs-toggle="modal"
                      data-bs-target="#addAdminModal"
                    >
                      <i class="fas fa-plus mr-2"></i> Ajouter un Admin
                    </button>
                  </div>
                  <div class="card-body">
                    <div class="table-responsive">
                      <table
                        id="adminTable"
                        class="display table table-striped table-hover"
                      >
                        <thead>
                          <tr>
                            <th>ID</th>
                            <th>Prénom</th>
                            <th>Nom</th>
                            <th>Téléphone</th>
                            <th>Rôle</th>
                            <th>Date d'inscription</th>
                            <th>Statut</th>
                            <th>Actions</th>
                          </tr>
                        </thead>
                        <tbody>
                          
                          @foreach ($users as $user)
                          <tr>
                            <td>{{ $user->id }}</td>
                            <td>{{ $user->prenom }}</td>
                            <td>{{ $user->nom }}</td>
                            <td>{{ $user->telephone }}</td>
                            <td>
                                @if ($pasteur->statut ?? true)
                                            <span class="badge bg-success">Actif</span>
                                        @else
                                            <span class="badge bg-danger">Inactif</span>
                                        @endif
                            </td>
                            <td>{{ $user->created_at->format('Y-m-d') }}</td>
                            <td>
                              <span class="badge badge-{{ $user->is_active ? 'success' : 'danger' }}">{{ $user->is_active ? 'Actif' : 'Inactif' }}</span>
                            </td>
                            <td>
                              {{-- Formulaire pour le changement d'état --}}
                              <form action="{{ route('users.toggle_status', $user->id) }}" method="POST" style="display:inline;">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-{{ $user->is_active ? 'danger' : 'success' }}" title="{{ $user->is_active ? 'Désactiver' : 'Activer' }}">
                                    <i class="fas fa-{{ $user->is_active ? 'lock' : 'unlock' }}"></i>
                                </button>
                              </form>
                              
                              <button type="submit" class="btn btn-sm btn-danger" title="Supprimer" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet utilisateur ?')">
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

    <!-- Modal Ajouter Admin -->
    <div
      class="modal fade"
      id="addAdminModal"
      tabindex="-1"
      role="dialog"
      aria-labelledby="addAdminModalLabel"
      aria-hidden="true"
    >
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="addAdminModalLabel">
              Ajouter un Nouvel Administrateur
            </h5>
            <button
              type="button"
              class="btn-close"
              data-bs-dismiss="modal"
              aria-label="Close"
            ></button>
          </div>
          <div class="modal-body">
            
            <form id="addAdminForm" action="{{ route('ajoutadmin') }}" method="post">
              @csrf
              <div class="form-group mb-3">
                <label for="adminFirstName">Prénom</label>
                <input
                  type="text"
                  class="form-control" name="prenom"
                  id="adminFirstName"
                  placeholder="Prénom"
                  required
                />
              </div>
              <div class="form-group mb-3">
                <label for="adminLastName">Nom</label>
                <input
                  type="text"
                  class="form-control"
                  id="adminLastName" name="nom"
                  placeholder="Nom"
                  required
                />
              </div>
              <div class="form-group mb-3">
                <label for="adminPhone">Téléphone</label>
                <input
                  type="tel"
                  class="form-control" name="telephone"
                  id="adminPhone"
                  placeholder="Téléphone"
                  required
                />
              </div>
              
              <div class="form-group mb-3">
                <label for="adminPassword">Mot de passe</label>
                <input
                  type="password"
                  class="form-control" name="password"
                  id="adminPassword"
                  placeholder="Mot de passe"
                  required
                />
              </div>
              <div class="modal-footer">
            <button
              type="button"
              class="btn btn-secondary"
              data-bs-dismiss="modal"
            >
              Annuler
            </button>
            {{-- CORRECTION: Changement de type pour soumettre le formulaire --}}
            <button type="submit" class="btn btn-primary">Ajouter</button>
          </div>
            </form>
          </div>
          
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

    <script>
      $(document).ready(function () {
        $("#adminTable").DataTable({
          pageLength: 10,
          language: {
            url: "//cdn.datatables.net/plug-ins/1.10.24/i18n/French.json",
          },
        });
      });
    </script>
  </body>
</html>
