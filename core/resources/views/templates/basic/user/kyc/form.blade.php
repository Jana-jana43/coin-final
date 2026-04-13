@extends('Template::layouts.master_no_sidebar')
@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-body">
                        <div class="mb-3">
                            <h5 class="mb-1">@lang('Complete Your KYC Verification')</h5>
                            <p class="text--sm">@lang('Please provide the required information to verify your identity and activate all account features.')</p>
                        </div>
                        <form action="{{ route('user.kyc.submit') }}" enctype="multipart/form-data" method="post">
                            @csrf
                            <x-viser-form checkboxClass='form--check' identifierValue="kyc" identifier="act" />
                            <button class="btn btn--base w-100" type="submit">@lang('Submit')</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
