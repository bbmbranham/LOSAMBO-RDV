@include('pasteur/menu_p')
        <div class="container">
          <div class="page-inner">
            <div class="page-header">
              <h4 class="page-title">Demandes de Rendez-vous</h4>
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
                  <a href="#">Demandes de Rendez-vous</a>
                </li>
              </ul>
            </div>

            <div class="row">
              <div class="col-md-12">
                <div class="card">
                  <div class="card-header">
                    <h4 class="card-title">Demandes en Attente</h4>
                  </div>
                  <div class="card-body">
                    <div class="list-group">
                    @foreach($demandes as $demande)
                    <div class="list-group-item">
                        <div class="d-flex justify-content-between align-items-center">

                            <div>
                                <h6 class="mb-1">{{ $demande->croyant->prenom }} {{ $demande->croyant->nom }}</h6>
                                <small class="text-muted">
                                    Demande reçue le {{ $demande->created_at->format('Y-m-d à H:i') }}
                                </small>

                                <p class="mb-0 mt-2">
                                    <strong>Créneau :</strong>
                                    {{ $demande->rdv->jours }} |
                                    {{ $demande->rdv->h_debut }} - {{ $demande->rdv->h_fin }}
                                </p>
                            </div>

                            <div>
                                {{-- SI LA DEMANDE EST ACCEPTÉE --}}
                                @if($demande->statut === 'accepte')
                                    
                                    <button class="btn btn-sm btn-success mb-2" disabled>
                                        ✔ Accepté
                                    </button>

                                {{-- SI LA DEMANDE EST EN ATTENTE --}}
                                @else
                                    <form action="{{ route('rdv.accepter', $demande->id) }}" method="POST">
                                        @csrf
                                        <button class="btn btn-sm btn-success mb-2">
                                            <i class="fas fa-check mr-1"></i> Accepter
                                        </button>
                                    </form>

                                    {{-- Afficher Reprogrammer SEULEMENT si non accepté --}}
                                    <form action="{{ route('rdv.reprogrammer', $demande->id) }}" method="POST">
                                        @csrf
                                        <button class="btn btn-sm btn-warning">
                                            <i class="fas fa-sync-alt mr-1"></i> Reprogrammer
                                        </button>
                                    </form>
                                @endif
                            </div>

                        </div>
                    </div>
                    @endforeach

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

    <script>
      function acceptRequest() {
        alert("Rendez-vous accepté !");
        location.reload();
      }

      function rescheduleRequest() {
        alert("Demande de reprogrammation envoyée au croyant !");
        location.reload();
      }
    </script>
  </body>
</html>
