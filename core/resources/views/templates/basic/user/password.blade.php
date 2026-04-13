@extends('Template::layouts.master')

@section('content')
    <div class="row gy-4">
        <div class="col-12">
            <p class="mb-3">
                <small class="text-muted">@lang('Update your password to keep your account secure. Enter your current password and choose a new one.')</small>
            </p>
            <div class="card">
                <div class="card-body">

                    <form action="" method="post">
                        @csrf
                        <div class="form-group mb-3">
                            <label class="form-label">@lang('Current Password')</label>
                            <input class="form-control" name="current_password" type="password" required autocomplete="current-password">
                        </div>
                        <div class="form-group mb-3">
                            <label class="form-label">@lang('Password')</label>
                            <input type="password" class="form-control @if (gs('secure_password')) secure-password @endif" name="password" required autocomplete="current-password">
                        </div>
                        <div class="form-group mb-3">
                            <label class="form-label">@lang('Confirm Password')</label>
                            <input class="form-control" name="password_confirmation" type="password" required autocomplete="current-password">
                        </div>
                        <button class="btn btn--base w-100" type="submit">@lang('Submit')</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@if (gs('secure_password'))
    @push('script-lib')
        <script src="{{ asset('assets/global/js/secure_password.js') }}"></script>
    @endpush
@endif
