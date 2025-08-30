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
        
        .book-image-preview {
            width: 120px;
            height: 160px;
            object-fit: cover;
            border-radius: 5px;
            box-shadow: 0 3px 6px rgba(0, 0, 0, 0.1);
            border: 1px solid #ddd;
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
                            <h2><i class="bi bi-pencil-square me-2"></i> Modifier un ouvrage</h2>
                            <p class="mb-0">Mettre à jour les informations de l'ouvrage</p>
                        </div>
                        <div class="col-md-4 text-end">
                            <a href="{{ route('ouvragesugb.index') }}" class="btn btn-light">
                                <i class="bi bi-arrow-left me-1"></i> Retour à la liste
                            </a>
                        </div>
                    </div>
                </div>

                <div class="form-container">
                    <form method="POST" action="{{ route('ouvragesugb.update', $ouvrage->idOuv) }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="titre" class="form-label">Titre <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="titre" name="titre" value="{{ $ouvrage->titre }}" required>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="idAut" class="form-label">Auteur <span class="text-danger">*</span></label>
                                    <select class="form-select" id="idAut" name="idAut" required>
                                        <option value="">-- Sélectionner un auteur --</option>
                                        @foreach($auteurs as $auteur)
                                            <option value="{{ $auteur->idAut }}" {{ $ouvrage->idAut == $auteur->idAut ? 'selected' : '' }}>
                                                {{ $auteur->nom_auteur }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="editeur" class="form-label">Éditeur</label>
                                    <input type="text" class="form-control" id="editeur" name="editeur" value="{{ $ouvrage->editeur }}">
                                </div>
                                
                                <div class="mb-3">
                                    <label for="annee" class="form-label">Année de publication</label>
                                    <input type="number" class="form-control" id="annee" name="annee" value="{{ $ouvrage->annee }}" min="1800" max="{{ date('Y') + 5 }}">
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="domaine" class="form-label">Domaine</label>
                                    <input type="text" class="form-control" id="domaine" name="domaine" value="{{ $ouvrage->domaine }}">
                                </div>
                                
                                <div class="mb-3">
                                    <label for="stock" class="form-label">Stock disponible</label>
                                    <input type="number" class="form-control" id="stock" name="stock" value="{{ $ouvrage->stock }}" min="0">
                                </div>
                                
                                <div class="mb-3">
                                    <label for="site" class="form-label">Site</label>
                                    <input type="text" class="form-control" id="site" name="site" value="{{ $ouvrage->site }}" readonly>
                                    <div class="form-text">Le site ne peut pas être modifié</div>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="image" class="form-label">Image de couverture</label>
                                    <input type="file" class="form-control" id="image" name="image" accept="image/*">
                                    
                                    @if($ouvrage->image)
                                        <div class="mt-3">
                                            <p class="mb-1">Image actuelle :</p>
                                            <img src="{{ asset('storage/' . $ouvrage->image) }}" alt="Couverture de {{ $ouvrage->titre }}" class="book-image-preview">
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end">
                            <a href="{{ route('ouvragesugb.index') }}" class="btn btn-outline-secondary me-2">
                                Annuler
                            </a>
                            <button type="submit" class="btn btn-ugb">
                                <i class="bi bi-check-circle me-1"></i> Enregistrer les modifications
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
            
            // Prévisualisation de l'image
            $('#image').on('change', function() {
                const file = this.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        if ($('#imagePreview').length) {
                            $('#imagePreview').attr('src', e.target.result);
                        } else {
                            $('.book-image-preview').before('<div class="mt-3"><p class="mb-1">Nouvelle image :</p><img id="imagePreview" src="' + e.target.result + '" class="book-image-preview"></div>');
                        }
                    }
                    reader.readAsDataURL(file);
                }
            });
        });
    </script>

@endsection
