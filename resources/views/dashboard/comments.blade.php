@extends('dashboard')

@section('title', 'Commentaires')

@section('content')
    <div class="stats-row">
        <div class="stat-card stat-card--icon"><div class="stat-icon">T</div><div><div class="stat-num">250</div><div class="stat-lbl">Total</div></div></div>
        <div class="stat-card stat-card--icon"><div class="stat-icon">P</div><div><div class="stat-num">12</div><div class="stat-lbl">En attente</div></div></div>
    </div>

    <div class="comments-list">
        <div class="comment-row pending">
            <div class="c-avatar user-avatar">UR</div>
            <div><div class="c-meta"><span class="c-author">Ut Reiciendis</span><span class="badge badge-pending">En attente</span></div><div class="c-text">Un commentaire a moderer.</div></div>
            <div class="c-actions"><button class="btn btn-success">Approuver</button><button class="btn btn-danger">Spam</button></div>
        </div>
    </div>
@endsection
