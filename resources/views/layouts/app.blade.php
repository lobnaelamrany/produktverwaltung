<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Produktverwaltungssystem</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html, body {
            height: 100%;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #f5f0eb 0%, #e8dfd7 100%);
            color: #2c1810;
        }

        /* Anwendungs-Wrapper für Zentrierung */
        .app-wrapper {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* Navigationsleiste */
        .navbar {
            background: #2c1810;
            padding: 1rem 2rem;
            border-bottom: 2px solid #c4a484;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .navbar-container {
            max-width: 1300px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
        }

        .logo {
            color: #f5f0eb;
            font-size: 1.6rem;
            font-weight: 700;
            text-decoration: none;
        }

        .logo span {
            color: #c4a484;
            background: #3d2a1f;
            padding: 0.2rem 0.8rem;
            border-radius: 30px;
        }

        .nav-links {
            display: flex;
            gap: 0.8rem;
            flex-wrap: wrap;
        }

        .nav-links a {
            color: #f5f0eb;
            text-decoration: none;
            padding: 0.5rem 1.2rem;
            border-radius: 40px;
            font-size: 0.95rem;
            transition: all 0.2s;
        }

        .nav-links a:hover {
            background: #c4a484;
            color: #2c1810;
        }

        /* Hauptcontainer - zentriert */
        .main-content {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }

        .container {
            max-width: 1300px;
            margin: 0 auto;
            padding: 0 2rem;
            width: 100%;
        }

        /* Karten-Komponente */
        .card {
            background: #ffffff;
            border-radius: 24px;
            border: 1px solid #d4b896;
            box-shadow: 0 20px 35px -10px rgba(44, 24, 16, 0.2);
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
        }

        .card-header {
            background: linear-gradient(135deg, #f5f0eb 0%, #e8dfd7 100%);
            padding: 1.3rem 1.8rem;
            border-bottom: 2px solid #c4a484;
            text-align: center;
        }

        .card-header h2 {
            font-size: 1.4rem;
            font-weight: 600;
            margin: 0;
            color: #2c1810;
        }

        .card-body {
            padding: 1.8rem;
        }

        /* Formulare */
        form {
            max-width: 600px;
            margin: 0 auto;
        }

        .form-group {
            margin-bottom: 1.3rem;
        }

        label {
            display: block;
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: #3d2a1f;
            font-size: 0.9rem;
        }

        input, select, textarea {
            width: 100%;
            padding: 0.8rem 1rem;
            border: 2px solid #d4b896;
            border-radius: 12px;
            font-size: 0.95rem;
            transition: all 0.2s ease;
            background: #ffffff;
            font-family: 'Inter', sans-serif;
        }

        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: #8b5a2b;
            box-shadow: 0 0 0 3px rgba(139, 90, 43, 0.1);
        }

        textarea {
            resize: vertical;
            min-height: 100px;
        }

        /* Buttons */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            padding: 0.7rem 1.5rem;
            font-size: 0.9rem;
            font-weight: 600;
            text-decoration: none;
            border-radius: 40px;
            transition: all 0.2s ease;
            cursor: pointer;
            border: none;
            font-family: 'Inter', sans-serif;
        }

        .btn-primary {
            background: linear-gradient(135deg, #8b5a2b 0%, #6b3a1f 100%);
            color: #ffffff;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #6b3a1f 0%, #4a2512 100%);
            transform: translateY(-1px);
        }

        .btn-success {
            background: linear-gradient(135deg, #a0714b 0%, #8b5a2b 100%);
            color: #ffffff;
        }

        .btn-success:hover {
            transform: translateY(-1px);
        }

        .btn-warning {
            background: linear-gradient(135deg, #d4a373 0%, #b88352 100%);
            color: #2c1810;
        }

        .btn-warning:hover {
            transform: translateY(-1px);
        }

        .btn-danger {
            background: linear-gradient(135deg, #b5651e 0%, #8b4513 100%);
            color: #ffffff;
        }

        .btn-danger:hover {
            transform: translateY(-1px);
        }

        .btn-info {
            background: linear-gradient(135deg, #6c757d 0%, #495057 100%);
            color: #ffffff;
        }

        .btn-info:hover {
            transform: translateY(-1px);
        }

        .btn-outline {
            background: transparent;
            border: 2px solid #d4b896;
            color: #6b3a1f;
        }

        .btn-outline:hover {
            background: #f5f0eb;
            border-color: #8b5a2b;
        }

        /* Tabellen */
        .table-container {
            overflow-x: auto;
            border-radius: 16px;
            border: 1px solid #d4b896;
            background: #ffffff;
            margin: 1rem 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: linear-gradient(135deg, #f5f0eb 0%, #e8dfd7 100%);
            padding: 1rem;
            text-align: left;
            font-weight: 700;
            color: #2c1810;
            border-bottom: 2px solid #c4a484;
            font-size: 0.9rem;
        }

        td {
            padding: 1rem;
            border-bottom: 1px solid #e8dfd7;
            color: #3d2a1f;
            font-size: 0.85rem;
        }

        tr:hover {
            background: #faf7f2;
        }

        /* Aktionen in der Tabelle */
        .actions {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
        }

        .actions .btn {
            padding: 0.4rem 0.8rem;
            font-size: 0.75rem;
        }

        .actions form {
            display: inline;
            margin: 0;
            padding: 0;
        }

        /* Detailansicht */
        .detail-card {
            background: #faf7f2;
            border-radius: 16px;
            padding: 1.5rem;
            border: 1px solid #d4b896;
            max-width: 600px;
            margin: 0 auto;
        }

        .detail-row {
            display: flex;
            padding: 0.8rem 0;
            border-bottom: 1px solid #e8dfd7;
        }

        .detail-row:last-child {
            border-bottom: none;
        }

        .detail-label {
            font-weight: 700;
            width: 140px;
            color: #2c1810;
            font-size: 0.9rem;
        }

        .detail-value {
            flex: 1;
            color: #3d2a1f;
            font-size: 0.9rem;
        }

        /* Validierungsstile - Fehlermeldungen */
        .error-input {
            border: 2px solid #e53e3e !important;
            background-color: #fff5f5 !important;
        }

        .error-input:focus {
            border-color: #c53030 !important;
            box-shadow: 0 0 0 3px rgba(197, 48, 48, 0.2) !important;
        }

        .error-text {
            color: #e53e3e !important;
            font-size: 0.7rem !important;
            margin-top: 0.3rem !important;
            display: block !important;
            font-weight: 500 !important;
        }

        /* Fehleranimation */
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            20% { transform: translateX(-4px); }
            40% { transform: translateX(4px); }
            60% { transform: translateX(-2px); }
            80% { transform: translateX(2px); }
        }

        .error-input {
            animation: shake 0.25s ease-in-out;
        }

        /* Alert-Nachrichten */
        .alert {
            padding: 0.8rem 1rem;
            border-radius: 12px;
            margin-bottom: 1.2rem;
            font-size: 0.85rem;
            text-align: center;
        }

        .alert-success {
            background: #e8dfd7;
            color: #4a2512;
            border-left: 4px solid #8b5a2b;
        }

        .alert-error {
            background: #f5e6e0;
            color: #8b4513;
            border-left: 4px solid #b5651e;
        }

        .alert-info {
            background: #f0ebe5;
            color: #6b3a1f;
            border-left: 4px solid #c4a484;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .navbar-container {
                flex-direction: column;
                gap: 0.8rem;
                text-align: center;
            }
            
            .main-content {
                padding: 1rem;
            }
            
            .container {
                padding: 0 1rem;
            }
            
            .card-body {
                padding: 1.2rem;
            }
            
            .detail-row {
                flex-direction: column;
            }
            
            .detail-label {
                width: 100%;
                margin-bottom: 0.3rem;
            }
            
            .actions {
                flex-direction: column;
            }
            
            .actions .btn,
            .actions form {
                width: 100%;
                display: block;
            }
            
            .actions .btn {
                text-align: center;
                width: 100%;
            }
            
            .btn {
                justify-content: center;
            }
            
            .card-header h2 {
                font-size: 1.2rem;
            }
            
            th, td {
                padding: 0.6rem 0.4rem;
                font-size: 0.7rem;
            }
            
            form {
                padding: 0;
            }
        }
    </style>
</head>
<body>

<div class="app-wrapper">
    <!-- Navigationsleiste -->
    <nav class="navbar">
        <div class="navbar-container">
            <a href="{{ route('products.index') }}" class="logo">Produkt<span>System</span></a>
            <div class="nav-links">
                <a href="{{ route('products.index') }}">Alle Produkte</a>
                <a href="{{ route('products.create') }}">Neues Produkt</a>
            </div>
        </div>
    </nav>

    <!-- Hauptcontainer -->
    <main class="main-content">
        <div class="container">
            <!-- Nur Erfolgsmeldungen (keine Fehlermeldungen mehr hier) -->
            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Content der Seite -->
            @yield('content')
        </div>
    </main>
</div>

</body>
</html>