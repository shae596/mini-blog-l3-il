@extends('dashboard')

@section('title', 'Dashboard')

@section('content')
    <div class="stats-grid">
        <div class="stat-card stat-card--bar"><div class="stat-label">Articles</div><div class="stat-value">50</div><div class="stat-change up">+4 ce mois</div></div>
        <div class="stat-card stat-card--bar green"><div class="stat-label">Categories</div><div class="stat-value">5</div><div class="stat-change">Stables</div></div>
        <div class="stat-card stat-card--bar orange"><div class="stat-label">Commentaires</div><div class="stat-value">250</div><div class="stat-change up">+18 cette semaine</div></div>
        <div class="stat-card stat-card--bar yellow"><div class="stat-label">Utilisateurs</div><div class="stat-value">305</div><div class="stat-change">Lecteurs actifs</div></div>
    </div>

    <div class="dash-grid">
        <div class="panel">
            <div class="panel-header">
                <div class="panel-title">Activite recente</div>
                <a href="{{ route('dashboard.articles') }}" class="panel-action">Voir les articles</a>
            </div>
            <div class="activity-list">
                <div class="activity-item"><div class="activity-dot"></div><div><div class="activity-text">Nouvel article publie</div><div class="activity-time">Aujourd'hui</div></div></div>
                <div class="activity-item"><div class="activity-dot green"></div><div><div class="activity-text">Commentaires approuves</div><div class="activity-time">Hier</div></div></div>
            </div>
        </div>

        <div class="panel">
            <div class="panel-header"><div class="panel-title">Acces rapide</div></div>
            <div class="panel-body">
                <a href="{{ route('home') }}" class="btn btn-ghost">Voir le blog</a>
            </div>
        </div>
    </div>
@endsection
