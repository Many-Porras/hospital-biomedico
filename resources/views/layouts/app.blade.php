<!DOCTYPE html>
<html>

<head>

    <title>Hospital Biomédico</title>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">

    <div class="container">

        <a class="navbar-brand" href="/">

            Hospital Biomédico

        </a>


        <ul class="navbar-nav">

            <li class="nav-item">

                <a class="nav-link"

                href="/equipos">

                Equipos

                </a>

            </li>


            <li class="nav-item">

                <a class="nav-link"

                href="/mantenimientos">

                Mantenimientos

                </a>

            </li>


            <li class="nav-item">

                <a class="nav-link"

                href="/api-externa/equipos">

                API Equipos

                </a>

            </li>


            <li class="nav-item">

                <a class="nav-link"

                href="/api-externa/mantenimientos">

                API Mantenimientos

                </a>

            </li>

        </ul>

    </div>

</nav>


<div class="container mt-4">

    @yield('content')

</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>