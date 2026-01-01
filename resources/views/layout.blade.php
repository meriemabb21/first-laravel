<!DOCTYPE html>
<html>
<head>
    <title>Gestion Centre</title>
</head>
<body>

<nav>
    <a href="{{ route('sessions.index') }}">Sessions</a> |
    <a href="{{ route('formations.index') }}">Formations</a> |
    <a href="{{ route('etudiants.index') }}">Etudiants</a> |
    <a href="{{ route('specialites.index') }}">Spécialités</a>
</nav>

<hr>

@yield('content')

</body>
</html>
