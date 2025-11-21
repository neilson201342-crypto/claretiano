<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema Claretiano</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f4f5f7;
        }

        .navbar {
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .container-main {
            margin-top: 40px;
            background: #fff;
            padding: 35px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        }

        h2, h1 {
            font-weight: 700;
            margin-bottom: 25px;
        }

        .table thead th {
            background-color: #0d6efd;
            color: white;
        }

        footer {
            margin-top: 60px;
            padding: 20px 0;
            background: white;
            text-align: center;
            border-top: 1px solid #e3e3e3;
            color: #666;
        }
    </style>

</head>
<body>

    <!-- NAVBAR -->
   <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
    <div class="container">

        <a class="navbar-brand fw-bold" href="{{ url('/') }}">
            Claretiano
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" 
                data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" 
                aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarSupportedContent">

            <ul class="navbar-nav ms-auto">

                <li class="nav-item">
                    <a class="nav-link {{ request()->is('ufs*') ? 'active' : '' }}" href="{{ route('ufs.index') }}">
                        UFs
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->is('municipios*') ? 'active' : '' }}" href="{{ route('municipios.index') }}">
                        Municípios
                    </a>
                </li>

            </ul>

        </div>

    </div>
</nav>
    <!-- CONTEÚDO DAS PÁGINAS -->
    <div class="container container-main">
        @yield('content')
    </div>

    <!-- Rodapé -->
    <footer>
        Sistema Claretiano • Desenvolvido por Neilson Neves
    </footer>

    <!-- JS Bootstrap -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>