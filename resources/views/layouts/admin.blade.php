<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard Admin UGB')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
    <style>
        :root {
            --primary-color: #8B4513;
            --secondary-color: #F5F5DC;
            --accent-color: #D2B48C;
            --text-dark: #4A3C2C;
            --text-light: #8B7D6B;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
            color: var(--text-dark);
        }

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

        #content {
            margin-left: 250px;
            width: calc(100% - 250px);
            min-height: 100vh;
            transition: all 0.3s;
            background-color: #f8f9fa;
        }

        .navbar {
            background-color: white;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .dashboard-card {
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            transition: transform 0.3s;
            border: none;
            overflow: hidden;
        }

        .dashboard-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.1);
        }

        .card-icon {
            font-size: 2.5rem;
            color: var(--primary-color);
            margin-bottom: 15px;
        }

        .stat-number {
            font-size: 2rem;
            font-weight: bold;
            color: var(--primary-color);
        }

        .welcome-section {
            background: linear-gradient(to right, var(--primary-color), var(--accent-color));
            color: white;
            border-radius: 10px;
            padding: 25px;
            margin-bottom: 30px;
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
        <nav id="sidebar">
           <div class="sidebar-header text-center">
<img src="{{ asset('images/logo.jpeg') }}" class="img-fluid rounded-circle shadow mb-2" style="max-height: 60px;">
    <h3>Bibliothèque UGB</h3>
    <p>Administration</p>
</div>


           <ul class="list-unstyled components">
    <li><a href="#" class="active"><i class="bi bi-speedometer2"></i> Tableau de bord</a></li>
    <li><a href="{{ route('etudiantsugb.index') }}"><i class="bi bi-people-fill"></i> Étudiants</a></li>
    <li><a href="{{ route('ouvragesugb.index') }}"><i class="bi bi-book-half"></i> Ouvrages</a></li>
    <li><a href="{{ route('pretsugb.index') }}"><i class="bi bi-arrow-left-right"></i> Prêts</a></li>
    <li><a href="{{ route('employesugb.index') }}"><i class="bi bi-person-badge"></i> Employés</a></li>
    <li><a href="{{ route('auteursugb.index') }}"><i class="bi bi-pencil-square"></i> Auteurs</a></li>

    <!-- ✅ Ajout stylé du bouton Tous les Étudiants -->
    <li class="mt-3 text-center">
        <a href="{{ route('admin.all-etudiants') }}" class="btn btn-sm btn-outline-light w-100">
            <i class="bi bi-collection"></i> Tous les Étudiants (UGB + UAD)
        </a>
    </li>

<li class="mt-4">
   <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
    Se déconnecter
</a>

<form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
    @csrf
</form>

</li>
</ul>

        </nav>

        <!-- Page Content -->
        <div id="content">
            <nav class="navbar navbar-expand-lg navbar-light bg-light">
                <div class="container-fluid">
                    <button type="button" id="sidebarCollapse" class="btn btn-ugb">
                        <i class="bi bi-list"></i>
                        <span>Menu</span>
                    </button>
                    <div class="ms-auto">
                        <span class="navbar-text">Connecté en tant qu'Administrateur</span>
                    </div>
                </div>
            </nav>

            <div class="container-fluid p-4">
                @yield('content')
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
</body>
</html>
