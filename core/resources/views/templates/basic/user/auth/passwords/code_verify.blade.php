@extends('Template::layouts.frontend')
@section('content')
    <div class="container">
        <div class="row justify-content-center ptb-120">
            <div class="col-md-8 col-lg-7 col-xl-5">
                <div class="d-flex justify-content-center">
                    <div class="verification-code-wrapper">
                        <div class="verification-area">
                            <form class="submit-form" action="{{ route('user.password.verify.code') }}" method="POST">
                                @csrf
                                <p class="verification-text mb-3">@lang('A 6 digit verification code sent to your email address') : {{ showEmailAddress($email) }}</p>

                                <input name="email" type="hidden" value="{{ $email }}">

                                @include('Template::partials.verification_code')

                                <div class="form-group mb-3">
                                    <button class="cmn-btn w-100" type="submit">@lang('Submit')</button>
                                </div>

                                @lang('Please check including your Junk/Spam Folder. if not found, you can') <a class="text-base" href="{{ route('user.password.request') }}">@lang('Try to send again')</a>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
