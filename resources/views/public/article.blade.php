@extends('app')

@section('title', 'Article - Le Blog')

@section('content')
    <div class="article-hero">
        <div class="breadcrumb">
            <a href="{{ route('home') }}">Accueil</a>
            <span>/</span>
            <a href="{{ route('articles.index') }}">Articles</a>
            <span>/</span>
            <span>{{ $slug }}</span>
        </div>
        <div class="article-cat">Optio</div>
        <h1 class="article-title">Excepturi eligendi aliquid iste laboriosam et soluta cum</h1>
        <div class="article-meta-bar">
            <div class="author-block"><div class="author-avatar">JL</div><div><div class="author-name">Jacklyn Lueilwitz</div><div class="author-sub">Auteur</div></div></div>
            <div class="meta-item"><strong>Publie le</strong> 15 juillet 2015</div>
            <div class="meta-item"><strong>5</strong> commentaires</div>
        </div>
    </div>

    <div class="article-layout">
        <main class="article-body">
            <p class="article-lead">Recusandae non totam rerum vero at. Vel ut soluta ipsum nihil aut natus suscipit.</p>
            <div class="article-content">
                <p>Excepturi consequuntur et voluptatem adipisci doloribus et. Tenetur eligendi earum qui sunt qui.</p>
                <h2>Une perspective nouvelle</h2>
                <p>Aut amet repellendus totam molestiae error. Doloremque qui aspernatur soluta laboriosam.</p>
            </div>
        </main>
    </div>
@endsection
