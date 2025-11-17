@include('admin/menu')
@if (session('succes'))
    <div class="alert alert-success">
        {{ session('succes') }}
    </div>
@endif
        <div class="container">
          <div class="page-inner">
            <div class="page-header">
              <h4 class="page-title">Gestion des Rôles</h4>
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
                  <a href="#">Gestion des Rôles</a>
                </li>
              </ul>
            </div>

            <div class="row">
              <div class="col-md-12">
                <div class="card">
                  <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title">Liste des Rôles</h4>
                    <button
                      class="btn btn-secondary btn-sm"
                      data-bs-toggle="modal"
                      data-bs-target="#addRoleModal"
                    >
                      <i class="fas fa-plus mr-2"></i> Ajouter un Rôle
                    </button>
                  </div>
                  <div class="card-body">
                    <div class="table-responsive">
                      <table
                        id="roleTable"
                        class="display table table-striped table-hover"
                      >
                        <thead>
                          <tr>
                            <th>ID</th>                          
                            <th>Description</th>                            
                            <th>Date de création</th>
                            <th colspan="2"><center>Actions</center></th>
                          </tr>
                        </thead>
                        <tbody>
                          @foreach ($roles as $role)
                          <tr>
                            <td>{{ $role->id }}</td>
                            <td>{{ $role->libelle }}</td>
                            <td>{{ $role->created_at }}</td>
                                                    
                            <td>
                              <a href="#" title="modifier">
                                <i class="fas fa-edit text-primary"></i>
                              </a>
                              </td>
                              <td>
                              <a href="#" title="supprimer">
                                <i class="fas fa-trash text-danger"></i>
                              </a>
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

    <!-- Modal Ajouter Rôle -->
    <div
      class="modal fade"
      id="addRoleModal"
      tabindex="-1"
      role="dialog"
      aria-labelledby="addRoleModalLabel"
      aria-hidden="true"
    >
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="addRoleModalLabel">
              Ajouter un Nouveau Rôle
            </h5>
            <button
              type="button"
              class="btn-close"
              data-bs-dismiss="modal"
              aria-label="Close"
            ></button>
          </div>
          <div class="modal-body">
            <form id="addRoleForm" action="{{ route('rolesinsert') }}" method="post">
              @csrf
              <div class="form-group mb-3">
                <label for="roleName">Nom du Rôle</label>
                <input
                  type="text"
                  class="form-control" name="libelle"
                  id="roleName"
                  placeholder="Nom du rôle"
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
        $("#roleTable").DataTable({
          pageLength: 10,
          language: {
            url: "//cdn.datatables.net/plug-ins/1.10.24/i18n/French.json",
          },
        });
      });
    </script>
  </body>
</html>
