@extends('layouts.app')

@section('content')

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($errors->first('message'))
        <div class="alert alert-danger">{{ $errors->first('message') }}</div>
    @endif

     <div class="library-container">
       

        <!-- Messages d'alerte -->
        @if(session('success'))
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> {{ session('success') }}
            </div>
        @endif

        @if($errors->first('message'))
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle"></i> {{ $errors->first('message') }}
            </div>
        @endif

        <!-- Contrôles de recherche et filtrage -->
        <div class="library-controls">
            <div class="search-box">
                <i class="fas fa-search search-icon"></i>
                <input type="text" class="search-input" placeholder="Rechercher un ouvrage...">
            </div>
            
            <select class="filter-select">
                <option value="">Tous les domaines</option>
                <option value="informatique">Informatique</option>
                <option value="maths">Mathématiques</option>
                <option value="physique">Physique</option>
                <option value="medecine">Médecine</option>
            </select>
            
            <select class="filter-select">
                <option value="">Toutes les bibliothèques</option>
                <option value="UAD">UAD</option>
                <option value="UGB">UGB</option>
            </select>
        </div>

        <!-- Grille des livres -->
        <div class="books-grid">
            @foreach($ouvrages as $ouvrage)
                <div class="book-card">
                    <div class="book-image">
                        @if (!empty($ouvrage->image))
                            @if ($ouvrage->site === 'UGB')
                                <img src="{{ asset('storage/' . $ouvrage->image) }}" alt="Image de {{ $ouvrage->titre }}">
                            @else
                                <img src="{{ $ouvrage->image }}" alt="Image de {{ $ouvrage->titre }}">
                            @endif
                        @else
                            <img src="https://via.placeholder.com/200x250?text=Couverture" alt="Aucune image disponible">
                        @endif
                    </div>
                    
                    <div class="book-info">
                        <h3 class="book-title">{{ $ouvrage->titre ?? 'Titre inconnu' }}</h3>
                        <p class="book-author">
                            @if ($ouvrage->site === 'UGB')
                                {{ $ouvrage->auteur->nom_auteur ?? 'Auteur inconnu' }}
                            @else
                                {{ $ouvrage->nom_auteur ?? 'Auteur inconnu' }}
                            @endif
                        </p>
                        
                        <div class="book-details">
                            <div class="book-detail">
                                <span class="detail-label">Éditeur</span>
                                <span class="detail-value">{{ $ouvrage->editeur ?? 'Non spécifié' }}</span>
                            </div>
                            
                            <div class="book-detail">
                                <span class="detail-label">Année</span>
                                <span class="detail-value">{{ $ouvrage->annee ?? 'N/A' }}</span>
                            </div>
                            
                            <div class="book-detail">
                                <span class="detail-label">Domaine</span>
                                <span class="detail-value">{{ $ouvrage->domaine ?? 'Non spécifié' }}</span>
                            </div>
                            
                            <div class="book-detail">
                                <span class="detail-label">Stock</span>
                                <span class="detail-value">{{ $ouvrage->stock ?? 'N/A' }}</span>
                            </div>
                        </div>
                        
                        <div class="book-stock">
                            <i class="fas fa-copy"></i> {{ $ouvrage->stock ?? 'N/A' }} disponible(s)
                        </div>
                        
                        <form class="emprunt-form"
    method="POST"
    action="{{ 
        $ouvrage->site === 'UGB' 
            ? route('emprunter.ugb', $ouvrage->idOuv ?? 0)
            : route('emprunter.uad', $ouvrage->idOuv ?? 0)
    }}"
    data-title="{{ $ouvrage->titre }}"
>
    @csrf
    <button type="submit" class="borrow-btn" {{ ($ouvrage->stock ?? 0) < 1 ? 'disabled' : '' }}>
        <i class="fas fa-book"></i> 
        {{ ($ouvrage->stock ?? 0) > 0 ? 'Emprunter' : 'Indisponible' }}
    </button>
</form>

                        
                        <div class="library-badge">
                            <i class="fas fa-bookmark"></i> {{ $ouvrage->site }}
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="pagination">
            <a href="#" class="pagination-item active">1</a>
            <a href="#" class="pagination-item">2</a>
            <a href="#" class="pagination-item">3</a>
            <a href="#" class="pagination-item">></a>
        </div>
    </div>

    <script>
        // Fonctionnalité de recherche et filtrage
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.querySelector('.search-input');
            const domainFilter = document.querySelectorAll('.filter-select')[0];
            const libraryFilter = document.querySelectorAll('.filter-select')[1];
            const bookCards = document.querySelectorAll('.book-card');
            
            function filterBooks() {
                const searchText = searchInput.value.toLowerCase();
                const domainValue = domainFilter.value;
                const libraryValue = libraryFilter.value;
                
                bookCards.forEach(card => {
                    const title = card.querySelector('.book-title').textContent.toLowerCase();
                    const author = card.querySelector('.book-author').textContent.toLowerCase();
                    const domain = card.querySelector('.book-detail:nth-child(3) .detail-value').textContent.toLowerCase();
                    const library = card.querySelector('.library-badge').textContent.toLowerCase();
                    
                    const matchesSearch = title.includes(searchText) || author.includes(searchText);
                    const matchesDomain = domainValue === '' || domain.includes(domainValue);
                    const matchesLibrary = libraryValue === '' || library.includes(libraryValue.toLowerCase());
                    
                    if (matchesSearch && matchesDomain && matchesLibrary) {
                        card.style.display = 'block';
                    } else {
                        card.style.display = 'none';
                    }
                });
            }
            
            searchInput.addEventListener('input', filterBooks);
            domainFilter.addEventListener('change', filterBooks);
            libraryFilter.addEventListener('change', filterBooks);
        });
    </script>
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const forms = document.querySelectorAll('.emprunt-form');

        forms.forEach(form => {
            form.addEventListener('submit', function (e) {
                e.preventDefault();

                const title = this.dataset.title || 'cet ouvrage';

                Swal.fire({
                    title: 'Confirmation',
                    text: `Voulez-vous vraiment emprunter « ${title} » ?`,
                    icon: 'question',
                    background: '#fdf8f3', // beige clair
                    color: '#4b2e19', // texte marron foncé
                    showCancelButton: true,
                    confirmButtonText: 'Oui, emprunter',
                    cancelButtonText: 'Annuler',
                    confirmButtonColor: '#8B4513', // marron
                    cancelButtonColor: '#cc0000', // rouge
                    reverseButtons: true,
                    customClass: {
                        popup: 'swal2-rounded swal2-shadow'
                    }
                }).then(result => {
                    if (result.isConfirmed) {
                        this.submit();
                    }
                });
            });
        });
    });
</script>

@endsection
