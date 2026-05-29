@extends('app')

@section('title', 'Accueil - Le Blog')

@section('content')
    <section class="hero">
        <div>
            <p class="hero-tag">Bienvenue sur notre blog</p>
            <h1 class="hero-title">Des idees qui valent la peine d'etre lues</h1>
            <p class="hero-desc">Un espace de reflexion, d'exploration et de partage autour de sujets qui comptent.</p>
            <div class="hero-stats">
                <div><div class="stat-num">50</div><div class="stat-label">Articles publies</div></div>
                <div><div class="stat-num">5</div><div class="stat-label">Categories</div></div>
                <div><div class="stat-num">250</div><div class="stat-label">Commentaires</div></div>
            </div>
        </div>
        <div class="hero-visual">
            <div class="stack-card"><div class="card-label">Vitae</div><div class="card-title-sm">Sed molestiae omnis ratione ea enim</div><div class="card-excerpt-sm">Un article sur les mysteres du quotidien.</div></div>
            <div class="stack-card"><div class="card-label">Dignissimos</div><div class="card-title-sm">Veniam maxime autem enim</div><div class="card-excerpt-sm">Explorer les chemins inattendus.</div></div>
            <div class="stack-card"><div class="card-label" style="color:var(--accent)">A la une</div><div class="card-title-sm" style="color:#F5F0E8">Excepturi eligendi aliquid iste laboriosam</div><div class="card-excerpt-sm" style="color:#8C7B6B">Le dernier article qui fait parler.</div></div>
        </div>
    </section>

    <section class="section" style="padding-bottom:0">
        <div class="section-header">
            <h2 class="section-title">Categories</h2>
            <a href="{{ route('categories.index') }}" class="section-link">Voir toutes -></a>
        </div>
        <div class="categories-row">
            <a href="{{ route('categories.index') }}" class="cat-pill active">Tout</a>
            <a href="{{ route('categories.index') }}#vitae" class="cat-pill">Vitae</a>
            <a href="{{ route('categories.index') }}#optio" class="cat-pill">Optio</a>
            <a href="{{ route('categories.index') }}#aperiam" class="cat-pill">Aperiam</a>
        </div>
    </section>

    <section class="section">
        <div class="section-header">
            <h2 class="section-title">Derniers articles</h2>
            <a href="{{ route('articles.index') }}" class="section-link">Voir tout -></a>
        </div>
        <div class="articles-grid">
            <a href="{{ route('articles.show', 'excepturi-eligendi') }}" class="article-card featured">
                <div class="article-cat">Vitae</div>
                <h2 class="article-title">Excepturi eligendi aliquid iste laboriosam et soluta cum</h2>
                <p class="article-excerpt">Recusandae non totam rerum vero at. Vel ut soluta ipsum nihil aut natus suscipit.</p>
                <div class="article-meta"><span>Jacklyn Lueilwitz</span><span>15 juillet 2015</span><span>5 commentaires</span></div>
            </a>
            <a href="{{ route('articles.show', 'aut-repellat') }}" class="article-card">
                <div class="article-cat">Aperiam</div>
                <h3 class="article-title">Aut repellat ut qui et</h3>
                <p class="article-excerpt">Pariatur nobis dicta esse cum. Magni nesciunt facere exercitationem.</p>
                <div class="article-meta"><span>Dr. Travon Kirlin</span><span>8 oct. 2019</span></div>
            </a>
            <a href="{{ route('articles.show', 'dignissimos-eaque') }}" class="article-card">
                <div class="article-cat">Optio</div>
                <h3 class="article-title">Dignissimos et eaque aut sed fugiat et</h3>
                <p class="article-excerpt">Voluptas quod nihil voluptatum animi voluptates mollitia sed.</p>
                <div class="article-meta"><span>Dr. Jenifer Sipes</span><span>23 sept. 1988</span></div>
            </a>
        </div>
    </section>
@endsection
