@extends('dashboard')

@section('title', 'Utilisateurs')

@section('content')
    <div class="panel">
        <div class="panel-header"><div class="panel-title">Utilisateurs</div><button class="btn btn-primary">Nouvel utilisateur</button></div>
        <table>
            <thead><tr><th>Nom</th><th>Role</th><th>Email</th><th>Actions</th></tr></thead>
            <tbody>
                <tr><td><div class="user-cell"><div class="user-init">A</div>Admin</div></td><td>Administrateur</td><td>admin@example.com</td><td class="actions"><button class="btn btn-edit">Editer</button></td></tr>
            </tbody>
        </table>
    </div>
@endsection
