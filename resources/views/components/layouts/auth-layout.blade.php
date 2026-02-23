<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    {{-- title and favicon --}}
    <title>{{ config('app.name')}} {!! empty($subtitle) ? '' : ' &vellip; ' . $subtitle !!}</title>
    <link rel="shortcut icon" href="{{ asset('assets/images/favicon.ico')}}">

    {{-- resources --}}
    <link rel="stylesheet" href="{{ asset('assets/fontawesome/css/all.min.css') }}">
    @vite('resources/css/app.css')


</head>
<body class="bg-zinc-100">

    <x-layouts.top_bar />

    <x-layouts.side_bar />

    <div class="p-8">
        {{ $slot }}
    </div>

</body>
</html>
