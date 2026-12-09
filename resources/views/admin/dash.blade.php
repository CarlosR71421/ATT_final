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

html {
    min-width: 320px;
}

body {
    min-height: 100vh;
    margin: 0;
    background-color: var(--crema);
    color: var(--texto);
    font-family: 'Montserrat', sans-serif;
}

img {
    max-width: 100%;
}

.app-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
    padding: 18px clamp(16px, 5vw, 64px);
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
    color: var(--crema);
    font-size: 0.9rem;
}

.header-actions,
.user-actions {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    flex-wrap: wrap;
    gap: 12px;
}

.welcome-message {
    color: var(--crema);
    font-size: 0.95rem;
}

.container {
    width: min(1100px, calc(100% - 32px));
    margin: 32px auto;
}

.card {
    min-width: 0;
    padding: clamp(16px, 3vw, 30px);
    background: var(--blanco);
    border: 1px solid var(--dorado);
    border-radius: 14px;
    box-shadow: 0 8px 24px rgb(66 70 56 / 10%);
}

h2,
h3 {
    color: var(--verde-oscuro);
    font-family: 'Cormorant Garamond', serif;
}

.table-responsive {
    width: 100%;
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
}

table {
    width: 100%;
    margin-top: 20px;
    border-collapse: collapse;
    background: var(--blanco);
}

th,
td {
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
    display: block;
    width: 100%;
    max-width: 100%;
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
    min-height: 42px;
    padding: 10px 15px;
    border: 1px solid var(--verde-oscuro);
    border-radius: 7px;
    background: var(--verde-oscuro);
    color: var(--blanco);
    font: inherit;
    font-weight: 600;
    text-align: center;
    text-decoration: none;
    cursor: pointer;
    transition: background-color 0.2s ease, transform 0.2s ease;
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
    background: var(--verde-oscuro);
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

.dashboard-home {
    display: flex;
    align-items: center;
    justify-content: center;
    text-align: center;
}

.dashboard-home h2 {
    margin: 0;
}

/* Ajustes para teléfonos */
@media (max-width: 640px) {
    .app-header {
        align-items: flex-start;
        flex-direction: column;
        gap: 14px;
        padding: 16px;
    }

    .navbar-brand img {
        width: 52px;
        height: 52px;
    }

    .navbar-brand h1 {
        font-size: 1.55rem;
    }

    .header-actions,
    .user-actions {
        justify-content: flex-start;
        width: 100%;
    }

    .container {
        width: calc(100% - 20px);
        margin: 20px auto;
    }

    .card {
        padding: 16px;
        border-radius: 10px;
    }

    /* La tabla se desplaza dentro del contenedor */
    .table-responsive table {
        min-width: 620px;
    }

    th,
    td {
        padding: 10px;
        font-size: 0.88rem;
    }

    .actions {
        flex-direction: column;
        align-items: stretch;
    }

    .actions .btn,
    .actions button {
        width: 100%;
    }

    button,
    .btn {
        min-height: 44px;
    }

    /* Evita el zoom automático al enfocar campos en iPhone */
    input,
    textarea,
    select {
        font-size: 16px;
    }
}

@media (max-width: 380px) {
    .container {
        width: calc(100% - 16px);
    }

    .card {
        padding: 13px;
    }

    .header-actions,
    .user-actions {
        align-items: stretch;
        flex-direction: column;
    }

    .header-actions .btn,
    .user-actions .btn {
        width: 100%;
    }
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