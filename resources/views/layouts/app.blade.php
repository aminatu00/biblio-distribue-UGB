<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Panel Admin - Bibliothèque')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    
    <style>
        .swal2-popup.swal2-rounded {
    border-radius: 12px;
    box-shadow: 0 0 15px rgba(0,0,0,0.1);
}

        :root {
            --admin-brown: #8B4513;
            --admin-dark: #5c3317;
            --admin-light: #fdf7f0;
            --white: #ffffff;
            --gray: #f8f9fa;
            --text-color: #333;
            --shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            --transition: all 0.3s ease;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        body {
            background-color: var(--admin-light);
            color: var(--text-color);
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 260px;
            background: linear-gradient(to bottom, var(--admin-brown), var(--admin-dark));
            color: white;
            display: flex;
            flex-direction: column;
            padding: 2rem 1.5rem;
            position: fixed;
            height: 100vh;
            box-shadow: var(--shadow);
            z-index: 100;
        }

        .sidebar h2 {
            font-size: 1.3rem;
            margin-bottom: 2rem;
            text-align: center;
        }

        .nav-link {
            display: flex;
            align-items: center;
            padding: 12px 15px;
            margin: 8px 0;
            border-radius: 8px;
            color: white;
            text-decoration: none;
            transition: var(--transition);
        }

        .nav-link i {
            margin-right: 12px;
            font-size: 1.1rem;
            width: 24px;
            text-align: center;
        }

        .nav-link:hover,
        .nav-link.active {
            background-color: rgba(255, 255, 255, 0.15);
            transform: translateX(5px);
        }

        .logout-link {
            margin-top: auto;
            padding-top: 1rem;
            border-top: 1px solid rgba(255, 255, 255, 0.2);
        }

        .main-content {
            margin-left: 260px;
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .topbar {
            background-color: var(--white);
            padding: 1.2rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: var(--shadow);
            position: sticky;
            top: 0;
            z-index: 90;
        }

        .topbar-title {
            font-weight: bold;
            color: var(--admin-dark);
            font-size: 1.3rem;
        }

        .content {
            padding: 2rem;
            flex: 1;
        }

        .btn {
            display: inline-block;
            padding: 10px 20px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 600;
            border: none;
            transition: var(--transition);
            cursor: pointer;
        }

        .btn-primary {
            background-color: var(--admin-brown);
            color: var(--white);
        }

        .btn-primary:hover {
            background-color: var(--admin-dark);
        }

        .btn-secondary {
            background-color: #6c757d;
            color: white;
        }

        .btn-secondary:hover {
            background-color: #5a6268;
        }
        .logo-container {
    text-align: center;
    margin-bottom: 2rem;
}

/* .ugb-logo {
    width: 60px;
            height: 60px;
            background: var(--white) url('images/logo.jpeg') no-repeat center center;
            background-size: contain;
            border-radius: 50%;
            margin-right: 15px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
} */
 .logo {
            width: 60px;
            height: 60px;
            background: var(--white) url('/images/logo.jpeg') no-repeat center center;
            background-size: contain;
            border-radius: 50%;
            margin-right: 15px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
        }
        

          .sidebar-header {
            display: flex;
            align-items: center;
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
        }




        
    </style>



    <style>
        


           :root {
            --beige-light: #f8f4e9;
            --beige-medium: #e8dcc5;
            --beige-dark: #d2c2a3;
            --marron-light: #a67c52;
            --marron-medium: #8b5a2b;
            --marron-dark: #5d4037;
            --white: #ffffff;
            --text-color: #4a2c2a;
            --success-color: #4caf50;
            --error-color: #f44336;
            --shadow: 0 4px 8px rgba(92, 64, 51, 0.15);
            --transition: all 0.3s ease;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        /* body {
            background: linear-gradient(to bottom, var(--beige-light), var(--beige-medium));
            color: var(--text-color);
            min-height: 100vh;
            padding: 2rem;
        } */

        .library-container {
            max-width: 1400px;
            margin: 0 auto;
        }

        .page-header {
            text-align: center;
            margin-bottom: 2.5rem;
            padding: 2rem;
            background-color: var(--white);
            border-radius: 12px;
            box-shadow: var(--shadow);
            background: linear-gradient(to right, var(--beige-medium), var(--beige-light));
            border: 1px solid var(--beige-dark);
        }

        .page-title {
            color: var(--marron-dark);
            font-size: 2.5rem;
            margin-bottom: 0.5rem;
            font-weight: 700;
            position: relative;
            display: inline-block;
        }

        .page-title::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 100px;
            height: 4px;
            background-color: var(--marron-medium);
            border-radius: 2px;
        }

        .page-subtitle {
            color: var(--marron-light);
            margin-top: 1.5rem;
            font-size: 1.1rem;
        }

        /* Alertes */
        .alert {
            padding: 1rem 1.5rem;
            border-radius: 8px;
            margin-bottom: 2rem;
            display: flex;
            align-items: center;
            box-shadow: var(--shadow);
        }

        .alert-success {
            background-color: rgba(76, 175, 80, 0.15);
            color: #2e7d32;
            border: 1px solid rgba(76, 175, 80, 0.3);
        }

        .alert-danger {
            background-color: rgba(244, 67, 54, 0.15);
            color: #c62828;
            border: 1px solid rgba(244, 67, 54, 0.3);
        }

        .alert i {
            margin-right: 10px;
            font-size: 1.2rem;
        }

        /* Filtres et recherche */
        .library-controls {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            flex-wrap: wrap;
            gap: 1rem;
            background-color: var(--white);
            padding: 1.5rem;
            border-radius: 10px;
            box-shadow: var(--shadow);
            background: linear-gradient(to right, var(--beige-medium), var(--beige-light));
            border: 1px solid var(--beige-dark);
        }

        .search-box {
            position: relative;
            flex: 1;
            min-width: 250px;
        }

        .search-input {
            width: 100%;
            padding: 12px 15px 12px 45px;
            border: 2px solid var(--beige-dark);
            border-radius: 8px;
            font-size: 1rem;
            transition: var(--transition);
            background-color: var(--beige-light);
            color: var(--text-color);
        }

        .search-input:focus {
            border-color: var(--marron-medium);
            box-shadow: 0 0 0 3px rgba(139, 90, 43, 0.2);
            outline: none;
        }

        .search-icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--marron-light);
        }

        .filter-select {
            padding: 12px 15px;
            border: 2px solid var(--beige-dark);
            border-radius: 8px;
            font-size: 1rem;
            background-color: var(--beige-light);
            color: var(--text-color);
            min-width: 180px;
            cursor: pointer;
        }

        .filter-select:focus {
            border-color: var(--marron-medium);
            outline: none;
        }

        /* Grille des livres */
        .books-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 2rem;
        }

        .book-card {
            background-color: var(--white);
            border-radius: 12px;
            overflow: hidden;
            box-shadow: var(--shadow);
            transition: var(--transition);
            height: 100%;
            display: flex;
            flex-direction: column;
            border: 1px solid var(--beige-dark);
        }

        .book-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(92, 64, 51, 0.2);
        }

        .book-image {
            height: 220px;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(to bottom, var(--beige-light), var(--beige-medium));
        }

        .book-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: var(--transition);
        }

        .book-card:hover .book-image img {
            transform: scale(1.05);
        }

        .book-info {
            padding: 1.5rem;
            flex: 1;
            display: flex;
            flex-direction: column;
            background-color: var(--white);
        }

        .book-title {
            font-size: 1.2rem;
            font-weight: 600;
            color: var(--marron-dark);
            margin-bottom: 0.8rem;
            line-height: 1.3;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .book-author {
            color: var(--marron-light);
            margin-bottom: 0.8rem;
            font-size: 0.95rem;
            font-weight: 500;
        }

        .book-details {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 0.8rem;
            margin-bottom: 1.2rem;
        }

        .book-detail {
            display: flex;
            flex-direction: column;
        }

        .detail-label {
            font-size: 0.8rem;
            color: var(--marron-light);
            margin-bottom: 0.2rem;
        }

        .detail-value {
            font-size: 0.9rem;
            font-weight: 500;
            color: var(--text-color);
        }

        .book-stock {
            display: inline-flex;
            align-items: center;
            padding: 5px 10px;
            background-color: var(--beige-light);
            color: var(--marron-medium);
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 500;
            margin-bottom: 1.2rem;
            align-self: flex-start;
            border: 1px solid var(--beige-dark);
        }

        .book-stock i {
            margin-right: 5px;
        }

        .borrow-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            padding: 10px;
            background-color: var(--marron-medium);
            color: var(--white);
            border: none;
            border-radius: 6px;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            margin-top: auto;
        }

        .borrow-btn:hover {
            background-color: var(--marron-dark);
        }

        .borrow-btn:disabled {
            background-color: var(--beige-dark);
            cursor: not-allowed;
        }

        .borrow-btn i {
            margin-right: 8px;
        }

        .library-badge {
            display: inline-flex;
            align-items: center;
            padding: 5px 12px;
            background-color: var(--beige-light);
            color: var(--marron-medium);
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 500;
            margin-top: 0.8rem;
            border: 1px solid var(--beige-dark);
        }

        .library-badge i {
            margin-right: 5px;
        }

        /* Pagination */
        .pagination {
            display: flex;
            justify-content: center;
            margin-top: 3rem;
        }

        .pagination-item {
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 5px;
            border-radius: 8px;
            background-color: var(--beige-light);
            color: var(--text-color);
            text-decoration: none;
            font-weight: 600;
            box-shadow: var(--shadow);
            transition: var(--transition);
            border: 1px solid var(--beige-dark);
        }

        .pagination-item.active, .pagination-item:hover {
            background-color: var(--marron-medium);
            color: var(--white);
        }

        /* Responsive */
        @media (max-width: 768px) {
            body {
                padding: 1rem;
            }
            
            .library-controls {
                flex-direction: column;
                align-items: stretch;
            }
            
            .search-box, .filter-select {
                width: 100%;
            }
            
            .books-grid {
                grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
                gap: 1.5rem;
            }
        }

        @media (max-width: 576px) {
            .books-grid {
                grid-template-columns: 1fr;
            }
            
            .book-details {
                grid-template-columns: 1fr;
            }
            
            .page-title {
                font-size: 2rem;
            }
        }



            :root {
            --beige-light: #f8f4e9;
            --beige-medium: #e8dcc5;
            --beige-dark: #d2c2a3;
            --marron-light: #a67c52;
            --marron-medium: #8b5a2b;
            --marron-dark: #5d4037;
            --white: #ffffff;
            --text-color: #4a2c2a;
            --success-color: #4caf50;
            --warning-color: #ff9800;
            --error-color: #f44336;
            --shadow: 0 4px 8px rgba(92, 64, 51, 0.15);
            --transition: all 0.3s ease;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        /* body {
            background: linear-gradient(to bottom, var(--beige-light), var(--beige-medium));
            color: var(--text-color);
            min-height: 100vh;
            padding: 2rem;
        } */

        .loans-container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .page-header {
            text-align: center;
            margin-bottom: 2.5rem;
            padding: 2rem;
            background-color: var(--white);
            border-radius: 12px;
            box-shadow: var(--shadow);
            background: linear-gradient(to right, var(--beige-medium), var(--beige-light));
            border: 1px solid var(--beige-dark);
        }

        .page-title {
            color: var(--marron-dark);
            font-size: 2.5rem;
            margin-bottom: 0.5rem;
            font-weight: 700;
            position: relative;
            display: inline-block;
        }

        .page-title::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 100px;
            height: 4px;
            background-color: var(--marron-medium);
            border-radius: 2px;
        }

        .page-subtitle {
            color: var(--marron-light);
            margin-top: 1.5rem;
            font-size: 1.1rem;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            padding: 10px 20px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 600;
            transition: var(--transition);
            border: none;
            cursor: pointer;
            margin-top: 1.5rem;
        }

        .btn-secondary {
            background-color: var(--marron-medium);
            color: var(--white);
        }

        .btn-secondary:hover {
            background-color: var(--marron-dark);
            transform: translateY(-2px);
            box-shadow: var(--shadow);
        }

        .btn i {
            margin-right: 8px;
        }

        /* Cartes d'emprunts */
        .loans-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .loan-card {
            background-color: var(--white);
            border-radius: 12px;
            padding: 1.5rem;
            box-shadow: var(--shadow);
            transition: var(--transition);
            border-left: 4px solid var(--marron-medium);
            position: relative;
            overflow: hidden;
            border: 1px solid var(--beige-dark);
        }

        .loan-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 15px rgba(92, 64, 51, 0.2);
        }

        .loan-status {
            position: absolute;
            top: 0;
            right: 0;
            padding: 5px 12px;
            font-size: 0.8rem;
            font-weight: 600;
            border-bottom-left-radius: 8px;
        }

        .status-returned {
            background-color: var(--success-color);
            color: white;
        }

        .status-current {
            background-color: var(--marron-medium);
            color: white;
        }

        .status-late {
            background-color: var(--error-color);
            color: white;
        }

        .loan-title {
            font-size: 1.3rem;
            font-weight: 600;
            color: var(--marron-dark);
            margin-bottom: 1rem;
            padding-right: 80px;
        }

        .loan-details {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1rem;
            margin-bottom: 1.2rem;
        }

        .loan-detail {
            display: flex;
            flex-direction: column;
        }

        .detail-label {
            font-size: 0.85rem;
            color: var(--marron-light);
            margin-bottom: 0.3rem;
        }

        .detail-value {
            font-size: 1rem;
            font-weight: 500;
            color: var(--text-color);
        }

        .library-badge {
            display: inline-flex;
            align-items: center;
            padding: 5px 12px;
            background-color: var(--beige-light);
            color: var(--marron-medium);
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 500;
            border: 1px solid var(--beige-dark);
        }

        .library-badge i {
            margin-right: 5px;
        }

        .empty-state {
            text-align: center;
            padding: 3rem;
            background-color: var(--white);
            border-radius: 12px;
            box-shadow: var(--shadow);
            background: linear-gradient(to right, var(--beige-medium), var(--beige-light));
            border: 1px solid var(--beige-dark);
        }

        .empty-icon {
            font-size: 4rem;
            color: var(--beige-dark);
            margin-bottom: 1.5rem;
        }

        .empty-text {
            font-size: 1.2rem;
            color: var(--marron-light);
            margin-bottom: 1.5rem;
        }

        /* Responsive */
        @media (max-width: 768px) {
            body {
                padding: 1rem;
            }
            
            .loans-grid {
                grid-template-columns: 1fr;
            }
            
            .loan-details {
                grid-template-columns: 1fr;
            }
            
            .page-title {
                font-size: 2rem;
            }
        }
    </style>
    </style>

    
</head>
<body>
    <!-- Sidebar -->
  <!-- Sidebar -->
<div class="sidebar">
    <!-- <div class="logo-container">
        <img src="{{ asset('images/logo.jpeg') }}" alt="Logo UGB" class="ugb-logo">
    </div> -->

     <div class="sidebar-header">
            <div class="logo"></div>
            <div class="sidebar-title">UGB Bibliothèque</div>
        </div>
        

    <a href="{{ route('bibliotheque.ugb') }}" class="nav-link">
        <i class="fas fa-book"></i> Catalogue
    </a>
    <a href="{{ route('mes.emprunts.ugb') }}" class="nav-link">
        <i class="fas fa-clipboard-list"></i> Emprunts
    </a>
    <!-- <a href="#" class="nav-link">
        <i class="fas fa-user-cog"></i> Profil
    </a> -->

    <div class="logout-link">
        <a href="#" class="nav-link"
           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
            <i class="fas fa-sign-out-alt"></i> Déconnexion
        </a>

        <form id="logout-form" action="{{ route('logout.ugb') }}" method="POST" style="display: none;">
            @csrf
        </form>
    </div>
</div>

    <!-- Main content -->
    <div class="main-content">
        <!-- Topbar -->
      <!-- Topbar -->
<div class="topbar">
    <div class="topbar-title">
        Bonjour, {{ session('etudiant_ugb.nom') ?? 'Cher étudiant' }} 👋
    </div>
</div>


        <!-- Page content -->
        <div class="content">
            @yield('content')
        </div>
    </div>
</body>
</html>
