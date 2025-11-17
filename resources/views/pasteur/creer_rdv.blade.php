@include('pasteur/menu_p')
@if (session('succes'))
    <div class="alert alert-success">
        {{ session('succes') }}
    </div>
@endif
        <div class="container">
          <div class="page-inner">
            <div class="page-header">
              <h4 class="page-title">Créer un Nouveau Rendez-vous</h4>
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
                  <a href="#">Créer un Rendez-vous</a>
                </li>
              </ul>
            </div>

            <div class="row">
              <div class="col-md-8 offset-md-2">
                <div class="card">
                  <div class="card-header">
                    <h4 class="card-title">Formulaire de Création de Rendez-vous</h4>
                  </div>
                  <div class="card-body">
                    <form id="createAppointmentForm" action="{{ route('rdv.store') }}" method="POST">
                      @csrf

                      <div class="form-group mb-3">
                          <label for="appointmentDate">Date du Rendez-vous</label>
                          <input
                              type="date"
                              class="form-control"
                              id="appointmentDate"
                              name="jours"
                              required
                          />
                      </div>

                      <div class="row">
                          <div class="col-md-6">
                              <div class="form-group mb-3">
                                  <label for="startTime">Heure de Début</label>
                                  <input
                                      type="time"
                                      class="form-control"
                                      id="startTime"
                                      name="h_debut"
                                      required
                                  />
                              </div>
                          </div>

                          <div class="col-md-6">
                              <div class="form-group mb-3">
                                  <label for="endTime">Heure de Fin</label>
                                  <input
                                      type="time"
                                      class="form-control"
                                      id="endTime"
                                      name="h_fin"
                                      required
                                  />
                              </div>
                          </div>
                      </div>

                      <div class="form-group">
                          <button type="submit" class="btn btn-primary">
                              <i class="fas fa-save mr-2"></i> Créer le Rendez-vous
                          </button>
                          <a href="#" class="btn btn-secondary">
                              <i class="fas fa-times mr-2"></i> Annuler
                          </a>
                      </div>
                  </form>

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

    <script>
      document.getElementById("isRecurring").addEventListener("change", function () {
        const recurringOptions = document.getElementById("recurringOptions");
        if (this.checked) {
          recurringOptions.style.display = "block";
        } else {
          recurringOptions.style.display = "none";
        }
      });

      document
        .getElementById("createAppointmentForm")
        .addEventListener("submit", function (e) {
          e.preventDefault();
          alert("Rendez-vous créé avec succès !");
          // Redirection vers la page de gestion des rendez-vous
          window.location.href = "{{ route('gestion_rdv') }}";
        });
    </script>
  </body>
</html>
