<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $article->title }}</title>
</head>
<body>
    <article>
        <h1>{{ $article->title }}</h1>
        <p>{{ $article->excerpt }}</p>
        <div>{{ $article->content }}</div>
    </article>
</body>
</html>
