<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'Laravel') }}</title>
    @vite(['resources/css/app.css'])
</head>

<body class="container mx-auto">
    <div class="flex flex-col gap-4 mt-10">
        @forelse($ocene as $ocena)
            <div class="p-4 rounded-md bg-white shadow-md flex flex-col gap-2">
                <p>Profesor: {{ $ocena->profesor }}</p>
                <p>Predmet: {{ $ocena->predmet }}</p>
                <p>Ocena: {{ $ocena->ocena }}</p>
            </div>
            @empty
            <p>Nema trenutno ni jedne ocene</p>
        @endforelse
    </div>
</body>
