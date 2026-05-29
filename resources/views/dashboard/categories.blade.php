@extends('dashboard')

@section('title', 'Categories')

@section('content')
    <div class="grid-layout">
        <div class="panel">
            <div class="panel-header"><div class="panel-title">Categories</div><button class="btn btn-primary">Nouvelle categorie</button></div>
            <table>
                <thead><tr><th>Nom</th><th>Articles</th><th>Actions</th></tr></thead>
                <tbody>
                    <tr><td>Vitae</td><td><span class="cat-count">10</span></td><td class="actions"><button class="btn btn-edit">Editer</button></td></tr>
                    <tr><td>Optio</td><td><span class="cat-count">10</span></td><td class="actions"><button class="btn btn-edit">Editer</button></td></tr>
                </tbody>
            </table>
        </div>
    </div>
@endsection
