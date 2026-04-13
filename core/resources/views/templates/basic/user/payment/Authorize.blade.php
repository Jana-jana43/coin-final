@extends('Template::layouts.master_no_sidebar')
@section('content')
        <div class="row justify-content-center">
            <div class="col-xl-5 col-lg-6 col-md-8">
                <div class="card">
                    <div class="card-body">
                        <h5 class="mb-3">@lang('Payment via Authorize Net')</h5>

                        <form role="form" class="disableSubmission appPayment" id="payment-form" method="{{ $data->method }}" action="{{ $data->url }}">
                            @csrf
                            <input name="track" type="hidden" value="{{ $data->track }}">
                            <div class="row gy-3">

                                <div class="col-12"><div class="card-wrapper"></div></div>
                                <div class="col-lg-12">
                                    <label class="form-label">@lang('Name on Card')</label>
                                    <div class="input-group">
                                        <input class="form-control" name="name" type="text" value="{{ old('name') }}" required autocomplete="off" autofocus />
                                        <span class="input-group-text"><i class="la la-font"></i></span>
                                    </div>
                                </div>

                                <div class="col-lg-12">
                                    <label class="form-label">@lang('Card Number')</label>
                                    <div class="input-group">
                                        <input class="form-control" name="cardNumber" type="tel" value="{{ old('cardNumber') }}" autocomplete="off" required autofocus />
                                        <span class="input-group-text"><i class="la la-credit-card"></i></span>
                                    </div>
                                </div>

                                <div class="col-lg-12">
                                    <label class="form-label">@lang('Expiration Date')</label>
                                    <input class="form-control" name="cardExpiry" type="tel" value="{{ old('cardExpiry') }}" autocomplete="off" required />
                                </div>
                                <div class="col-lg-12">
                                    <label class="form-label">@lang('CVC Code')</label>
                                    <input class="form-control" name="cardCVC" type="tel" value="{{ old('cardCVC') }}" autocomplete="off" required />
                                </div>
                            </div>
                            <button class="btn btn--base w-100 mt-4" type="submit"> @lang('Submit')</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
@endsection

@push('script')
    <script src="{{ asset('assets/global/js/card.js') }}"></script>

    <script>
        (function($) {
            "use strict";
            var card = new Card({
                form: '#payment-form',
                container: '.card-wrapper',
                formSelectors: {
                    numberInput: 'input[name="cardNumber"]',
                    expiryInput: 'input[name="cardExpiry"]',
                    cvcInput: 'input[name="cardCVC"]',
                    nameInput: 'input[name="name"]'
                }
            });

            @if ($deposit->from_api)
                $('.appPayment').on('submit', function() {
                    $(this).find('[type=submit]').html('<i class="las la-spinner fa-spin"></i>');
                });
            @endif

        })(jQuery);
    </script>
@endpush
