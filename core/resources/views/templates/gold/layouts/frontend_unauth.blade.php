@extends('Template::layouts.app')
@section('panel')
    @include('Template::partials.header')
    @yield('content')
    @include('Template::partials.footer')
@endsection

@push('style')
    <style>
        .header {
            position: relative;
        }
    </style>
@endpush
