@extends('Template::layouts.master_no_sidebar')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-body">
                    <h5 class="mb-3">@lang('Withdraw Via') {{ $withdraw->method->name }}</h5>

                    <p class="mt-2 text-center bg-light--base p-3 rounded">@lang('You are requesting')
                        <b>{{ showAmount($withdraw->amount) }}</b> @lang('to withdraw.') @lang('The admin will send you')
                        <b class="text--success">{{ showAmount($withdraw->final_amount, currencyFormat: false) . ' ' . $withdraw->currency }} </b> @lang('to your account.')
                    </p>

                    <p class="my-4">
                        @php
                            echo $withdraw->method->description;
                        @endphp
                    </p>

                    <form action="{{ route('user.withdraw.submit') }}" class="disableSubmission" method="post" enctype="multipart/form-data">
                        @csrf

                        <x-viser-form identifier="id" identifierValue="{{ $withdraw->method->form_id }}" />

                        @if (auth()->user()->ts)
                            <div class="form-group">
                                <label>@lang('Google Authenticator Code')</label>
                                <input type="text" name="authenticator_code" class="form-control form--control" required>
                            </div>
                        @endif
                        <div class="form-group">
                            <button type="submit" class="btn btn--base w-100">@lang('Submit')</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
