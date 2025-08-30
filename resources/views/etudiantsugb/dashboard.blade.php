@extends('layouts.app')

@section('content')
<!-- <h1>Bienvenue {{ $etudiant->nom }} (UGB)</h1>
<a href="{{ route('bibliotheque.ugb') }}" class="btn btn-primary">Voir les ouvrages</a>
<a href="{{ route('mes.emprunts.ugb') }}" class="btn btn-info">Mes emprunts</a>

<form id="logout-form" action="{{ route('logout.ugb') }}" method="POST" style="display: none;">
    @csrf
</form>

<a href="#" class="btn btn-secondary"
   onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
   Déconnexion
</a> -->

@endsection
