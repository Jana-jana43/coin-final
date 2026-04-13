@extends('Template::layouts.frontend_unauth')
@section('content')
    <section class="py-120">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-6 col-lg-8 col-md-10">
                    <div class="card custom--card">
                        <div class="card-body">
                            <div class="mb-4">
                                <h4 class="mb-1">{{ __($pageTitle) }}</h4>
                                <p>@lang('Your account is verified successfully. Now you can change your password. Please enter a strong password and don\'t share it with anyone.')</p>
                            </div>
                            <form action="{{ route('user.password.update') }}" method="POST">
                                @csrf
                                <input name="email" type="hidden" value="{{ $email }}">
                                <input name="token" type="hidden" value="{{ $token }}">


                                <div class="form-group">
                                    <label class="form--label">@lang('Password')</label>
                                    <input class="form--control @if (gs('secure_password')) secure-password @endif" name="password" required type="password">
                                </div>

                                <div class="form-group">
                                    <label class="form--label">@lang('Confirm Password')</label>
                                    <input class="form-control form--control" name="password_confirmation" required type="password">
                                </div>
                                <button class="btn btn-outline--base w-100 mt-3" type="submit"> @lang('Submit')</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('script-lib')
    <script src="{{ asset('assets/global/js/secure_password.js') }}"></script>
@endpush
