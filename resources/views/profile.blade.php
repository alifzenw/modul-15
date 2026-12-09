@extends('layouts.app')

@section('content')
    @include('default')
    <p>Nama : {{ Auth::user()->name }}</p>
    <p>Email : {{ Auth::user()->email }}</p>
@endsection