<!DOCTYPE html>
<html lang="es">
<head>
    
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Administración | ÉLYSÉA')</title>
    <link rel="icon" href="{{ asset('icons/admin.svg') }}" type="image/svg+xml">
    <style>
@import url('https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600&family=Montserrat:wght@400;500;600&display=swap');

:root {
    --crema: #F8F5EF;
    --dorado: #B49A65;
    --verde: #777D58;
    --verde-oscuro: #424638;
    --texto: #55594B;
    --blanco: #FFFFFF;
}

* {
    box-sizing: border-box;
    }

body {
    background-color: var(--crema);
    color: var(--texto);
    font-family: 'Montserrat', sans-serif;
}

.app-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
    padding: 18px clamp(20px, 5vw, 64px);
    background: var(--verde);
    color: var(--blanco);
    border-bottom: 3px solid var(--dorado);
}

.navbar-brand img {
    width: 65px;
    height: 65px;
    object-fit: contain;
}

.navbar-brand h1 {
    margin: 0;
    font-family: 'Cormorant Garamond', serif;
    font-size: 1.8rem;
    font-weight: 500;
    letter-spacing: 0.08em;
}

.navbar-brand p {
    margin: 5px 0 0;
    color: #eadfe1;
    font-size: 0.9rem;
}

.header-actions, .user-actions {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    flex-wrap: wrap;
    gap: 12px;
}

.welcome-message {
    color: #f3e9e7;
    font-size: 0.95rem;
        }

.container {
    width: min(1100px, calc(100% - 32px));
    margin: 32px auto;
}

.card {
    padding: clamp(18px, 3vw, 30px);
    background: var(--color-white);
    border: 1px solid var(--color-border);
    border-radius: 14px;
    box-shadow: 0 8px 24px rgb(63 23 38 / 7%);
}

h2, h3 {
    color: var(--color-wine);
    font-family: 'Cormorant Garamond', serif;
}

table {
    width: 100%;
    margin-top: 20px;
    border-collapse: collapse;
    background: var(--blanco);
}

th, td {
    padding: 13px 14px;
    border-bottom: 1px solid var(--crema);
    text-align: left;
    vertical-align: middle;
}

th {
    background: var(--crema);
    color: var(--verde-oscuro);
    font-size: 0.9rem;
}

input,
textarea,
select {
    width: 100%;
    margin: 6px 0 16px;
    padding: 11px 12px;
    border: 1px solid var(--dorado);
    border-radius: 7px;
    background: var(--blanco);
    color: var(--texto);
    font: inherit;
}

input:focus,
textarea:focus,
select:focus {
    outline: 2px solid var(--verde);
    border-color: var(--verde);
}

button,
.btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    min-height: 40px;
    padding: 10px 15px;
    border: 1px solid var(--verde-oscuro);
    border-radius: 7px;
    background: var(--verde-oscuro);
    color: var(--blanco);
    font: inherit;
    font-weight: 600;
    text-decoration: none;
    cursor: pointer;
}

button:hover,
.btn:hover {
    background: var(--verde);
    transform: translateY(-1px);
}

.btn-store {
    border-color: var(--dorado);
    background: transparent;
    color: var(--blanco);
}

.btn-store:hover {
    background: var(--verde);
}

.btn-danger {
    border-color: var(--verde-oscuro);
    background: var(--verde-oscuro);
}

.btn-secondary {
    border-color: var(--verde);
    background: var(--verde);
}

.success {
    margin-bottom: 16px;
    padding: 13px 15px;
    border: 1px solid var(--verde);
    border-radius: 8px;
    background: var(--crema);
    color: var(--verde-oscuro);
}

.error {
    margin: 0 0 12px;
    color: var(--verde-oscuro);
    font-size: 0.9rem;
}

.actions {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
}

.pagination {
    margin-top: 22px;
}

@media (max-width: 640px) {
    .app-header {
        align-items: flex-start;
        flex-direction: column;
    }

    .header-actions,
    .user-actions {
        justify-content: flex-start;
        width: 100%;
    }

    .container {
        width: min(100% - 20px, 1100px);
        margin: 20px auto;
    }

    .table-responsive {
        overflow-x: auto;
    }

    table {
        min-width: 620px;
    }
}

.dashboard-home {
    align-items: center;
    justify-content: center;
    text-align: center;
}

.dashboard-home h2 {
    margin: 0;
}
    </style>
</head>

<body>
    
    <header class="app-header">
        <div class="navbar-brand">
            <img src="{{ asset('icons/logo_vectorizado.svg') }}">
            <h1>ÉLYSÉA</h1>
            <p>Estas logueado como administrador</p>
        </div>

        <div class="header-actions">
            @auth
                <div class="user-actions">
                    <span class="welcome-message">
                        Hola, {{ auth()->user()->name }}
                    </span>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button class="btn-danger" type="submit">Cerrar sesión</button>
                    </form>
                </div>
            @endauth

            <a href="{{ route('welcome') }}" class="btn btn-store">Ver tienda</a>
        </div>
    </header>

    <main class="container">
        @if (request()->routeIs('admin.dash'))
        <section class="dashboard-home">
            <a href="{{ route('inventarios.index') }}" class="btn">Mostrar</a>
        </section>
        @endif
    @yield('content')
</main>
</body>
</html>