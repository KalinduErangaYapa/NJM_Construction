<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Construction Application</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { display: flex; flex-direction: column; min-height: 100vh; }
        main { flex: 1; }
        .hero-section { 
            background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('/assets/hero.jpg') no-repeat center center/cover; 
            color: white; 
            padding: 100px 0; 
            text-shadow: 0 2px 4px rgba(0,0,0,0.7); 
        }
        .feature-icon { font-size: 2rem; color: #ffc107; }
        /* Dashboard button should always be visible when logged in */
        .dashboard-btn {
            opacity: 1 !important;
            pointer-events: auto !important;
            background-color: #ffc107 !important;
            border-color: #ffc107 !important;
            color: #000 !important;
        }
        .dashboard-btn:hover,
        .dashboard-btn:focus {
            background-color: #ffca2c !important;
            border-color: #ffca2c !important;
            color: #000 !important;
        }

        /* Shared admin sidebar styling (consistent on all admin pages) */
        .sidebar {
            min-height: calc(100vh - 56px); /* navbar height */
            border-right: 1px solid rgba(0,0,0,.075);
        }
        .sidebar .nav-link {
            display: flex;
            align-items: center;
            gap: .5rem;
            padding: .55rem 1rem;
            color: #0d6efd;
        }
        .sidebar .nav-link i { width: 1.25rem; text-align: center; }
        .sidebar .nav-link:hover { background: rgba(13,110,253,.08); }
        .sidebar .nav-link.active {
            font-weight: 600;
            background: rgba(13,110,253,.12);
            border-radius: .375rem;
            margin: 0 .5rem;
            color: #0b5ed7;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="/">
            <img src="/assets/logo.png" alt="NJM Constructions" height="40" class="me-2">
            NJM Constructions
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="/">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="/services">Services</a></li>
                <li class="nav-item"><a class="nav-link" href="/portfolio">Projects</a></li>
                <li class="nav-item"><a class="nav-link" href="/contact">Contact</a></li>
                <?php if(isset($_SESSION['user_id'])): ?>
                    <li class="nav-item"><a class="btn btn-warning text-dark ms-2 px-3 dashboard-btn" href="/admin">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link text-danger" href="/logout">Logout</a></li>
                <?php else: ?>
                    <li class="nav-item"><a class="nav-link" href="/login"><i class="fas fa-lock"></i> Login</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<main>
