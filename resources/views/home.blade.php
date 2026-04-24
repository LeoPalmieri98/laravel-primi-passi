<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laravel GO!</title>
</head>
<body>
    <nav>
        <div>
            <a href="{{ route("home")}}">Home</a>
            <a href="{{route("product")}}">Prodotti</a>
            <a href="{{route("faq")}}">Faq</a>
        </div>
    </nav>

    <h1>Hello World Laravel</h1>

    <p>{{$titolo}}</p>
</body>
</html>