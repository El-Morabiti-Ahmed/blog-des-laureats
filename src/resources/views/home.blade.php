<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog des Lauréats</title>
</head>
<body>
    @forelse ($articles as $article)
        <article>
            <h2>{{ $article->title }}</h2>
            <p>{{ $article->excerpt }}</p>
        </article>
    @empty
        <p>Aucun article publié.</p>
    @endforelse
</body>
</html>
