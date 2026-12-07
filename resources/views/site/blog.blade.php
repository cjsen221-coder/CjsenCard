<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Blog - Sen Carrefour Jeunesse</title>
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
    <link href="{{ asset('site/lib/owlcarousel/assets/owl.carousel.min.css') }}" rel="stylesheet">
    <link href="{{ asset('site/lib/tempusdominus/css/tempusdominus-bootstrap-4.min.css') }}" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="{{ asset('site/css/bootstrap.min.css') }}" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="{{ asset('site/css/style.css') }}" rel="stylesheet">
    <link href="{{ asset('site/css/blog.css') }}" rel="stylesheet">
</head>

<body>
    <div class="container-xxl bg-white p-0">
        <!-- Spinner Start -->
        <div id="spinner"
            class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
            <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
                <span class="sr-only">Loading...</span>
            </div>
        </div>
        <!-- Spinner End -->


        <!-- Navbar & Hero Start -->
        <x-hero title="Blog" current="Blog" parent="" parentUrl="" titleSize="display-4" />
        <!-- Navbar & Hero End -->
        <!-- Intro + recherche + filtres -->
        <section class="bl-intro">
            <div class="container">
                {{-- <h5 class="section-title ff-secondary text-uppercase fw-normal text-primary">Blog</h5> --}}
                <h1 class="bl-title">Derniers articles et actualités</h1>
                {{-- <p class="bl-subtitle">
                    Jeunesse, opportunités, citoyenneté, culture… retrouvez l’essentiel de l’actualité du CJSEN.
                </p> --}}

                <form action="{{ route('site.blog') }}" method="GET" class="bl-search" role="search">
                    @if(request('category'))
                        <input type="hidden" name="category" value="{{ request('category') }}">
                    @endif
                    <i class="fa-solid fa-magnifying-glass bl-search-icon"></i>
                    <input type="text" name="search" value="{{ request('search') }}"
                        placeholder="Rechercher un article, un thème…" aria-label="Rechercher un article">
                    @if(request('search'))
                        <a href="{{ route('site.blog', array_filter(['category' => request('category')])) }}"
                            class="bl-search-clear" aria-label="Effacer la recherche">
                            <i class="fa-solid fa-circle-xmark"></i>
                        </a>
                    @endif
                    <button type="submit">Rechercher</button>
                </form>

                <nav class="bl-filters" aria-label="Catégories">
                    <a href="{{ route('site.blog', array_filter(['search' => request('search')])) }}"
                        class="bl-chip {{ request('category') ? '' : 'is-active' }}">Toutes</a>
                    @foreach($categories as $cat)
                        <a href="{{ route('site.blog', array_filter(['category' => $cat->slug, 'search' => request('search')])) }}"
                            class="bl-chip {{ request('category') === $cat->slug ? 'is-active' : '' }}">
                            {{ $cat->name }}
                        </a>
                    @endforeach
                </nav>

                @if(request()->filled('search') || request()->filled('category'))
                    <p class="bl-results">
                        <strong>{{ $blogs->total() }}</strong>
                        article{{ $blogs->total() > 1 ? 's' : '' }} trouvé{{ $blogs->total() > 1 ? 's' : '' }}
                        <a href="{{ route('site.blog') }}"><i class="fa-solid fa-rotate-left me-1"></i>Réinitialiser</a>
                    </p>
                @endif
            </div>
        </section>

        <!-- Liste des articles -->
        <section class="bl-list">
            <div class="container">
                <div class="row g-4">
                    @forelse($blogs as $blog)
                        @php
                            $words = count(preg_split('/\s+/u', trim(strip_tags($blog->content)), -1, PREG_SPLIT_NO_EMPTY));
                            $minutes = max(1, (int) ceil($words / 200));
                        @endphp
                        <div class="col-md-6 col-lg-4">
                            <article class="bl-card">
                                <a href="{{ route('blog.show', $blog) }}" class="bl-card-media">
                                    @if($blog->image)
                                        <img src="{{ asset('public/' . $blog->image) }}" alt="{{ $blog->title }}"
                                            loading="lazy">
                                    @else
                                        <div class="bl-card-placeholder"><i class="fa-regular fa-newspaper"></i></div>
                                    @endif
                                    @if($blog->category)
                                        <span class="bl-card-badge">{{ $blog->category->name }}</span>
                                    @endif
                                </a>
                                <div class="bl-card-body">
                                    <div class="bl-meta">
                                        <span><i
                                                class="fa-regular fa-calendar"></i>{{ optional($blog->published_at)->translatedFormat('d F Y') }}</span>
                                        <span><i class="fa-regular fa-clock"></i>{{ $minutes }} min de lecture</span>
                                    </div>
                                    <h3 class="bl-card-title">
                                        <a href="{{ route('blog.show', $blog) }}">{{ $blog->title }}</a>
                                    </h3>
                                    <p class="bl-card-excerpt">
                                        {{ $blog->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($blog->content), 160) }}
                                    </p>
                                    <a href="{{ route('blog.show', $blog) }}" class="bl-card-link">
                                        Lire la suite <i class="fa-solid fa-arrow-right"></i>
                                    </a>
                                </div>
                            </article>
                        </div>
                    @empty
                        <div class="col-12">
                            <div class="bl-empty">
                                <i class="fa-regular fa-face-frown-open"></i>
                                <h4>Aucun article trouvé</h4>
                                <p>Essayez d’autres mots-clés ou une autre catégorie.</p>
                                <a href="{{ route('site.blog') }}">Voir tous les articles</a>
                            </div>
                        </div>
                    @endforelse
                </div>

                <div class="bl-pagination d-flex justify-content-center mt-5">
                    {{ $blogs->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </section>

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

    <!-- Template Javascript -->
    <script src="{{ asset('site/js/main.js') }}"></script>
</body>

</html>
