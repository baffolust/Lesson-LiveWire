<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <title>Limewire Lesson</title>
</head>
<body class="bg-dark">
    
    <x-navbar/>
    <x-masthead title="{{$title}}" />

    {{$slot}}
    
</body>
</html>