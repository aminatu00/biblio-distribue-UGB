@extends('layouts.admin')

@section('title', 'Tableau de Bord')

@section('content')

    <style>
        :root {
            --primary-color: #8B4513; /* Marron */
            --secondary-color: #F5F5DC; /* Beige */
            --accent-color: #D2B48C; /* Tan */
            --text-dark: #4A3C2C; /* Marron foncé */
            --text-light: #8B7D6B; /* Marron clair */
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
            color: var(--text-dark);
        }
        
        /* Sidebar styling */
        #sidebar {
            background: linear-gradient(to bottom, var(--primary-color), #6B3100);
            color: white;
            height: 100vh;
            position: fixed;
            width: 250px;
            transition: all 0.3s;
            box-shadow: 3px 0 10px rgba(0, 0, 0, 0.1);
            z-index: 1000;
        }
        
        #sidebar .sidebar-header {
            padding: 20px;
            background-color: rgba(0, 0, 0, 0.2);
            text-align: center;
        }
        
        #sidebar ul li a {
            padding: 15px 25px;
            display: block;
            color: rgba(255, 255, 255, 0.9);
            text-decoration: none;
            transition: all 0.3s;
            border-left: 4px solid transparent;
        }
        
        #sidebar ul li a:hover {
            background-color: rgba(255, 255, 255, 0.1);
            color: white;
            border-left: 4px solid var(--secondary-color);
        }
        
        #sidebar ul li a.active {
            background-color: rgba(255, 255, 255, 0.15);
            color: white;
            border-left: 4px solid var(--secondary-color);
        }
        
        #sidebar ul li a i {
            margin-right: 10px;
            width: 20px;
            text-align: center;
        }
        
        /* Content styling */
        #content {
            margin-left: 150px;
            width: calc(100% - 150px);
            min-height: 100vh;
            transition: all 0.3s;
            background-color: #f8f9fa;
        }
        
        .navbar {
            background-color: white;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        
        .page-header {
            background: linear-gradient(to right, var(--primary-color), var(--accent-color));
            color: white;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 25px;
        }
        
        .table-container {
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            padding: 25px;
            margin-bottom: 30px;
        }
        
        .table th {
            background-color: var(--primary-color);
            color: white;
            border: none;
        }
        
        .table-hover tbody tr:hover {
            background-color: rgba(210, 180, 140, 0.2);
        }
        
        .btn-ugb {
            background-color: var(--primary-color);
            color: white;
            border: none;
        }
        
        .btn-ugb:hover {
            background-color: #6B3100;
            color: white;
        }
        
        .btn-outline-ugb {
            border: 1px solid var(--primary-color);
            color: var(--primary-color);
        }
        
        .btn-outline-ugb:hover {
            background-color: var(--primary-color);
            color: white;
        }
        
        .badge-ugb {
            background-color: var(--primary-color);
        }
        
        .badge-uad {
            background-color: #2E5894;
        }
        
        .status-badge {
            padding: 0.35em 0.65em;
            font-size: 0.75em;
            font-weight: 700;
            border-radius: 0.25rem;
        }
        
        .status-returned {
            background-color: #198754;
            color: white;
        }
        
        .status-pending {
            background-color: #fd7e14;
            color: white;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            #sidebar {
                margin-left: -250px;
                width: 250px;
            }
            
            #sidebar.active {
                margin-left: 0;
            }
            
            #content {
                width: 100%;
                margin-left: 0;
            }
            
            #content.active {
                margin-left: 250px;
                width: calc(100% - 250px);
            }
            
            #sidebarCollapse span {
                display: none;
            }
            
            .table-container {
                overflow-x: auto;
            }
        }
        
        .action-buttons .btn {
            margin-right: 5px;
        }
    </style>
</head>
<body>
    <div class="wrapper d-flex align-items-stretch">
        <!-- Sidebar -->
     

        <!-- Page Content -->
        <div id="content">
           

            <div class="container-fluid p-4">
                <div class="page-header">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h2><i class="bi bi-arrow-left-right me-2"></i> Gestion des Prêts UGB</h2>
                            <p class="mb-0">Suivi des emprunts et retours des ouvrages</p>
                        </div>
                        <div class="col-md-4 text-end">
                            <a href="{{ route('pretsugb.create') }}" class="btn btn-light">
                                <i class="bi bi-plus-circle me-1"></i> Nouveau prêt
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Messages de statut -->
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="bi bi-check-circle me-2"></i> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <div class="table-container">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div class="d-flex">
                            <input type="text" class="form-control me-2" placeholder="Rechercher un prêt..." style="width: 250px;">
                            <button class="btn btn-ugb">Rechercher</button>
                        </div>
                        <div>
                            <span class="me-2">Filtrer par :</span>
                            <select class="form-select d-inline-block" style="width: auto;">
                                <option selected>Tous les prêts</option>
                                <option>En cours</option>
                                <option>Retournés</option>
                                <option>En retard</option>
                            </select>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Étudiant</th>
                                    <th>Ouvrage</th>
                                    <th>Date d'emprunt</th>
                                    <th>Date de retour</th>
                                    <th>Bibliothèque</th>
                                    <th class="text-center">Statut</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($prets as $pret)
                                <tr>
<td>{{ $pret->etudiant->identifiant }}</td>
                                    <td>{{ $pret->etudiant->nom }}</td>
                                    <td>{{ $pret->titre }}</td>
                                    <td>{{ \Carbon\Carbon::parse($pret->date_emprunt)->format('d/m/Y') }}</td>
                                    <td>
                                        @if ($pret->date_retour)
                                            {{ \Carbon\Carbon::parse($pret->date_retour)->format('d/m/Y') }}
                                        @else
                                            <span class="text-danger">Non retourné</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($pret->site === 'UGB')
                                            <span class="badge badge-ugb status-badge">{{ $pret->site }}</span>
                                        @else
                                            <span class="badge badge-uad status-badge">{{ $pret->site }}</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        @if ($pret->date_retour)
                                            <span class="status-badge status-returned">Retourné</span>
                                        @else
                                            <span class="status-badge status-pending">En cours</span>
                                        @endif
                                    </td>
                                    <td class="text-center action-buttons">
                                        @if (!$pret->date_retour)
                                            <form action="{{ route('pretsugb.update', $pret->idPret) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('PUT')
                                                <button type="submit" class="btn btn-sm btn-success" onclick="return confirm('Êtes-vous sûr que l’étudiant a retourné le livre ?')">
                                                    <i class="bi bi-check-lg"></i> Retourner
                                                </button>
                                            </form>
                                        @else
                                            <span class="text-muted">Aucune action</span>
                                        @endif
                                        
                                        <form action="{{ route('pretsugb.destroy', $pret->idPret) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce prêt ?')">
                                                <i class="bi bi-trash"></i> Supprimer
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mt-4">
                        <div>Affichage de {{ count($prets) }} prêts</div>
                        <nav>
                            <ul class="pagination mb-0">
                                <li class="page-item disabled"><a class="page-link" href="#">Précédent</a></li>
                                <li class="page-item active"><a class="page-link" href="#">1</a></li>
                                <li class="page-item"><a class="page-link" href="#">2</a></li>
                                <li class="page-item"><a class="page-link" href="#">3</a></li>
                                <li class="page-item"><a class="page-link" href="#">Suivant</a></li>
                            </ul>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        $(document).ready(function () {
            $('#sidebarCollapse').on('click', function () {
                $('#sidebar').toggleClass('active');
                $('#content').toggleClass('active');
            });
        });
    </script>
   <script>
$(document).ready(function () {
    function filterTable() {
        const searchText = $('input[placeholder="Rechercher un prêt..."]').val().toLowerCase();
        const filterStatus = $('select.form-select').val();

        $('table tbody tr').each(function() {
            const row = $(this);
            const identifiant = row.find('td:eq(0)').text().toLowerCase();
            const statut = row.find('td:eq(6)').text().toLowerCase();

            const matchesSearch = identifiant.includes(searchText);

            let matchesStatus = true;
            if (filterStatus === 'En cours') {
                matchesStatus = statut.includes('en cours');
            } else if (filterStatus === 'Retournés') {
                matchesStatus = statut.includes('retourné');
            } else if (filterStatus === 'En retard') {
                matchesStatus = false; // À adapter si tu ajoutes une colonne ou classe "en retard"
            }

            if (matchesSearch && matchesStatus) {
                row.show();
            } else {
                row.hide();
            }
        });
    }

    // Recherche en temps réel
    $('input[placeholder="Rechercher un prêt..."]').on('input', filterTable);

    // Changement de filtre
    $('select.form-select').on('change', filterTable);

    // Lancer au chargement
    filterTable();
});
</script>


@endsection
