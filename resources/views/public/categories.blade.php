@extends('app')

@section('title', 'Categories - Le Blog')

@section('content')
    <div class="page-header">
        <div class="page-tag">Explorer</div>
        <h1 class="page-title">Categories</h1>
        <p class="page-desc">Parcourez notre contenu organise en thematiques distinctes.</p>
    </div>

    <div class="cats-content">
        @foreach (['vitae' => 'Vitae', 'dignissimos' => 'Dignissimos', 'optio' => 'Optio', 'aperiam' => 'Aperiam', 'tenetur' => 'Tenetur'] as $id => $name)
            <div class="cat-section" id="{{ $id }}">
                <div class="cat-section-header">
                    <div class="cat-section-meta">
                        <div class="cs-tag">Categorie</div>
                        <div class="cs-name">{{ $name }}</div>
                        <div class="cs-desc">Une selection d'articles pour cette categorie.</div>
                        <div class="cs-count">10 articles publies</div>
                        <a href="{{ route('articles.index') }}" class="cs-link">Voir tous les articles -></a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endsection
