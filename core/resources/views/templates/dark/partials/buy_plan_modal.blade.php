
<!-- Modal -->
<div class="modal fade" id="buyPlanModal" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content section-bg">
            <div class="modal-header">
                <h5 class="modal-title">@lang('Buy Mining Plan')</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>


            <div class="modal-body">
                <form action="{{ route('user.plan.order') }}" method="POST">
                    <input type="hidden" name="_token" value="{{ csrf_token() }}">
                    <input name="plan_id" type="hidden">
                    <div class="row gy-4">
                        <div class="text-center">
                            <ul class="list-group">
                                <li class="list-group-item d-flex justify-content-between flex-wrap">
                                    <span>
                                        <strong>@lang('Title')</strong>
                                    </span>
                                    <span class="plan-title"></span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between flex-wrap">
                                    <span>
                                        <strong>@lang('Price')</strong>
                                    </span>
                                    <div>
                                        <span class="plan-price"></span> <span>{{ __(gs('cur_text')) }}</span>
                                    </div>
                                </li>
                            </ul>
                        </div>

                        <div class="col-sm-12">
                            <label for="paymentMethod">@lang('Payment System')</label>
                            <select class="form--control form-select" id="paymentMethod" name="payment_method" required>
                                <option value="" selected disabled>@lang('Select One')</option>
                                <option value="{{ Status::PROFIT }}" @disabled(auth()->user()->profit_wallet < 0)>@lang('Earning Wallet')
                                    ({{ showAmount(auth()->user()->profit_wallet) }})</option>
                                <option value="{{ Status::BALANCE }}" @disabled(auth()->user()->balance < 0)>@lang('Deposit Wallet')
                                    ({{ showAmount(auth()->user()->balance) }})</option>
                                <option value="{{ Status::GATEWAY }}">@lang('Direct Payment')</option>
                            </select>
                        </div>

                        <div class="col-sm-12">
                            <button class="btn btn--base w-100" type="submit">@lang('Buy Now')</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('script')
    <script>
        'use strict';
        (function($) {
            $(document).on('click', '.buy-plan', function() {
                var modal = $('#buyPlanModal');
                modal.find('input[name=plan_id]').val($(this).data('id'));
                modal.find('.plan-title').text($(this).data('title'));
                modal.find('.plan-price').text($(this).data('price'));
                modal.modal('show');
            });
        })(jQuery);
    </script>
@endpush
