@extends('templates.default')

@section('title', 'Accueil')

@section('hero')

@include('pages._hero')

@endsection

@section('content')

@include('posts._index')
@include('products._index')

@endsection