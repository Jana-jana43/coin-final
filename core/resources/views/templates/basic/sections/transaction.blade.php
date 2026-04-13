@php
    $deposits = App\Models\Deposit::where('status', Status::PAYMENT_SUCCESS)->with('user')->orderBy('id', 'DESC')->take(10)->get();
    $withdrawals = App\Models\Withdrawal::whereIn('status', [Status::PAYMENT_SUCCESS, Status::PAYMENT_PENDING])
        ->with('user', 'userCoinBalance.miner')
        ->orderBy('id', 'DESC')
        ->take(10)
        ->get();
@endphp

<section class="section ptb-120 {{ $className }}">
    <div class="container order-section">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center">
                <div class="section-header wow fadeInUp">
                    <h2 class="section-title">{{ __($content->data_values->heading ?? '') }}</h2>
                    <span class="title-border"></span>
                    <p>{{ __($content->data_values->description ?? '') }} </p>
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-center mb-4">
            <ul class="nav nav-tabs custom--tab">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="deposit-tab" data-bs-toggle="tab" data-bs-target="#deposit" type="button" role="tab" aria-controls="deposit" aria-selected="true">@lang('Deposits')</button>
                </li>

                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="withdraw-tab" data-bs-toggle="tab" data-bs-target="#withdraw" type="button" role="tab" aria-controls="withdraw" aria-selected="false">@lang('Withdrawals')</button>
                </li>
            </ul>
        </div>

        <div class="tab-content">
            <div class="tab-pane active" id="deposit" role="tabpanel" aria-labelledby="deposit-tab">
                <div class="latest-transaction-card-wrapper" id="depositsTrx">
                    <div class="swiper-wrapper">
                        @forelse ($deposits as $deposit)
                            <div class="swiper-slide">
                                <div class="latest-transaction-card">
                                    <span class="trx-number">
                                        {{ maskStringMiddle($deposit->trx, 3, 4) }}
                                    </span>
                                    <span class="trx-name">
                                        {{ '@' . maskStringMiddle($deposit->user->username, 3, 3, '.', 3, 6) }}
                                    </span>
                                    <span class="trx-amount">
                                        {{ showAmount($deposit->amount, exceptZeros: true) }}
                                    </span>
                                </div>
                            </div>
                        @empty
                            <div class="empty-message-card mx-auto">@lang('No deposits yet')</div>
                        @endforelse
                    </div>
                </div>
            </div>

            <div class="tab-pane" id="withdraw" role="tabpanel" aria-labelledby="withdraw-tab">
                <div class="latest-transaction-card-wrapper" id="withdrawTrx">
                    <div class="swiper-wrapper">
                        @forelse($withdrawals as $withdrawal)
                            <div class="swiper-slide">
                                <div class="latest-transaction-card">
                                    <span class="trx-number">
                                        {{ maskStringMiddle($withdrawal->trx, 3, 4) }}
                                    </span>
                                    <span class="trx-name">
                                        {{ '@' . maskStringMiddle($withdrawal->user->username, 3, 3, '.', 3, 15) }}
                                    </span>
                                    <span class="trx-amount">
                                        {{ showAmount($withdrawal->amount, exceptZeros: true) }}
                                    </span>
                                </div>
                            </div>
                        @empty
                            <div class="empty-message-card mx-auto">@lang('No withdrawals yet')</div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@push('script')
    <script>
        'use strict';
        (function($) {
            const swiperConfiguration = {
                slidesPerView: "auto",
                spaceBetween: 24,
            }

            new Swiper('#depositsTrx', swiperConfiguration);
            // Flag to ensure it's initialized only once
            let withdrawSwiperInitialized = false;

            // Initialize withdrawal swiper after the tab is shown
            $('button[data-bs-toggle="tab"]').on('shown.bs.tab', function(e) {
                if (e.target.id === 'withdraw-tab' && !withdrawSwiperInitialized) {
                    new Swiper('#withdrawTrx', swiperConfiguration);
                    withdrawSwiperInitialized = true;
                }
            });
        })(jQuery)
    </script>
@endpush
