@extends('Template::layouts.master')
@section('content')
    <div class="row gy-4 justify-content-center">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <ul class="list-group d-flex flex-column flex-md-row flex-wrap gap-3 justify-content-between">
                        <li class="list-group-item d-flex flex-column border-0 p-0">
                            <small class="text-muted">@lang('Username')</small>
                            <span class="fw-semibold lh-1"> {{ $user->username }}</span>
                        </li>
                        <li class="list-group-item d-flex flex-column border-0 p-0">
                            <small class="text-muted">@lang('Email')</small>
                            <span class="fw-semibold lh-1"> {{ $user->email }}</span>
                        </li>
                        <li class="list-group-item d-flex flex-column border-0 p-0">
                            <small class="text-muted">@lang('Mobile')</small>
                            <span class="fw-semibold lh-1"> {{ $user->mobile }}</span>
                        </li>

                        <li class="list-group-item d-flex flex-column border-0 p-0">
                            <small class="text-muted">@lang('Country')</small>
                            <span class="fw-semibold lh-1"> {{ $user->country_name }}</span>
                        </li>

                        <li class="list-group-item d-flex flex-column border-0 p-0">
                            <small class="text-muted">@lang('KYC')</small>
                            @if ($user->kv)
                                <span class="fw-semibold lh-1 text--success"> <i class="la la-check-circle"></i> @lang('Verified')</span>
                            @else
                                <span class="fw-semibold lh-1 text--danger"> <i class="la la-times-circle"></i> @lang('Not Verified')</span>
                            @endif
                        </li>
                    </ul>
                </div>
            </div>


        </div>
        <div class="col-lg-12">
            <p class="mb-2">
                <small class="text-muted">
                    @lang('Keep your information up to date to ensure smooth communication and account management.')
                </small>
            </p>

            <div class="card">
                <div class="card-body">
                    <form action="" class="profile-form" enctype="multipart/form-data" method="post">
                        @csrf
                        <div class="row gy-3">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label" for="InputFirstname">@lang('First Name')</label>
                                    <input class="form-control" id="InputFirstname" name="firstname" placeholder="@lang('First Name')" required type="text" value="{{ $user->firstname }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label" for="lastname">@lang('Last Name')</label>
                                    <input class="form-control" id="lastname" name="lastname" placeholder="@lang('Last Name')" required type="text" value="{{ $user->lastname }}">
                                </div>
                            </div>


                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label" for="state">@lang('State')</label>
                                    <input class="form-control" id="state" name="state" placeholder="@lang('state')" required="" type="text" value="{{ $user->state }}">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label" for="zip">@lang('Zip Code')</label>
                                    <input class="form-control" id="zip" name="zip" placeholder="@lang('Zip Code')" required="" type="text" value="{{ $user->zip }}">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label" for="city">@lang('City')</label>
                                    <input class="form-control" id="city" name="city" placeholder="@lang('City')" required="" type="text" value="{{ $user->city }}">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label" for="address">@lang('Address')</label>
                                    <input class="form-control" id="address" name="address" placeholder="@lang('Address')" required="" type="text" value="{{ $user->address }}">
                                </div>
                            </div>
                        </div>
                        <button class="submit-btn mt-4" type="submit">@lang('Submit')</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
