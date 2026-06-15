<h1>Liste des catégories</h1>

<ul>
@foreach($categories as $categorie)
    <li>
        {{ $categorie->nom }} - {{ $categorie->description }}
    </li>
@endforeach
</ul>