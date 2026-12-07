<!DOCTYPE html>
<html lang="en">

<head>
    @php
        $ogTitle = $blog->title;
        $ogDescription = $blog->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($blog->content), 160);
        $ogImage = $blog->image ? asset('public/' . $blog->image) : asset('images/og-default.jpg');
    @endphp

    <title>{{ $ogTitle }} - Sen Carrefour Jeunesse</title>
    <meta name="description" content="{{ $ogDescription }}">

    <!-- Aperçu WhatsApp / Facebook / LinkedIn -->
    <meta property="og:type" content="article">
    <meta property="og:site_name" content="Sen Carrefour Jeunesse">
    <meta property="og:locale" content="fr_FR">
    <meta property="og:title" content="{{ $ogTitle }}">
    <meta property="og:description" content="{{ $ogDescription }}">
    <meta property="og:url" content="{{ route('blog.show', $blog) }}">
    <meta property="og:image" content="{{ $ogImage }}">
    <meta property="og:image:alt" content="{{ $ogTitle }}">
    @if($blog->published_at)
        <meta property="article:published_time" content="{{ $blog->published_at->toAtomString() }}">
    @endif
    @if($blog->category)
        <meta property="article:section" content="{{ $blog->category->name }}">
    @endif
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
        <x-hero title="{{ $blog->title }}" current="{{ $blog->title }}" parent="Blog"
            parentUrl="{{ route('site.blog') }}" titleSize="display-4" />
        <!-- Navbar & Hero End -->


        <div class="container-xxl py-5">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        @if($blog->category)
                            <a href="{{ route('site.blog', ['category' => $blog->category->slug]) }}"
                                class="badge bg-primary text-decoration-none mb-3">{{ $blog->category->name }}</a>
                        @endif
                        <h1 class="mb-2">{{ $blog->title }}</h1>
                        <p class="text-muted mb-4">
                            <i class="far fa-calendar-alt me-1"></i>{{ $blog->published_at->translatedFormat('d F Y') }}
                        </p>

                        @if($blog->image)
                            <img src="{{ asset('public/' . $blog->image) }}" alt="{{ $blog->title }}"
                                class="img-fluid rounded w-100 mb-4" style="max-height: 450px; object-fit: cover;">
                        @endif

                        @if($blog->excerpt)
                            <p class="lead fst-italic">{{ $blog->excerpt }}</p>
                        @endif

                        <div class="blog-content" style="line-height: 1.8;">
                            {!! nl2br(e($blog->content)) !!}
                        </div>

                        @if($related->count())
                            <hr class="my-5">
                            <h4 class="mb-3">Dans la même catégorie</h4>
                            <ul class="list-unstyled">
                                @foreach($related as $item)
                                    <li class="mb-2">
                                        <a href="{{ route('blog.show', $item) }}">{{ $item->title }}</a>
                                        <small class="text-muted">· {{ $item->published_at->translatedFormat('d F Y') }}</small>
                                    </li>
                                @endforeach
                            </ul>
                        @endif

                        <a href="{{ route('site.blog') }}" class="btn btn-outline-primary mt-4">← Retour au blog</a>
                    </div>
                </div>
            </div>
        </div>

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
