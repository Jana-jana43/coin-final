@php
    $content = getContent('login.content', true);
@endphp
@extends('Template::layouts.app')
@section('panel')
    <div class="bg-overlay-primary bg_img" data-background="{{ frontendImage('login', $content->data_values->image, '1920x1080') }}">
        <section class="register-section">
            <div class="container">
                <div class="d-flex justify-content-center align-items-center">
                    <div class="registration-form-container">
                        <div class="register-form-area">
                            <div class="register-logo-area text-center">
                                <a href="{{ route('home') }}"><img src="{{ siteLogo() }}" alt="@lang('logo')"></a>
                            </div>
                            <div class="account-header text-center">
                                <h3 class="title">{{ __($content->data_values->title ?? '') }}</h3>

                                @if (@gs('socialite_credentials')->linkedin->status || @gs('socialite_credentials')->facebook->status == Status::ENABLE || @gs('socialite_credentials')->google->status == Status::ENABLE)
                                    @include('Template::partials.social_login')
                                @endif
                            </div>

                            <form class="register-form verify-gcaptcha" method="POST" action="{{ route('user.login') }}">
                                @csrf
                                <div class="row gy-3 gx-0">
                                    <div class="col-12">
                                        <div class="form-group">
                                            <label class="form-label">@lang('Username or Email')</label>
                                            <input class="form-control" name="username" type="text" required>
                                        </div>
                                    </div>

                                    <div class="col-12">
                                        <div class="form-group">
                                            <label class="form-label">@lang('Password')</label>
                                            <input class="form-control" name="password" type="password" required autocomplete="new-password">
                                        </div>
                                    </div>

                                    <x-captcha />

                                    <div class="col-12">
                                        <div class="form-group d-flex justify-content-between flex-wrap gap-2">
                                            <div class="form-check">
                                                <input class="form-check-input" id="remember-me" name="remember" type="checkbox">
                                                <label class="form-check-label mb-0" for="remember-me">@lang('Remember Me')</label>
                                            </div>
                                            <div>
                                                <a class="text-base" href="{{ route('user.password.request') }}">@lang('Forgot Password')?</a>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-12">
                                        <button class="cmn-btn w-100" id="recaptcha" type="submit">@lang('Login')</button>
                                    </div>
                                </div>
                            </form>

                            @if (Route::has('user.register'))
                                <p class="mt-4">@lang('Don\'t Have An Account')? <a href="{{ route('user.register') }}" class="text-base">@lang('Create Now.')</a></p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
