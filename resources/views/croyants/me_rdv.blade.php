@include('croyants/menu_c')
        <div class="container">
          <div class="page-inner">
            <div class="page-header">
              @if(session('success'))
              <script>
              Swal.fire({
                  icon: 'success',
                  title: 'Succès',
                  text: "{{ session('success') }}",
                  timer: 2500,
                  showConfirmButton: false
              });
              </script>
              @endif

              @if(session('error'))
              <script>
              Swal.fire({
                  icon: 'error',
                  title: 'Erreur',
                  text: "{{ session('error') }}",
                  timer: 2500,
                  showConfirmButton: false
              });
              </script>
              @endif

              <h4 class="page-title">Mes Rendez-vous</h4>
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
                  <a href="#">Mes Rendez-vous</a>
                </li>
              </ul>
            </div>

            <div class="row">
              <div class="col-md-12">
                <div class="card">
                  <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title">Rendez-vous Confirmés et En Attente</h4>
                    <a href="{{ route('p_rdv') }}" class="btn btn-primary btn-sm">
                      <i class="fas fa-plus mr-2"></i> Nouveau Rendez-vous
                    </a>
                  </div>
                  <div class="card-body">
                    <div class="table-responsive">
                      <table
                        id="appointmentTable"
                        class="display table table-striped table-hover">
                        <thead>
                          <tr>
                            <th>ID</th>
                            <th>Pasteur</th>
                            <th>Date</th>
                            <th>Heure</th>                            
                            <th>Statut</th>
                            <th>Actions</th>
                          </tr>
                        </thead>
                        <tbody>
                        @foreach($demandes as $demande)
                          <tr>
                            <td>{{ $demande->id }}</td>

                            <td>
                                {{ $demande->p_rdv->user->prenom ?? '' }}
                                {{ $demande->p_rdv->user->nom ?? '' }}
                            </td>

                            <td>{{ $demande->p_rdv->jours }}</td>

                            <td>
                                {{ $demande->p_rdv->h_debut }} - {{ $demande->p_rdv->h_fin }}
                            </td>

                            <td>
                                @if($demande->statut == 'accepte')
                                    <span class="badge badge-success">Accepté</span>
                                @elseif($demande->statut == 'reprogramme')
                                    <span class="badge badge-warning">En attente</span>
                                @else
                                    <span class="badge badge-secondary">En cours</span>
                                @endif
                            </td>

                            <td>
                                <form class="annulerForm" action="{{ route('rdv.annuler', $demande->id) }}" method="POST">
                                  @csrf
                                  <button type="button" class="btn btn-sm btn-danger btnAnnuler" title="Annuler">
                                      <i class="fas fa-times"></i>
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
    <script>
      document.querySelectorAll('.btnAnnuler').forEach(button => {
          button.addEventListener('click', function () {
              let form = this.closest('.annulerForm');

              Swal.fire({
                  title: "Confirmer l'annulation ?",
                  text: "Cette action supprimera définitivement votre demande.",
                  icon: "warning",
                  showCancelButton: true,
                  confirmButtonText: "Oui, annuler",
                  cancelButtonText: "Non",
              }).then((result) => {
                  if (result.isConfirmed) {
                      form.submit();
                  }
              });
          });
      });
    </script>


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
