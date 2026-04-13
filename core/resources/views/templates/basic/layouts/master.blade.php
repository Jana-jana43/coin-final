@extends('Template::layouts.app')
@section('panel')
    @include('Template::partials.header')
    <section class="dashboard-section ptb-80">
        <div class="container">
            <button type="button" class="primary-menu-button d-flex d-lg-none">
                <span></span>
                <span></span>
                <span></span>
            </button>
            <div class="dashboard-wrapper">
                @include('Template::partials.sidenav')
                <div class="dashboard-content">
                    @if (!Route::is('user.home'))
                        <div class="d-flex justify-content-between gap-2 align-items-center mb-3 breadcrumb">
                            <h4 class="mb-0">{{ __($pageTitle) }}</h4>
                            @stack('breadcrumb')
                        </div>
                    @endif
                    @yield('content')
                </div>
            </div>
        </div>
    </section>
    @include('Template::partials.footer-bottom')
@endsection


@push('style')
    <link href="{{ asset(activeTemplate(true) . 'css/dashboard.css') }}" rel="stylesheet">
@endpush
