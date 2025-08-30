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
            width: calc(100% - 250px);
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
        
        .stock-low {
            color: #dc3545;
            font-weight: bold;
        }
        
        .stock-medium {
            color: #fd7e14;
            font-weight: bold;
        }
        
        .stock-high {
            color: #198754;
            font-weight: bold;
        }
        
        .book-image {
            width: 60px;
            height: 80px;
            object-fit: cover;
            border-radius: 4px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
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
                            <h2><i class="bi bi-book-half me-2"></i> Ouvrages de la Bibliothèque UGB</h2>
                            <p class="mb-0">Gestion du catalogue des ouvrages disponibles</p>
                        </div>
                        <div class="col-md-4 text-end">
                            <a href="{{ route('ouvragesugb.create') }}" class="btn btn-light">
                                <i class="bi bi-plus-circle me-1"></i> Ajouter un ouvrage
                            </a>
                        </div>
                    </div>
                </div>

                <div class="table-container">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div class="d-flex">
                            <input type="text" class="form-control me-2" placeholder="Rechercher un ouvrage..." style="width: 250px;">
                            <button class="btn btn-ugb">Rechercher</button>
                        </div>
                        <div>
                            <span class="me-2">Filtrer par :</span>
                            <select class="form-select d-inline-block" style="width: auto;">
                                <option selected>Tous</option>
                                <option>Disponibles</option>
                                <option>Faible stock</option>
                                <option>Par site</option>
                            </select>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Image</th>
                                    <th>Titre</th>
                                    <th>Auteur</th>
                                    <th>Stock</th>
                                    <th>Site</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($ouvrages as $ouvrage)
                                <tr>
                                    <td>{{ $ouvrage->idOuv }}</td>
                                    <td>
                                        @if($ouvrage->image)
                                            <img src="{{ asset('storage/' . $ouvrage->image) }}" alt="Couverture de {{ $ouvrage->titre }}" class="book-image">
                                        @else
                                            <img src="https://via.placeholder.com/60x80/DDD/999?text=📚" alt="Aucune image" class="book-image">
                                        @endif
                                    </td>
                                    <td>{{ $ouvrage->titre }}</td>
                                    <td>{{ $ouvrage->auteur->nom_auteur ?? 'Inconnu' }}</td>
                                    <td>
                                        @if($ouvrage->stock == 0)
                                            <span class="stock-low">Rupture</span>
                                        @elseif($ouvrage->stock < 5)
                                            <span class="stock-medium">{{ $ouvrage->stock }}</span>
                                        @else
                                            <span class="stock-high">{{ $ouvrage->stock }}</span>
                                        @endif
                                    </td>
                                    <td>{{ $ouvrage->site }}</td>
                                    <td class="text-center action-buttons">
                                        <a href="{{ route('ouvragesugb.edit', $ouvrage->idOuv) }}" class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-pencil"></i> Modifier
                                        </a>
                                        <form action="{{ route('ouvragesugb.destroy', $ouvrage->idOuv) }}" method="POST" style="display:inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet ouvrage ?')">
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
                        <div>Affichage de {{ count($ouvrages) }} ouvrages</div>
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

@endsection
