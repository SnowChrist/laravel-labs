@extends('layouts.app')

@section('title', 'Контакты')

@section('content')
    <h2>Наши контакты</h2>

    <p>Email: {{ $contacts['email'] }}</p>
    <p>Телефон: {{ $contacts['phone'] }}</p>
    <p>Адрес: {{ $contacts['address'] }}</p>
@endsection