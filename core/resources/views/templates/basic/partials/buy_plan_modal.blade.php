 <!-- Modal -->
 <div class="modal fade" id="buyPlanModal" role="dialog">
     <div class="modal-dialog modal-dialog-centered" role="document">
         <div class="modal-content">
             <div class="modal-header">
                 <h5 class="modal-title">@lang('Buy Mining Plan')</h5>
                 <button class="btn-close" data-bs-dismiss="modal" type="button" aria-label="Close"></button>
             </div>
             <div class="modal-body">
                 <form action="{{ route('user.plan.order') }}" method="POST">
                     @csrf
                     <input name="plan_id" type="hidden">

                     <div class="row gy-3">
                         <div class="form-group col-12">
                             <label class="form-label">@lang('Title')</label>
                             <input class="form-control plan-title" type="text" readonly>
                         </div>

                         <div class="form-group col-12">
                             <label class="form-label">@lang('Price')</label>
                             <div class="input-group">
                                 <span class="input-group-text">{{ gs('cur_sym') }}</span>
                                 <input class="form-control plan-price" type="text" readonly>
                             </div>
                         </div>

                         <div class="form-group col-md-12">
                             <label class="form-label" for="paymentMethod">@lang('Payment System')</label>
                             <select class="form-control form-select" id="paymentMethod" name="payment_method">
                                 <option value="" selected disabled>@lang('Select One')</option>
                                 <option value="{{ Status::BALANCE }}" @disabled(!auth()->user()->balance)>@lang('Deposit Wallet') ({{ showAmount(auth()->user()->balance) }})</option>
                                 <option value="{{ Status::PROFIT }}" @disabled(!auth()->user()->profit_wallet)>@lang('Earning Wallet') ({{ showAmount(auth()->user()->profit_wallet) }})</option>
                                 <option value="{{ Status::GATEWAY }}">@lang('Direct Payment')</option>
                             </select>
                         </div>
                     </div>
                     <button class="cmn-btn w-100 mt-4" type="submit">@lang('Buy Now')</button>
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
                 modal.find('.plan-title').val($(this).data('title'));
                 modal.find('.plan-price').val($(this).data('price'));
                 modal.modal('show');
             });
         })(jQuery);
     </script>
 @endpush
