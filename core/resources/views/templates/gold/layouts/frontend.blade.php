@extends('Template::layouts.app')
@section('panel')
    @include('Template::partials.header')
    @if (!Route::is('home'))
        @include('Template::partials.breadcrumb')
    @endif
    @yield('content')
    @include('Template::partials.footer')
@endsection
