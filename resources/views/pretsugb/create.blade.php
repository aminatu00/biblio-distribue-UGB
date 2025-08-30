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
        
        .form-container {
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            padding: 25px;
            margin-bottom: 30px;
        }
        
        .form-label {
            font-weight: 500;
            color: var(--text-dark);
        }
        
        .form-control:focus {
            border-color: var(--accent-color);
            box-shadow: 0 0 0 0.25rem rgba(139, 69, 19, 0.25);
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
                            <h2><i class="bi bi-plus-circle me-2"></i> Créer un nouveau prêt</h2>
                            <p class="mb-0">Enregistrer un nouvel emprunt d'ouvrage</p>
                        </div>
                        <div class="col-md-4 text-end">
                            <a href="{{ route('pretsugb.index') }}" class="btn btn-light">
                                <i class="bi bi-arrow-left me-1"></i> Retour à la liste
                            </a>
                        </div>
                    </div>
                </div>

                <div class="form-container">
                    <form method="POST" action="{{ route('pretsugb.store') }}">
                        @csrf

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="idEtud" class="form-label">Étudiant <span class="text-danger">*</span></label>
                                    <select class="form-select" id="idEtud" name="idEtud" required>
                                        <option value="">-- Sélectionner un étudiant --</option>
                                        @foreach($etudiants as $etud)
                                            <option value="{{ $etud->idEtud }}">{{ $etud->nom }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="date_emprunt" class="form-label">Date d'emprunt <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control" id="date_emprunt" name="date_emprunt" required value="{{ date('Y-m-d') }}">
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="idOuv" class="form-label">Ouvrage <span class="text-danger">*</span></label>
                                    <select class="form-select" id="idOuv" name="idOuv" required>
                                        <option value="">-- Sélectionner un ouvrage --</option>
                                        @foreach($ouvrages as $ouv)
                                            <option value="{{ $ouv->idOuv }}" data-stock="{{ $ouv->stock }}">
                                                {{ $ouv->titre }} 
                                                @if($ouv->stock == 0)
                                                    <span class="stock-low">(Rupture de stock)</span>
                                                @elseif($ouv->stock < 5)
                                                    <span class="stock-medium">(Stock: {{ $ouv->stock }})</span>
                                                @else
                                                    <span class="stock-high">(Stock: {{ $ouv->stock }})</span>
                                                @endif
                                            </option>
                                        @endforeach
                                    </select>
                                    <div class="form-text" id="stock-info">Sélectionnez un ouvrage pour voir les détails du stock</div>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="site" class="form-label">Site</label>
                                    <input type="text" class="form-control" id="site" name="site" value="UGB" readonly>
                                    <div class="form-text">Le prêt sera enregistré à la bibliothèque UGB</div>
                                </div>
                            </div>
                        </div>

                        <div class="alert alert-info">
                            <i class="bi bi-info-circle me-2"></i> La date de retour sera automatiquement calculée selon les règles de prêt de la bibliothèque.
                        </div>

                        <div class="d-flex justify-content-end">
                            <a href="{{ route('pretsugb.index') }}" class="btn btn-outline-secondary me-2">
                                Annuler
                            </a>
                            <button type="submit" class="btn btn-ugb">
                                <i class="bi bi-check-circle me-1"></i> Enregistrer le prêt
                            </button>
                        </div>
                    </form>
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
            
            // Afficher les informations de stock lorsque l'utilisateur sélectionne un ouvrage
            $('#idOuv').on('change', function() {
                const selectedOption = $(this).find('option:selected');
                const stock = selectedOption.data('stock');
                
                if (stock === 0) {
                    $('#stock-info').html('<span class="stock-low">Attention: Cet ouvrage est en rupture de stock!</span>');
                } else if (stock < 5) {
                    $('#stock-info').html('<span class="stock-medium">Stock faible: ' + stock + ' exemplaire(s) disponible(s)</span>');
                } else {
                    $('#stock-info').html('<span class="stock-high">Stock disponible: ' + stock + ' exemplaire(s)</span>');
                }
            });
        });
    </script>

@endsection
