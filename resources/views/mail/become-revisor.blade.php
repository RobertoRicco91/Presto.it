<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <div>
        <h1>Richiesta di Lavoro</h1>
        <h2>Ecco i suoi dati:</h2>
        <p>{{$user->name}}</p>
        <p>{{$user->mail}}</p>
        <p>Per renderla revisore: <a href="{{route('make.revisor', compact('user'))}}">clicca qui!</a></p>
    </div>
</body>
</html>