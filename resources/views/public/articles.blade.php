@extends('app')

@section('title', 'Articles - Le Blog')

@section('content')
    <div class="page-header">
        <div class="page-tag">Blog</div>
        <h1 class="page-title">Tous les articles</h1>
        <p class="page-count">50 articles publies dans 5 categories</p>
    </div>

    <div class="main-layout">
        <div class="articles-col">
            <div class="articles-list">
                @foreach (['excepturi-eligendi' => 'Excepturi eligendi aliquid iste laboriosam et soluta cum', 'aut-repellat' => 'Aut repellat ut qui et', 'dignissimos-eaque' => 'Dignissimos et eaque aut sed fugiat et'] as $slug => $title)
                    <a href="{{ route('articles.show', $slug) }}" class="article-item">
                        <div>
                            <div class="ai-cat">Optio</div>
                            <div class="ai-title">{{ $title }}</div>
                            <div class="ai-excerpt">Un extrait court pour presenter le contenu de cet article.</div>
                            <div class="ai-meta"><span>Equipe du blog</span><span>2026</span><span>5 commentaires</span></div>
                        </div>
                        <div class="ai-thumb c1">{{ strtoupper(substr($title, 0, 1)) }}</div>
                    </a>
                @endforeach
            </div>
        </div>

        <aside class="sidebar-col">
            <div class="sidebar-block">
                <div class="sidebar-label">Categories</div>
                <a href="{{ route('categories.index') }}#vitae" class="cat-item">Vitae <span class="cat-count">10 articles</span></a>
                <a href="{{ route('categories.index') }}#optio" class="cat-item">Optio <span class="cat-count">10 articles</span></a>
                <a href="{{ route('categories.index') }}#aperiam" class="cat-item">Aperiam <span class="cat-count">10 articles</span></a>
            </div>
        </aside>
    </div>
@endsection
