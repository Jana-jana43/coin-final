@extends('Template::layouts.master_no_sidebar')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-body">
                    <h5 class="mb-3">@lang('Payment via') {{ __($data->gateway->name) }}</h5>
                    <form action="{{ route('user.deposit.manual.update') }}" method="POST" class="disableSubmission" enctype="multipart/form-data">
                        @csrf
                        <div class="row gy-4">
                            <div class="col-md-12 text-center">
                                <p class="mt-2 text-center bg-light--base p-3 rounded">
                                    @lang('You have requested') <b class="text--success">{{ showAmount($data['amount']) }} </b> ,
                                    @lang('Please pay')
                                    <b class="text--success">{{ showAmount($data['final_amount'], currencyFormat: false) . ' ' . $data['method_currency'] }} </b> @lang('for successful payment')
                                </p>

                                <p class="my-4 text-center">@php echo  $data->gateway->description @endphp</p>
                            </div>

                            <x-viser-form identifier="id" identifierValue="{{ $gateway->form_id }}" />

                        </div>
                        <button class="btn btn--base w-100 mt-3" type="submit">@lang('Pay Now')</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
