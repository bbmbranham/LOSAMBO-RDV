  @include('croyants/menu_c')
@if (session('succes'))
    <div class="alert alert-success">
        {{ session('succes') }}
    </div>
@endif
  <div class="container">
    <div class="page-inner">
      <div class="page-header">
        <h4 class="page-title">Programmes Disponibles</h4>
        <ul class="breadcrumbs">
          <li class="nav-home">
            <a href="{{ route('croyant_dashboard')}}">
              <i class="fas fa-home"></i>
            </a>
          </li>
          <li class="separator">
            <i class="fas fa-chevron-right"></i>
          </li>
          <li class="nav-item"><a href="#">Voir les Programmes</a></li>
        </ul>
      </div>

      <div class="row">

        @forelse($pasteurs as $pasteur)
        <div class="col-md-6 mb-4">
          <div class="card border">

            <!-- HEADER = nom du pasteur -->
            <div class="card-header bg-primary text-white">
              <h5 class="mb-0">Pasteur {{ $pasteur->prenom }} {{ $pasteur->nom }}</h5>
              <small>Disponibilités</small>
            </div>

            <div class="card-body">
              <p>
                <strong>Contact :</strong> {{ $pasteur->telephone ?? 'Non disponible' }}
              </p>

              <div class="list-group">
                @forelse($pasteur->pRdv as $rdv)
                <div class="list-group-item">
                  <div class="d-flex justify-content-between align-items-center">
                    <div>
                      <h6 class="mb-1">
                        {{ \Carbon\Carbon::parse($rdv->jours)->translatedFormat('l d F Y') }}
                      </h6>
                      <small class="text-muted">{{ $rdv->h_debut }} - {{ $rdv->h_fin }}</small>
                    </div>

                    <form action="{{ route('rdv.demander') }}" method="POST">
                      @csrf
                      <input type="hidden" name="rdv_id" value="{{ $rdv->id }}">
                      <button class="btn btn-sm btn-primary">Demander</button>
                    </form>
                  </div>
                </div>
                @empty
                <p class="text-muted">Aucune disponibilité.</p>
                @endforelse
              </div>
            </div>

          </div>
        </div>
        @empty
        <p class="text-center">Aucun pasteur disponible.</p>
        @endforelse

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
      function requestAppointment(pastor, datetime) {
        const message = `Demande de rendez-vous avec ${pastor} le ${datetime} envoyée !`;
        alert(message);
        // Redirection vers la page de mes rendez-vous
        setTimeout(() => {
          window.location.href = "{{ route('p_rdv') }}";
        }, 1000);
      }
    </script>
  </body>
</html>
