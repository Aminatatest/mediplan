<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <!-- Bootswatch Minty (Bootstrap 5) -->
</style>
    <!-- Scripts -->
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    {{-- Vite CSS/JS généré par laravel/ui --}}

<!-- Thème Bootswatch Minty (après Vite pour prendre l’ascendant) -->
<link href="https://cdn.jsdelivr.net/npm/bootswatch5.3.3/dist/yeti/bootstrap.min.cs" rel="stylesheet">

<style>
  body { background: #f6f9fc; }
  .card { border-radius: 14px; }
  .card .badge { border-radius: 999px; }
  .btn { border-width: 2px; }
  .navbar { box-shadow: 0 4px 18px rgba(0,0,0,.05); }
  .container { max-width: 1100px; }
  h1, h3 { letter-spacing: .2px; }
</style>
</head>
<body>
    <div id="app">
        <nav class="navbar navbar-expand-md navbar-light bg-white shadow-sm">
            <div class="container">
                <a class="navbar-brand" href="{{ route('doctors.index') }}">Mediplan</a>
                    {{ config('app.name', 'Laravel') }}
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="{{ __('Toggle navigation') }}">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <!-- Left Side Of Navbar -->
                    <ul class="navbar-nav me-auto">

                    </ul>

                    <!-- Right Side Of Navbar -->
                    <ul class="navbar-nav ms-auto">
                        <!-- Authentication Links -->
                        @guest
                            @if (Route::has('login'))
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('login') }}">{{ __('Login') }}</a>
                                </li>
                            @endif

                            @if (Route::has('register'))
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('register') }}">{{ __('Register') }}</a>
                                </li>
                            @endif
                        @else
                            <li class="nav-item dropdown">
                                <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                                    {{ Auth::user()->name }}
                                </a>

                                <div class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                    <a class="dropdown-item" href="{{ route('logout') }}"
                                       onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();">
                                        {{ __('Logout') }}
                                    </a>

                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                        @csrf
                                    </form>
                                </div>
                            </li>
                        @endguest
                    </ul>
                </div>
            </div>
        </nav>
@auth
  @if(auth()->user()->role === 'doctor')
    <li class="nav-item">
      <a class="nav-link" href="{{ route('doctor.profile.edit') }}">Mon profil</a>
    </li>
    <li class="nav-item">
      <a class="nav-link" href="{{ route('doctor.availabilities.index') }}">Mes disponibilités</a>
    </li>
    <li class="nav-item">
      <a class="nav-link" href="{{ route('doctor.planning.bulk.create') }}">Générer en lot</a>
    </li>
  @endif
@endauth
@auth
  @if(auth()->user()->role === 'admin')
    <li class="nav-item"><a class="nav-link" href="{{ route('admin.specialties.index') }}">Spécialités</a></li>
    <li class="nav-item"><a class="nav-link" href="{{ route('admin.doctors.index') }}">Médecins</a></li>
  @endif
@endauth
        <main class="py-4">
            @yield('content')
        </main>
    </div>
    @auth
  <span class="text-muted small">[role: {{ auth()->user()->role }}]</span>
@endauth
</body>
</html>
