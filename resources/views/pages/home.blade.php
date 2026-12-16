@extends('templates.default')

@section('title', 'Accueil')

@section('hero')

@include('pages._hero')

@endsection

@section('content')

@include('posts.latestPost')
@include('products.latestProduct')

@endsection