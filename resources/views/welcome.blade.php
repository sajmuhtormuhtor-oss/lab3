<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Проверка Laravel Mix</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <nav class="navbar app-navbar" data-bs-theme="dark">
        <div class="container">
            <span class="navbar-brand d-flex align-items-center">
                <span class="app-logo">K</span>
                <span class="ms-3">Континентальный кубок</span>
            </span>
            <button type="button" class="btn btn-accent">Загрузить</button>
        </div>
    </nav>

    <main class="container py-4">
        <h1 class="page-title h2">Laravel Mix работает</h1>
        <p>
            <i class="fa-solid fa-spinner toast-spinner"></i>
            <i class="fa-brands fa-linkedin-in"></i>
            <i class="fa-brands fa-x-twitter"></i>
        </p>
    </main>

    <script src="{{ asset('js/app.js') }}"></script>
</body>
</html>