<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sistema File Personal TAMep</title>
    <link rel="icon" href="/Logo_TAMep.ico" sizes="any">
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    <link rel="apple-touch-icon" href="/apple-touch-icon.png">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
    <style>
        body {
            min-height: 100vh;
            margin: 0;
            font-family: 'Instrument Sans', ui-sans-serif, system-ui, sans-serif;
            background:
                linear-gradient(135deg, rgb(33, 11, 153) 0%, rgb(154, 149, 173) 100%),
                url('/public/profesiones/fondo.jpg') center center no-repeat;
            background-size: cover, 260px 260px;
            background-blend-mode: lighten, normal;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .card {
            background: #fff;
            border-radius: 2rem;
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.18);
            padding: 2.5rem 2rem 2rem 2rem;
            max-width: 370px;
            width: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            position: relative;
        }

        .logo-tam {
            width: 80px;
            margin-bottom: 1.2rem;
        }

        .title-main {
            color:rgb(44, 22, 143);
            font-size: 2rem;
            font-weight: 800;
            margin-bottom: 0.5rem;
            text-align: center;
        }

        .subtitle-main {
            color: #444;
            font-size: 1.08rem;
            font-weight: 500;
            margin-bottom: 2rem;
            text-align: center;
        }

        .btn-main {
            background: #f8b803;
            color: #fff;
            font-weight: bold;
            border-radius: 0.7rem;
            padding: 0.7rem 2rem;
            border: none;
            margin-bottom: 0.7rem;
            font-size: 1rem;
            box-shadow: 0 2px 8px 0 #ffe06644;
            cursor: pointer;
            transition: background 0.2s, color 0.2s, transform 0.15s;
        }

        .btn-main:hover {
            background: #ffd600;
            color: #1b1b18;
            transform: scale(1.04);
        }

        .btn-sec {
            background: #fff;
            color: #f8b803;
            border: 2px solid #f8b803;
            border-radius: 0.7rem;
            padding: 0.7rem 2rem;
            font-weight: 500;
            font-size: 1rem;
            cursor: pointer;
            transition: background 0.2s, color 0.2s, border 0.2s;
        }

        .btn-sec:hover {
            background: #f8b803;
            color: #fff;
        }

        .footer {
            margin-top: 2.5rem;
            font-size: 0.85rem;
            color: #888;
            text-align: center;
        }

        @media (max-width: 480px) {
            .card {
                padding: 1.5rem 0.7rem 1.2rem 0.7rem;
            }

            .title-main {
                font-size: 1.3rem;
            }
        }
    </style>
</head>

<body>
    @php
    use Illuminate\Support\Facades\Route;
@endphp
    <div class="card">
        <img src="/Logo_TAMep.ico" alt="Logo TAMep" class="logo-tam">
        <div class="title-main">Sistema File Personal TAMep</div>
        <div class="subtitle-main">
            Bienvenido al sistema institucional de gestión de archivos del personal.<br>
            Por favor, inicia sesión para continuar.
        </div>
        @auth
        <a href="{{ url('/dashboard') }}" class="btn-main" style="display:block;text-align:center;">Ir al Panel Principal</a>
        @else
        <a href="{{ route('login') }}" class="btn-main" style="display:block;text-align:center;">Ingresar</a>
        @if (Route::has('register'))
        <a href="{{ route('register') }}" class="btn-sec" style="display:block;text-align:center;">Registrarse</a>
        @endif
        @endauth
        <div class="footer">
            &copy; {{ date('Y') }} TAMep. Todos los derechos reservados.
        </div>
    </div>
</body>

</html>
