@extends('dashboard')

@section('title', 'Articles')

@section('content')
    <div class="toolbar">
        <input type="search" class="search-input" placeholder="Rechercher un article...">
        <button class="btn btn-primary">Nouvel article</button>
    </div>

    <div class="panel">
        <div class="panel-header"><div class="panel-title">Articles</div></div>
        <table>
            <thead><tr><th>Titre</th><th>Categorie</th><th>Statut</th><th>Actions</th></tr></thead>
            <tbody>
                <tr><td>Excepturi eligendi aliquid iste laboriosam</td><td>Optio</td><td><span class="badge badge-published">Publie</span></td><td class="actions"><button class="btn btn-edit">Editer</button></td></tr>
                <tr><td>Aut repellat ut qui et</td><td>Aperiam</td><td><span class="badge badge-draft">Brouillon</span></td><td class="actions"><button class="btn btn-edit">Editer</button></td></tr>
            </tbody>
        </table>
    </div>
@endsection
