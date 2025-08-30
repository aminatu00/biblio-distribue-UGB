@extends('layouts.admin')

@section('title', 'Tableau de Bord')

@section('content')
<div class="welcome-section">
    <div class="row">
        <div class="col-md-8">
            <h2>Bienvenue sur le Tableau de Bord</h2>
            <p class="lead">Gérez votre bibliothèque efficacement avec tous les outils à disposition.</p>
        </div>
        <div class="col-md-4 text-center">
            <i class="bi bi-building" style="font-size: 4rem; opacity: 0.8;"></i>
        </div>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="dashboard-card text-center p-4">
            <i class="bi bi-people-fill card-icon"></i>
            <h3 class="stat-number">3</h3>
            <p>Étudiants inscrits</p>
            <a href="{{ route('etudiantsugb.index') }}" class="btn btn-sm btn-outline-ugb">Voir détails</a>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="dashboard-card text-center p-4">
            <i class="bi bi-book-half card-icon"></i>
            <h3 class="stat-number">7</h3>
            <p>Ouvrages disponibles</p>
            <a href="{{ route('ouvragesugb.index') }}" class="btn btn-sm btn-outline-ugb">Voir détails</a>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="dashboard-card text-center p-4">
            <i class="bi bi-arrow-left-right card-icon"></i>
            <h3 class="stat-number">4</h3>
            <p>Prêts en cours</p>
            <a href="{{ route('pretsugb.index') }}" class="btn btn-sm btn-outline-ugb">Voir détails</a>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="dashboard-card text-center p-4">
            <i class="bi bi-person-badge card-icon"></i>
            <h3 class="stat-number">3</h3>
            <p>Employés</p>
            <a href="{{ route('employesugb.index') }}" class="btn btn-sm btn-outline-ugb">Voir détails</a>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6 mb-4">
        <div class="dashboard-card p-4">
            <h4 class="mb-4">Prêts récents</h4>
            <!-- <div class="list-group">
                <div class="list-group-item d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="mb-0">Introduction à la programmation</h6>
                        <small class="text-muted">Étudiant: Awa Diop</small>
                    </div>
                    <span class="badge bg-warning">En cours</span>
                </div>
                <div class="list-group-item d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="mb-0">Algorithmes avancés</h6>
                        <small class="text-muted">Étudiant: Mamadou Fall</small>
                    </div>
                    <span class="badge bg-warning">En cours</span>
                </div>
                <div class="list-group-item d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="mb-0">Histoire du Sénégal</h6>
                        <small class="text-muted">Étudiant: Fatou Ndiaye</small>
                    </div>
                    <span class="badge bg-success">Retourné</span>
                </div>
            </div> -->
            <div class="text-center mt-3">
                <a href="{{ route('pretsugb.index') }}" class="btn btn-ugb">Voir tous les prêts</a>
            </div>
        </div>
    </div>

    <div class="col-md-6 mb-4">
        <div class="dashboard-card p-4">
            <h4 class="mb-4">Ouvrages populaires</h4>
            <!-- <div class="list-group">
                <div class="list-group-item d-flex justify-content-between">
                    <h6 class="mb-0">Les Fondements de l'Informatique</h6>
                    <span class="text-primary">42 emprunts</span>
                </div>
                <div class="list-group-item d-flex justify-content-between">
                    <h6 class="mb-0">Mathématiques Appliquées</h6>
                    <span class="text-primary">38 emprunts</span>
                </div>
                <div class="list-group-item d-flex justify-content-between">
                    <h6 class="mb-0">Littérature Africaine</h6>
                    <span class="text-primary">35 emprunts</span>
                </div>
                <div class="list-group-item d-flex justify-content-between">
                    <h6 class="mb-0">Gestion de Projet</h6>
                    <span class="text-primary">29 emprunts</span>
                </div>
            </div> -->
            <div class="text-center mt-3">
                <a href="{{ route('ouvragesugb.index') }}" class="btn btn-ugb">Voir tous les ouvrages</a>
            </div>
        </div>
    </div>
</div>
@endsection
