@extends('Template::layouts.master_no_sidebar')
@section('content')
    <div class="row justify-content-center">
        <div class="col-xl-5 col-lg-6 col-md-8">
            <div class="card">
                <div class="card-body">
                    <h5 class="mb-3">@lang('Payment via Stripe Storefront')</h5>
                    <form action="{{ $data->url }}" method="{{ $data->method }}">
                        <ul class="list-group">
                            <li class="list-group-item d-flex flex-column gap-1 flex-sm-row justify-content-between">
                                @lang('Payable Amount')
                                <strong>{{ showAmount($deposit->final_amount, currencyFormat: false) }} {{ __($deposit->method_currency) }}</strong>
                            </li>
                        </ul>
                        <script src="{{ $data->src }}" class="stripe-button" @foreach ($data->val as $key => $value)
                            data-{{ $key }}="{{ $value }}" @endforeach></script>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
@push('script-lib')
    <script src="https://js.stripe.com/v3/"></script>
@endpush
@push('script')
    <script>
        (function($) {
            "use strict";
            $('button[type="submit"]').removeClass().addClass("btn btn--base w-100 mt-3").text("Pay Now");
        })(jQuery);
    </script>
@endpush
