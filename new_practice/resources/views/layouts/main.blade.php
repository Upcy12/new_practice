<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <style>
        a{
            text-decoration: none;
            color: black;
        }
    </style>
</head>
<body>
    <header class="d-flex justify-content-center py-3 container shadow p-3 mb-5 bg-body rounded">
        <nav>
            <ul class="nav nav-pills">
                <li class="nav-item"><a href="{{ route('teachers_index') }}" class="nav-link @if ($current_page === 'teachers')
                    active
                @endif">Учителя</a></li>
                <li class="nav-item"><a href="{{ route('courses_index') }}" class="nav-link @if ($current_page === 'courses')
                    active
                @endif">Курсы</a></li>
                <li class="nav-item"><a href="{{ route('categories_index') }}" class="nav-link @if ($current_page === 'categories')
                    active
                @endif">Категории</a></li>
            </ul>
        </nav>
    </header>
    <main>
        @yield('content')
    </main>
</body>
</html>
