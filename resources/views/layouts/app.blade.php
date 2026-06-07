<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Libros</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root {
            --vino: #6B1C1C;
            --vino-dark: #3d0f0f;
            --vino-light: #8B2525;
            --crema: #f5f0e8;
            --cafe: #2c1810;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { background-color: var(--crema); font-family: 'Segoe UI', sans-serif; }

        /* TOP BAR */
        .top-bar { background-color: var(--crema); border-bottom: 1px solid #ddd; padding: 8px 0; }
        .top-bar a { color: #555; font-size: 0.82rem; text-decoration: none; margin-left: 20px; }
        .top-bar a:hover { color: var(--vino); }

        /* NAVBAR PRINCIPAL */
        .navbar-main { background-color: var(--vino-dark); border-bottom: 3px solid var(--vino); }
        .navbar-main .navbar-brand img { height: 45px; }
        .navbar-main .navbar-brand span { color: #fff; font-size: 1.4rem; font-weight: 800; letter-spacing: 1px; font-family: Georgia, serif; }
        .navbar-main .nav-link { color: #e8d5b0 !important; font-size: 0.9rem; font-weight: 500; padding: 12px 16px !important; transition: background 0.2s; }
        .navbar-main .nav-link:hover, .navbar-main .nav-link.active { background-color: var(--vino) !important; color: #fff !important; }
        .navbar-toggler { border-color: #e8d5b0; }

        /* SEARCH BAR */
        .search-bar { background-color: #f0e8d8; border-top: 1px solid #ddd; border-bottom: 1px solid #ddd; padding: 10px 0; }
        .search-bar input { border: 1px solid #ccc; border-radius: 0; padding: 6px 12px; font-size: 0.9rem; width: 280px; }
        .search-bar .btn-search { background-color: var(--vino); color: #fff; border: none; border-radius: 0; padding: 6px 16px; font-size: 0.9rem; }
        .search-bar .btn-search:hover { background-color: var(--vino-light); }

        /* CONTENIDO */
        .btn-vino { background-color: var(--vino); color: #fff; border: none; border-radius: 4px; }
        .btn-vino:hover { background-color: var(--vino-light); color: #fff; }
        .card-libro { background: #fff; border: none; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); transition: transform 0.2s, box-shadow 0.2s; }
        .card-libro:hover { transform: translateY(-4px); box-shadow: 0 8px 25px rgba(61,15,15,0.2); }
        .portada-img { width: 100%; height: 220px; object-fit: cover; border-radius: 8px 8px 0 0; }
        .portada-placeholder { width: 100%; height: 220px; background: linear-gradient(135deg, var(--vino-dark), var(--vino)); display: flex; align-items: center; justify-content: center; font-size: 3.5rem; border-radius: 8px 8px 0 0; }
        .page-title { color: var(--vino-dark); font-weight: 700; border-left: 4px solid var(--vino); padding-left: 12px; font-family: Georgia, serif; }
        .table thead { background-color: var(--vino-dark); color: #e8d5b0; }
        .table tbody tr:hover { background-color: #fdf5e8; }
        .badge-vino { background-color: var(--vino); color: #fff; }
        .form-control:focus, .form-select:focus { border-color: var(--vino); box-shadow: 0 0 0 0.2rem rgba(107,28,28,0.2); }
        .card-custom { background: #fff; border-radius: 10px; box-shadow: 0 2px 12px rgba(0,0,0,0.08); }
        .alert-success-custom { background-color: #d4edda; border-left: 4px solid #28a745; color: #155724; border-radius: 6px; }

        /* FOOTER */
        footer { background-color: var(--vino-dark); color: #c9a87c; padding: 20px 0; margin-top: 50px; }
        footer a { color: #c9a87c; text-decoration: none; }
        footer a:hover { color: #fff; }
    </style>
</head>
<body>

    <!-- TOP BAR -->
    <div class="top-bar">
        <div class="container d-flex justify-content-end">
            <a href="{{ route('autores.index') }}">✍️ Autores</a>
            <a href="{{ route('libros.index') }}">📖 Catálogo</a>
        </div>
    </div>

    <!-- NAVBAR PRINCIPAL -->
    <nav class="navbar navbar-expand-lg navbar-main py-0">
        <div class="container">
            <a class="navbar-brand py-2 d-flex align-items-center gap-2" href="{{ route('libros.index') }}">
                <span style="font-size:2rem">📚</span>
                <div>
                    <span style="display:block;font-size:1.3rem;font-weight:800;color:#fff;letter-spacing:2px;font-family:Georgia,serif">BIBLIOTECA</span>
                    <span style="display:block;font-size:0.7rem;color:#c9a87c;letter-spacing:3px">GESTIÓN DE LIBROS</span>
                </div>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
                <span style="color:#e8d5b0;font-size:1.3rem">☰</span>
            </button>
            <div class="collapse navbar-collapse" id="navMenu">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('libros.index') ? 'active' : '' }}" href="{{ route('libros.index') }}">Inicio</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle {{ request()->routeIs('libros.*') ? 'active' : '' }}" href="#" data-bs-toggle="dropdown">Libros</a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ route('libros.index') }}">Ver todos</a></li>
                            <li><a class="dropdown-item" href="{{ route('libros.create') }}">+ Agregar libro</a></li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle {{ request()->routeIs('autores.*') ? 'active' : '' }}" href="#" data-bs-toggle="dropdown">Autores</a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ route('autores.index') }}">Ver todos</a></li>
                            <li><a class="dropdown-item" href="{{ route('autores.create') }}">+ Agregar autor</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- SEARCH BAR -->
    <div class="search-bar">
        <div class="container d-flex align-items-center gap-2">
            <input type="text" placeholder="Buscar libros, autores..." id="searchInput" onkeyup="buscar()">
            <button class="btn-search">Buscar</button>
            <span style="font-size:0.82rem;color:#888;margin-left:8px">» Búsqueda en catálogo</span>
        </div>
    </div>

    <!-- CONTENIDO -->
    <main class="container py-4">
        @if(session('success'))
            <div class="alert alert-success-custom px-4 py-3 mb-4">
                ✅ {{ session('success') }}
            </div>
        @endif
        @yield('content')
    </main>

    <!-- FOOTER -->
    <footer>
        <div class="container text-center">
            <p class="mb-1" style="font-family:Georgia,serif;font-size:1.1rem">📚 Gestión de Libros</p>
            <small>© {{ date('Y') }} — Todos los derechos reservados</small>
        </div>
    </footer>

    <script>
        function buscar() {
            const input = document.getElementById('searchInput').value.toLowerCase();
            const cards = document.querySelectorAll('.card-libro, tr[data-search]');
            cards.forEach(card => {
                const text = card.textContent.toLowerCase();
                card.style.display = text.includes(input) ? '' : 'none';
            });
        }
    </script>

</body>
</html>