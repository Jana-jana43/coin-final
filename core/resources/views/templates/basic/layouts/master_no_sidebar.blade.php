@extends('Template::layouts.app')
@section('panel')
    @include('Template::partials.header')
    <section class="dashboard-section ptb-80">
        <div class="container">
            <div class="dashboard-wrapper">
                <div class="dashboard-content">
                    <div class="d-flex justify-content-end mb-3">
                        <a href="{{route('user.home')}}" class="btn btn-sm"><i class="la la-times"></i> @lang('Cancel')</a>
                    </div>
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
