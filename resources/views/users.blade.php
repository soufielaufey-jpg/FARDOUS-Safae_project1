@extends("default")
@section("title","Users List")
@section("content")
    <div class="p-4">
        <h1 class="text-center" style="color: pink">Liste des utilisateurs</h1><br>
        <table class="table table-striped table-hover table-bordered">
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
            </tr>
            @foreach ($users as $u)
            <tr>
                <th>{{$u->id }}</th>
                <th>{{$u->name}}</th>
                <th>{{$u->email}}</th>
            </tr>
            @endforeach

        </table>
    </div>
@endsection
