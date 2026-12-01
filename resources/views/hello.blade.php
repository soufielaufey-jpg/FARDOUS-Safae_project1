@extends("default")
@section("title","Hello")
@section("content")
    @isset($nom)
    <h1>Hello {{$nom}}</h1>
    @else
    <h1>Hello</h1>
    @endisset               
@endsection
