@extends('dashboard')

@section('title', 'Reglages')

@section('content')
    <div class="grid-layout">
        <div class="settings-nav">
            <button class="settings-nav-item active">General</button>
            <button class="settings-nav-item">Compte</button>
            <button class="settings-nav-item">Securite</button>
        </div>

        <div class="settings-panels">
            <div class="panel">
                <div class="panel-header"><div><div class="panel-title--lg">Informations du blog</div><div class="panel-desc">Parametres generaux</div></div></div>
                <div class="panel-body">
                    <div class="form-group"><label class="form-label">Nom du blog</label><input class="form-control" value="Le Blog"></div>
                    <div class="form-group"><label class="form-label">Description</label><textarea class="form-control">Un blog Laravel.</textarea></div>
                </div>
                <div class="panel-footer"><button class="btn btn-primary">Enregistrer</button></div>
            </div>
        </div>
    </div>
@endsection
