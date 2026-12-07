<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>A Propos - Sen Carrefour Jeunesse</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">

    <!-- Favicon -->
    <link href="{{ asset('images/logo.ico') }}" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" rel="stylesheet" />

    <link
        href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;500;600&family=Nunito:wght@600;700;800&family=Pacifico&display=swap"
        rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="{{ asset('site/lib/animate/animate.min.css') }}" rel="stylesheet">
    <link href="{{ asset('site/lib/tempusdominus/css/tempusdominus-bootstrap-4.min.css') }}" rel="stylesheet">

    <!-- Owl Carousel -->
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css" />
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css" />

    <!-- Customized Bootstrap Stylesheet -->
    <link href="{{ asset('site/css/bootstrap.min.css') }}" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="{{ asset('site/css/style.css') }}" rel="stylesheet">
    <link href="{{ asset('site/css/accueil.css') }}" rel="stylesheet">
    <link href="{{ asset('site/css/apropos.css') }}" rel="stylesheet">
</head>

<body>
    <div class="container-xxl bg-white p-0 apropos-page">
        <!-- Spinner Start -->
        <div id="spinner"
            class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
            <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
                <span class="sr-only">Loading...</span>
            </div>
        </div>
        <!-- Spinner End -->

        <!-- Navbar & Hero Start -->
        <x-hero title="A Propos" current="A Propos" parent="" parentUrl="" titleSize="display-4" />

        <!-- Introduction -->
        <section class="ap-intro">
            <div class="ap-wrap ap-reveal">
                <blockquote>
                    Donner à la jeunesse les moyens de se transformer elle-même.
                </blockquote>
            </div>
        </section>

        <!-- Blocs empilés : Historique, Missions, Valeurs -->
        <section class="ap-stack">
            <div class="ap-wrap">

                <article class="ap-card" id="historique" style="--i:0">
                    <div class="ap-card-media">
                        <img src="{{ asset('media/19.jpg') }}" alt="Notre historique">
                    </div>
                    <div class="ap-card-body">
                        <h2 class="ap-title">Notre Historique</h2>
                        <p>
                            En Afrique, la jeunesse représente plus de 60% de la population : une chance, mais aussi des
                            défis immenses. De ce constat est né Sen Carrefour Jeunesse (CJSEN), une réponse à la soif de
                            repères et d’opportunités des jeunes.
                        </p>
                    </div>
                </article>

                <article class="ap-card ap-flip" id="missions" style="--i:1">
                    <div class="ap-card-media">
                        <img src="{{ asset('media/15.jpg') }}" alt="Nos missions">
                    </div>
                    <div class="ap-card-body">
                        <h2 class="ap-title">Nos Missions</h2>
                        <p>
                            Accompagner la jeunesse du Sénégal, d’Afrique et du monde par l’information, la formation,
                            l’orientation et la sensibilisation, pour faire des choix éclairés et devenir des citoyens
                            responsables.
                        </p>
                    </div>
                </article>

                <article class="ap-card" id="valeurs" style="--i:2">
                    <div class="ap-card-media">
                        <img src="{{ asset('media/16.jpg') }}" alt="Nos valeurs">
                    </div>
                    <div class="ap-card-body">
                        <h2 class="ap-title">Nos Valeurs</h2>
                        <div class="ap-chips">
                            <span class="ap-chip"><i class="fa-solid fa-handshake-angle"></i>Engagement</span>
                            <span class="ap-chip"><i class="fa-solid fa-scale-balanced"></i>Responsabilité</span>
                            <span class="ap-chip"><i class="fa-solid fa-share-nodes"></i>Partage</span>
                            <span class="ap-chip"><i class="fa-solid fa-star"></i>Exemplarité</span>
                            <span class="ap-chip"><i class="fa-solid fa-landmark-flag"></i>Citoyenneté active</span>
                            <span class="ap-chip"><i class="fa-solid fa-seedling"></i>Epanouissement</span>
                        </div>
                    </div>
                </article>

            </div>
        </section>

        <!-- Antennes -->
        <section class="ap-antennes" id="relations">
            <div class="ap-wrap">
                <h2 class="ap-title ap-center ap-reveal">Nos Antennes</h2>
                <p class="ap-lead ap-reveal" style="--d:1">
                    Des antennes locales pour rester proches des bénéficiaires.
                </p>

                <div class="ap-antennes-grid">
                    <div class="map-container ap-reveal">
                        <img src="{{ asset('media/senegalregions.png') }}" alt="Carte des régions du Sénégal">
                        <!-- Dakar -->
                        <div class="pin" style="top: 42%; left: 2%;"></div>
                        <!-- Thiès -->
                        <div class="pin" style="top: 45%; left: 10%;"></div>
                        <!-- Keur Moussa Frontière (Zone Kaolack) -->
                        <div class="pin" style="top: 62%; left: 30%;"></div>
                    </div>

                    <div class="ap-antenne-list">
                        <div class="ap-antenne-row ap-reveal" style="--d:1">
                            <h4>Antenne de Dakar</h4>
                            <p>Siège principal — coordination des projets et formations.</p>
                        </div>
                        <div class="ap-antenne-row ap-reveal" style="--d:2">
                            <h4>Antenne de Thiès</h4>
                            <p>Développement et autonomisation des jeunes.</p>
                        </div>
                        <div class="ap-antenne-row ap-reveal" style="--d:3">
                            <h4>Antenne de Keur Moussa</h4>
                            <p>Actions éducatives et promotion des enfants.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Partenaires -->
        <section class="ap-partners" id="partenariats">
            <div class="ap-wrap">
                <h2 class="ap-title ap-center ap-reveal">Nos partenaires</h2>
                <p class="ap-lead ap-reveal" style="--d:1">
                    Ils partagent notre vision d’un développement inclusif et durable.
                </p>

                @php
                    // Une ligne par partenaire : 'Nom' => 'chemin/logo.png'
                    $partenaires = [
                        'Partenaire 1' => 'public/partenaires/todo.jpeg',
                        // 'Partenaire 2' => 'partenaires/todo.jpeg',
                    ];
                @endphp

                <div class="logos-grid">
                    @foreach($partenaires as $nom => $logo)
                        <div class="logo-item ap-reveal" style="--d:{{ $loop->index }}">
                            <img src="{{ asset($logo) }}" alt="{{ $nom }}" loading="lazy">
                        </div>
                    @endforeach
                </div>

                <div class="ap-cta ap-reveal">
                    <a href="{{ url('/contact') }}" class="ap-btn">Devenir partenaire</a>
                </div>
            </div>
        </section>

        <!-- ======================= Témoignages ======================= -->
        <div class="container-xxl py-4 wow fadeInUp" data-wow-delay="0.1s">
            <div class="container-fluid">
                <div class="text-center">
                    <h5 class="section-title ff-secondary text-uppercase text-center text-primary fw-normal">Témoignages
                    </h5>
                    <h1 class="mb-5">Témoignages de nos membres</h1>
                </div>

                @if($temoignages->count() > 1)
                    <div class="owl-carousel testimonial-carousel owl-theme">
                        @foreach($temoignages as $temoignage)
                            <div class="testimonial-item bg-transparent border rounded p-4 text-center">
                                <i class="fa fa-quote-left fa-2x text-primary mb-3"></i>
                                <p>{{ $temoignage->message }}</p>
                                <div class="d-flex align-items-center justify-content-center mt-3">
                                    <img class="img-fluid flex-shrink-0 rounded-circle"
                                        src="{{ $temoignage->image ? asset('public/' . $temoignage->image) : asset('media/default-avatar.jpg') }}"
                                        alt="{{ $temoignage->nom }}" style="width:50px; height:50px; object-fit:cover;">
                                    <div class="ps-3 text-left">
                                        <h5 class="mb-1">{{ $temoignage->nom }}</h5>
                                        <small>{{ $temoignage->profession }}</small>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @elseif($temoignages->count() == 1)
                    <div class="testimonial-item bg-transparent border rounded p-4 text-center mx-auto"
                        style="max-width: 400px;">
                        <i class="fa fa-quote-left fa-2x text-primary mb-3"></i>
                        <p>{{ $temoignages->first()->message }}</p>
                        <div class="d-flex align-items-center justify-content-center mt-3">
                            <img class="img-fluid flex-shrink-0 rounded-circle"
                                src="{{ $temoignages->first()->image ? asset('public/' . $temoignages->first()->image) : asset('media/default-avatar.jpg') }}"
                                alt="{{ $temoignages->first()->nom }}" style="width:50px; height:50px; object-fit:cover;">
                            <div class="ps-3 text-left">
                                <h5 class="mb-1">{{ $temoignages->first()->nom }}</h5>
                                <small>{{ $temoignages->first()->profession }}</small>
                            </div>
                        </div>
                    </div>
                @else
                    <p class="text-center text-muted">Aucun témoignage pour le moment.</p>
                @endif
            </div>

            <div class="text-center mt-4">
                <button class="btn btn-temoignage px-4 py-2" data-bs-toggle="modal" data-bs-target="#temoignageModal">
                    ✍️ Laisser un témoignage
                </button>
            </div>

            <div class="modal fade" id="temoignageModal" tabindex="-1" aria-labelledby="temoignageModalLabel"
                aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-lg">
                    <div class="modal-content">

                        <div class="modal-header">
                            <h5 class="modal-title" id="temoignageModalLabel">✍️ Ajouter un témoignage</h5>
                            <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal"></button>
                        </div>

                        <div class="modal-body p-4">

                            @if(session('success'))
                                <div class="alert alert-success mb-3">
                                    ✅ Votre témoignage a été envoyé et sera publié après validation.
                                </div>
                            @endif

                            <form action="{{ route('temoignages.store.user') }}" method="POST"
                                enctype="multipart/form-data">
                                @csrf

                                <div class="mb-3">
                                    <label class="form-label">Nom *</label>
                                    <input type="text" name="nom" class="form-control" required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Profession (optionnel)</label>
                                    <input type="text" name="profession" class="form-control">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Message *</label>
                                    <textarea name="message" rows="4" class="form-control" required></textarea>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Image *</label>
                                    <input type="file" name="image" class="form-control" required>
                                </div>

                                <button class="btn btn-primary w-100 py-2 mt-3 rounded-3 btn-send">
                                    ✅ Envoyer le témoignage
                                </button>
                            </form>

                        </div>
                        <div class="bottom-close-btn d-block d-sm-none">
                            <button type="button" data-bs-dismiss="modal">Fermer</button>
                        </div>

                    </div>
                </div>
            </div>
        </div>
        <!-- ======================= Fin Témoignages ======================= -->

        <!-- Footer Start -->
        @include('site.layouts.footer')
        <!-- Footer End -->

        <!-- Back to Top -->
        <a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top"><i class="bi bi-arrow-up"></i></a>
    </div>

    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('site/lib/wow/wow.min.js') }}"></script>
    <script src="{{ asset('site/lib/easing/easing.min.js') }}"></script>
    <script src="{{ asset('site/lib/waypoints/waypoints.min.js') }}"></script>
    <script src="{{ asset('site/lib/counterup/counterup.min.js') }}"></script>
    <script src="{{ asset('site/lib/owlcarousel/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('site/lib/tempusdominus/js/moment.min.js') }}"></script>
    <script src="{{ asset('site/lib/tempusdominus/js/moment-timezone.min.js') }}"></script>
    <script src="{{ asset('site/lib/tempusdominus/js/tempusdominus-bootstrap-4.min.js') }}"></script>


    <!-- jQuery (nécessaire pour Counter-Up 1) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>

    <script>
        (function () {
            var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

            // Apparition progressive
            var items = document.querySelectorAll('.ap-reveal');
            if (reduce || !('IntersectionObserver' in window)) {
                items.forEach(function (el) { el.classList.add('ap-in'); });
            } else {
                var io = new IntersectionObserver(function (entries) {
                    entries.forEach(function (e) {
                        if (e.isIntersecting) { e.target.classList.add('ap-in'); io.unobserve(e.target); }
                    });
                }, { threshold: 0.15 });
                items.forEach(function (el) { io.observe(el); });
            }

            // Empilement : le bloc précédent recule légèrement quand le suivant le recouvre
            var cards = Array.prototype.slice.call(document.querySelectorAll('.ap-card'));
            if (reduce || cards.length < 2) return;
            var ticking = false;
            function update() {
                var desktop = window.innerWidth > 768;
                cards.forEach(function (card, i) {
                    var next = cards[i + 1];
                    if (!desktop || !next) { card.style.transform = ''; card.style.filter = ''; return; }
                    var top = parseFloat(getComputedStyle(card).top) || 0;
                    var h = card.offsetHeight;
                    var dist = next.getBoundingClientRect().top - top;
                    var p = Math.min(Math.max(1 - dist / h, 0), 1);
                    card.style.transform = 'scale(' + (1 - p * 0.05) + ')';
                    card.style.filter = 'brightness(' + (1 - p * 0.06) + ')';
                });
                ticking = false;
            }
            window.addEventListener('scroll', function () {
                if (!ticking) { ticking = true; requestAnimationFrame(update); }
            }, { passive: true });
            window.addEventListener('resize', update);
            update();
        })();
    </script>

    <script>
        $(document).ready(function () {
            $('.testimonial-carousel').owlCarousel({
                loop: true,
                margin: 20,
                nav: false,
                dots: true,
                autoplay: true,
                autoplayTimeout: 4000,
                autoplayHoverPause: true,
                responsive: {
                    0: { items: 1 },
                    768: { items: 2 },
                    992: { items: 3 }
                }
            });
        });
    </script>

    <!-- Template Javascript -->
    <script src="{{ asset('site/js/main.js') }}"></script>
</body>

</html>
