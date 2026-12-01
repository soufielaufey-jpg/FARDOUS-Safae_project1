@extends("default")
@section("title","Products List")
@section("content")
    <div class="p-4">
        <h1 class="text-center" style="color:pink">Liste des produits</h1>
        @if(session('success'))
        <div class="alert alert-success">{{session('success')}} </div>
        @endif

        <div class="text-end mt-3">
            <a class="btn btn-dark" href="/products/add">Ajouter un nouveau produit</a>
        </div><br>
        <table class="table table-hover table-bordered">
            <tr class="table-danger">
                <th>ID</th>
                <th>Titre</th>
                <th>Prix</th>
                <th>Actions</th>
            </tr>
            @foreach ($products as $p)
            <tr class="{{ $p->prix >= 100 ? 'table-info' : 'table-warning' }}">
                <th>{{$p->id }}</th>
                <th>{{$p->titre}}</th>
                <th>{{$p->prix}}</th>
                <th>
                    <div class="d-flex justify-content-evenly">
                        <a class="btn btn-dark" href="/product/{{$p->id}}">Details</a>
                        <a class="btn btn-dark" style="background-color:rgb(82, 161, 163); color:white" href="/product/edit/{{$p->id}}">Edit</a>
                        <form action="{{ route('deleteProduct', $p->id) }}" method="post">
                            @csrf
                            //@method("delete")
                            <button class="btn" type="submit" style="background-color:rgb(189, 49, 73); color:white">Delete</button>
                        </form>
                    </div>
                </th>
            </tr>
            @endforeach

        </table>
    </div>
@endsection
