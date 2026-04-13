@extends('Template::layouts.app')
@section('panel')
    @include('Template::partials.header')

    @if (!request()->routeIs('home'))
        @include('Template::partials.breadcrumb')
    @endif

    @yield('content')

    @include('Template::partials.footer')
    @include('Template::partials.footer-bottom')

    @php
        $cookie = App\Models\Frontend::where('data_keys', 'cookie.data')->first();
    @endphp

    @if ($cookie->data_values->status == Status::ENABLE && !\Cookie::get('gdpr_cookie'))
        <div class="cookies-card hide text-center">
            <div class="cookies-card__icon bg--base">
                <i class="las la-cookie-bite"></i>
            </div>
            <p class="mt-4">{{ __($cookie->data_values->short_desc) }} <a class="text-base" href="{{ route('cookie.policy') }}" target="_blank">@lang('learn more')</a></p>
            <div class="cookies-card__btn mt-4">
                <a class="cmn-btn w-100 policy" href="javascript:void(0)">@lang('Allow')</a>
            </div>
        </div>
    @endif
@endsection

@push('script')
    <script>
        (function($) {
            $('.policy').on('click', function() {
                $.get('{{ route('cookie.accept') }}', function(response) {
                    $('.cookies-card').addClass('d-none');
                });
            });

            setTimeout(function() {
                $('.cookies-card').removeClass('hide')
            }, 2000);

            $(window).scroll(function() {
                if ($(window).scrollTop() >= 300) {
                    $('.header-bottom-area').addClass('fixed-header');
                } else {
                    $('.header-bottom-area').removeClass('fixed-header');
                }
            });
        })(jQuery)
    </script>
@endpush

@push('style')
    <style>
        .custom--card .card-body {
            padding: 40px 30px;
        }

        @media(max-width: 575px) {
            .custom--card .card-body {
                padding: 30px 16px;
            }
        }
    </style>
@endpush
