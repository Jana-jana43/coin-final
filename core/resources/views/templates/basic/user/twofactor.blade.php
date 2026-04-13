@extends('Template::layouts.master')
@section('content')
    <div class="row justify-content-center">
        @if (!auth()->user()->ts)
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body">
                        <h5 class="mb-3">@lang('Add Your Account')</h5>

                        <h6 class="mb-3">
                            @lang('Use the QR code or setup key on your Google Authenticator app to add your account.')
                        </h6>

                        <div class="mb-3 mx-auto text-center qr-image">
                            <img class="mx-auto" src="{{ $qrCodeUrl }}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">@lang('Setup Key')</label>
                            <div class="input-group">
                                <input class="form-control referralURL" name="key" readonly type="text" value="{{ $secret }}">
                                <button class="input-group-text copytext" id="copyBoard" type="button"> <i class="la la-copy"></i> </button>
                            </div>
                        </div>

                        <label><i class="fa fa-info-circle"></i> @lang('Help')</label>
                        <p>@lang('Google Authenticator is a multifactor app for mobile devices. It generates timed codes used during the 2-step verification process. To use Google Authenticator, install the Google Authenticator application on your mobile device.') <a class="text-base" href="https://play.google.com/store/apps/details?id=com.google.android.apps.authenticator2&hl=en" target="_blank">@lang('Download')</a></p>
                    </div>
                </div>
            </div>
        @endif

        @if (auth()->user()->ts)
            <div class="col-md-8">

                <div class="card mb-3">
                    <div class="card-body d-flex flex-column align-items-center gap-3">
                        <span>
                            <svg xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" width="80" height="80" x="0" y="0" viewBox="0 0 512 512" style="enable-background:new 0 0 512 512" xml:space="preserve" class=""><g><path fill="#4cda63" fill-rule="evenodd" d="M66.91 367.66c-39.43-76.37-39.74-167.24-39.74-251.15V79.8c0-5.73 3.57-10.57 9.04-12.27L252.19.6c2.58-.79 5.02-.79 7.63 0l215.97 66.93c5.47 1.7 9.04 6.55 9.04 12.27v36.71c0 83.91-.34 174.78-39.74 251.15-41.3 80.02-104.57 114.49-184.71 143.55-2.95 1.05-5.81 1.05-8.76 0-80.16-29.09-143.43-63.64-184.71-143.55z" clip-rule="evenodd" opacity="1" data-original="#0593fc" class=""></path><path fill="#f5f5f5" fill-rule="evenodd" d="M255.99 446.27c162.54-58.14 166.22-182.3 166.22-329.75L255.99 64.98l-166.2 51.53c0 147.46 3.66 271.62 166.2 329.76z" clip-rule="evenodd" opacity="1" data-original="#f5f5f5" class=""></path><path fill="#2b4f86" d="M255.99 132.04c16.27 0 31.04 6.63 41.75 17.35 10.72 10.72 17.35 25.48 17.35 41.75v55.05h-19.08v-55.05c0-11-4.51-21-11.76-28.26-7.26-7.26-17.26-11.76-28.26-11.76s-20.98 4.51-28.23 11.76c-7.26 7.26-11.76 17.26-11.76 28.26v55.05h-19.08v-55.05c0-16.27 6.63-31.04 17.35-41.75 10.7-10.71 25.47-17.35 41.72-17.35z" opacity="1" data-original="#2b4f86" class=""></path><path fill="#ffe532" fill-rule="evenodd" d="M179.05 221.96h153.89c6.83 0 12.42 5.58 12.42 12.42v100.2c0 6.83-5.58 12.42-12.42 12.42H179.05c-6.83 0-12.42-5.58-12.42-12.42v-100.2c.01-6.84 5.59-12.42 12.42-12.42z" clip-rule="evenodd" opacity="1" data-original="#ffe532" class=""></path><g fill-rule="evenodd" clip-rule="evenodd"><path fill="#018e43" d="M66.91 367.66c-39.43-76.37-39.74-167.24-39.74-251.15V79.8c0-5.73 3.57-10.57 9.04-12.27l25.74-7.97c-5.47 1.7-9.04 6.55-9.04 12.27v36.68c0 83.93.34 174.81 39.74 251.15 41.27 79.94 104.54 114.49 184.71 143.55.85.31 1.67.54 2.49.65a946.57 946.57 0 0 1-19.47 7.34c-2.95 1.05-5.81 1.05-8.76 0-80.16-29.08-143.43-63.63-184.71-143.54z" opacity="1" data-original="#0584e3" class=""></path><path fill="#dddddd" d="M255.99 446.27c6.63-2.38 12.98-4.88 19.11-7.46-160.3-58.48-163.96-182.15-163.96-328.93l-21.34 6.63c-.01 147.46 3.65 271.62 166.19 329.76z" opacity="1" data-original="#dddddd" class=""></path></g></g></svg>
                        </span>
                        <strong> @lang('Two-factor Authentication Enabled!')</strong>
                    </div>
                </div>

                <div class="card">
                    <div class="card-body">

                        <h5 class="mb-3">@lang('Disable 2FA Security')</h5>
                        <form action="{{ route('user.twofactor.disable') }}" method="POST">
                            @csrf
                            <input name="key" type="hidden" value="{{ $secret }}">
                            <div class="form-group mb-3">
                                <p class="mb-1 text--sm">@lang('Enter the 6 digit code from your Google Authenticator App to disable 2FA security')</p>
                                <input class="form-control" name="code" required type="text">
                            </div>
                            <button class="btn btn--base w-100" type="submit">@lang('Submit')</button>
                        </form>
                    </div>
                </div>
            </div>
        @else
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body">
                        <h5 class="mb-3">@lang('Enable 2FA Security')</h5>
                        <form action="{{ route('user.twofactor.enable') }}" method="POST">
                            @csrf
                            <input name="key" type="hidden" value="{{ $secret }}">
                            <div class="form-group mb-3">
                                <label class="form-label">@lang('Google Authenticator OTP')</label>
                                <input class="form-control" name="code" required type="text">
                            </div>
                            <button class="submit-btn" type="submit">@lang('Submit')</button>
                        </form>
                    </div>
                </div>
            </div>
        @endif
    </div>
@endsection

@push('style')
    <style>
        .copied::after {
            background-color: #{{ gs('base_color') }};
        }

        .qr-image {
            width: 125px;
        }

        .form-control:disabled,
        .form-control[readonly] {
            background: #fff !important;
        }
    </style>
@endpush

@push('script')
    <script>
        (function($) {
            "use strict";
            $('#copyBoard').click(function() {
                var copyText = document.getElementsByClassName("referralURL");
                copyText = copyText[0];
                copyText.select();
                copyText.setSelectionRange(0, 99999);
                /*For mobile devices*/
                document.execCommand("copy");
                copyText.blur();
                this.classList.add('copied');
                setTimeout(() => this.classList.remove('copied'), 1500);
            });
        })(jQuery);
    </script>
@endpush
