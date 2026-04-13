@extends('Template::layouts.app')
@section('panel')
    @include('Template::partials.auth_header')
    <div class="container">
        <div class="dashboard-wrapper">
            @include('Template::partials.sidenav')
            <div class="dashboard-body">
                @if (!Route::is('user.home'))
                    <div class="d-flex gap-3 flex-wrap justify-content-between mb-3">
                        <h5 class="mb-0">{{ __($pageTitle) }}</h5>
                        @stack('breadcrumb')
                    </div>
                @endif
                @yield('content')
            </div>
        </div>
    </div>
    @include('Template::partials.footer_bottom')
@endsection

@push('style')
    <link href="{{ asset(activeTemplate(true) . 'css/dashboard.css') }}" rel="stylesheet">
@endpush

@push('script')
    <script>
        $(".sidenav-bar__icon").on("click", function() {
            $(".dashboard-sidebar-menu").addClass("sidebar_show");
            $(".sidebar-overlay").addClass("show_overlay");
        });
        $(".dashboard-sidebar__close-icon, .sidebar-overlay").on(
            "click",
            function() {
                $(".dashboard-sidebar-menu").removeClass("sidebar_show");
                $(".sidebar-overlay").removeClass("show_overlay");
            }
        );
    </script>
@endpush
