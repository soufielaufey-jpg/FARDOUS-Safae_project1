@extends("default")
@section("title", "Ajouter un produit")
@section("content")
    <div class="container py-4" style="max-width: 600px;">
        <div class="border rounded p-5">
            <h2 class="mb-3 text-center">Ajouter un nouveau produit</h2>

        <form action="{{ route('store') }}" method="post">
            @csrf
            <div class="mb-3">
                <label for="article" class="form-label">Article</label>
                <input id="article" type="text" name="article" class="form-control" placeholder="Entrer un article">
            </div>

            <div class="mb-3">
                <label for="prix" class="form-label">Prix</label>
                <input id="prix" type="number" name="prix" class="form-control" placeholder="Entrer le prix">
            </div>

            <button type="submit" class="btn w-100" style="background-color: pink">Ajouter</button>
        </form>
        </div>
    </div>
@endsection
