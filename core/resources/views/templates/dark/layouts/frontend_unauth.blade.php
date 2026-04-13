@extends('Template::layouts.app')
@section('panel')
    @include('Template::partials.header')

    @yield('content')

    @include('Template::sections.footer')

    @include('Template::partials.cookie_modal')
@endsection

