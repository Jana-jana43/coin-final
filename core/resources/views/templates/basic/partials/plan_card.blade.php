@if ($miners?->count() > 1)
    <div class="tab-scroll-wrapper d-flex justify-content-center">
        <ul class="nav nav-tabs custom--tab">
            @foreach ($miners as $item)
                <li class="nav-item">
                    <a class="nav-link @if ($loop->first) active show @endif" data-bs-toggle="tab" href="#active_tab{{ $loop->iteration }}">{{ $item->name }}</a>
                </li>
            @endforeach
        </ul>
    </div>
@endif

<div class="tab-content wow fadeInUp" data-wow-delay="0.1s">
    @forelse ($miners as $item)
        <div class="tab-pane fade @if ($loop->first) active show @endif" id="active_tab{{ $loop->iteration }}">
            <div class="row gy-4 justify-content-center">
                @foreach ($item->activePlans as $plan)
                    <div class="col-xl-4 col-md-6 col-sm-10">
                        <div class="pricing-item text-center">
                            <div class="pricing-item-inner">
                                <div class="pricing-content">
                                    <div class="pricing-header">
                                        <div class="pricing-icon">
                                            <img src="{{ getImage(getFilePath('miner') . '/' . $plan->miner->coin_image, getFileSize('miner')) }}" alt="{{ $plan->title }}">
                                        </div>
                                        <h4 class="sub-title">{{ __($plan->title) }}</h4>
                                        <div class="title">
                                            <span class="pricing-pre">{{ gs('cur_sym') }}</span>{{ showAmount($plan->price, currencyFormat: false) }}
                                            <span class="pricing-post">@lang('for') {{ $plan->period }} {{ __(Str::plural($plan->periodUnitText, $plan->period)) }}</span>
                                        </div>
                                    </div>
                                    <div class="pricing-body">
                                        <ul class="pricing-list">
                                            <li>
                                                <div class="pricing-list-inner">
                                                    @lang('Hashrate:')
                                                    {{ getAmount($plan->speed) }} {{ $plan->speedUnitText }}
                                                </div>
                                            </li>

                                            <li>
                                                <div class="pricing-list-inner">
                                                    @lang('Return per day:')
                                                    {{ showAmount($plan->min_return_per_day, 8,currencyFormat: false) }}
                                                    {{ strtoupper($item->currency_code) }}
                                                    @if ($plan->max_return_per_day)
                                                        - {{ showAmount($plan->max_return_per_day, 8, currencyFormat: false) }}
                                                        {{ strtoupper($item->currency_code) }}
                                                    @endif
                                                </div>
                                            </li>

                                            <li>
                                                <div class="pricing-list-inner">
                                                    @lang('Maintenance Cost:')
                                                    {{ getAmount($plan->maintenance_cost) }}% /@lang('Day')
                                                </div>
                                            </li>

                                            @foreach ($plan->features ?? [] as $feature)
                                                <li>
                                                    <div class="pricing-list-inner">{{ $feature }}</div>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>

                                    <div class="pricing-btn-area">
                                        @guest
                                            <a class="cmn-btn" href="{{ route('user.login') }}">@lang('Buy Now')</a>
                                        @else
                                            <a class="cmn-btn buy-plan" data-id="{{ $plan->id }}" data-title="{{ $plan->title }}" data-price="{{ showAmount($plan->price, currencyFormat: false) }}" href="javascript:void(0)">@lang('Buy Now')</a>
                                        @endguest
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @empty
        <p class="text-center">@lang('No plan created yet')</p>
    @endforelse
</div>
@auth
    @include('Template::partials.buy_plan_modal')
@endauth

@pushOnce('script')
    <script>
        (function($) {
            "use strict";
            $('.custom--tab .nav-link').on('shown.bs.tab', function(e) {
                const $tabMenu = $('.custom--tab');
                const $activeTab = $(e.target);
                const targetId = $activeTab.attr('href');
                const $tabPane = $(targetId);

                const containerLeft = $tabMenu.offset().left;
                const containerScrollLeft = $tabMenu.scrollLeft();
                const tabLeft = $activeTab.offset().left;
                const tabWidth = $activeTab.outerWidth();
                const containerWidth = $tabMenu.outerWidth();

                const scrollOffset = tabLeft - containerLeft - (containerWidth / 2) + (tabWidth / 2);

                $tabMenu.animate({
                    scrollLeft: containerScrollLeft + scrollOffset
                }, 300);

                if ($tabPane.length) {
                    setTimeout(() => {
                        const offset = $tabPane.offset().top - 145;
                        $('html, body').animate({
                            scrollTop: offset
                        }, 500);
                    }, 100);
                }
            });

            const setTabNabBg = () => {
                let bgColor = $('.tab-scroll-wrapper').parents('.section').css('background-color');

                $('.tab-scroll-wrapper').css({
                    backgroundColor: bgColor,
                    boxShadow: "0px -3px 0px 3px " + bgColor
                });
            }

            $(window).on('scroll', setTabNabBg);

            setTabNabBg();
        })
        (jQuery);
    </script>
@endPushOnce
