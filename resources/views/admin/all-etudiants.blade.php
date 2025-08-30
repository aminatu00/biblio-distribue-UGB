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
            margin-left: 250px;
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
        
        .badge-ugb {
            background-color: var(--primary-color);
            color: white;
        }
        
        .badge-uad {
            background-color: #2E5894;
            color: white;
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
    </style>

    <div class="wrapper d-flex align-items-stretch">
   
        <!-- Page Content -->
       

            <div class="container-fluide p-4">
                <div class="page-header">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h2><i class="bi bi-people-fill me-2"></i> Tous les étudiants (UGB + UAD)</h2>
                            <p class="mb-0">Liste complète de tous les étudiants des deux universités</p>
                        </div>
                        <div class="col-md-4 text-end">
                            <button class="btn btn-light"><i class="bi bi-download me-1"></i> Exporter</button>
                        </div>
                    </div>
                </div>

                <div class="table-container">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div class="d-flex">
<input type="text" id="search-id" class="form-control me-2" placeholder="Rechercher un étudiant..." style="width: 250px;">
                            <button class="btn btn-ugb">Rechercher</button>
                        </div>
                        <div>
                            <select class="form-select">
                                <option selected>Trier par</option>
                                <option>Nom (A-Z)</option>
                                <option>Nom (Z-A)</option>
                                <option>Université</option>
                                <option>Nombre d'emprunts</option>
                            </select>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Nom</th>
                                    <th>Adresse</th>
                                    <th>Université</th>
                                    <th>Spécialité</th>
                                    <th class="text-center">Nombre d'emprunts</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($etudiants as $etudiant)
                                    <tr>
                                     <td>{{ $etudiant['identifiant'] }}</td>
                                        <td>{{ $etudiant['nom'] }}</td>
                                        <td>{{ $etudiant['adresse'] }}</td>
                                        <td>
                                            @if($etudiant['universite'] == 'UGB')
                                                <span class="badge badge-ugb">{{ $etudiant['universite'] }}</span>
                                            @else
                                                <span class="badge badge-uad">{{ $etudiant['universite'] }}</span>
                                            @endif
                                        </td>
                                        <td>{{ $etudiant['specialite'] }}</td>
                                        <td class="text-center">
                                            <span class="badge rounded-pill 
                                                {{ $etudiant['nbreEmprunts'] > 5 ? 'bg-danger' : 
                                                   ($etudiant['nbreEmprunts'] > 2 ? 'bg-warning' : 'bg-success') }}">
                                                {{ $etudiant['nbreEmprunts'] }}
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            <button class="btn btn-sm btn-outline-secondary">
                                                <i class="bi bi-eye"></i>
                                            </button>
                                            <button class="btn btn-sm btn-outline-primary">
                                                <i class="bi bi-pencil"></i>
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mt-4">
                        <div>Affichage de {{ count($etudiants) }} étudiants</div>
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
      $('#search-id').on('keyup', function () {
    let value = $(this).val().toLowerCase();
    $('table tbody tr').filter(function () {
        let idText = $(this).find('td:first').text().toLowerCase();
        $(this).toggle(idText.includes(value));
    });
});

    });
</script>


@endsection
