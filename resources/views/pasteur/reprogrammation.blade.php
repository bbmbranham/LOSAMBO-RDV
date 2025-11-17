@include('pasteur/menu_p')
@if (session('succes'))
    <div class="alert alert-success">
        {{ session('succes') }}
    </div>
@endif
        <div class="container">
          <div class="page-inner">
            <div class="page-header">
              <h4 class="page-title">Demandes de Reprogrammation</h4>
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
                  <a href="#">Demandes de Reprogrammation</a>
                </li>
              </ul>
            </div>

            <div class="row">
              <div class="col-md-12">
                <div class="card">
    <div class="card-header">
        <h4 class="card-title">
            Demandes de Reprogrammation en Attente ({{ $reprogrammations->count() }})
        </h4>
    </div>

    <div class="card-body">
        <div class="list-group">

        @foreach($reprogrammations as $demande)
            <div class="list-group-item">
                <div class="d-flex justify-content-between align-items-center">

                    <div>
                        <h6 class="mb-1">{{ $demande->croyant->prenom }} {{ $demande->croyant->nom }}</h6>

                        <small class="text-muted">
                            Rendez-vous original : {{ $demande->rdv->date }} 
                            {{ $demande->rdv->h_debut }} - {{ $demande->rdv->h_fin }}
                        </small>

                       
                        <p class="mb-0">
                            <strong>Créneau proposé :</strong>
                            {{ $demande->new_date }} {{ $demande->new_h_debut }} - {{ $demande->new_h_fin }}
                        </p>
                    </div>

                    <div>
                        <form action="{{ route('rdv.accepter', $demande->id) }}" method="POST">
                            @csrf
                            <button class="btn btn-sm btn-success mb-2">
                                <i class="fas fa-check mr-1"></i> Accepter
                            </button>
                        </form>

                        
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
      function acceptReschedule() {
        alert("Reprogrammation acceptée !");
        location.reload();
      }

      function refuseReschedule() {
        alert("Reprogrammation refusée !");
        location.reload();
      }
    </script>
  </body>
</html>
