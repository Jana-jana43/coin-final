<div class="plan-tab">
    @if ($miners?->count() > 1)
        <ul class="nav custom--tab nav-pills mb-3" id="pills-tab" role="tablist">
            @foreach ($miners as $item)
                <li class="nav-item" role="presentation">
                    <button class="nav-link @if ($loop->first) active @endif" id="tabName{{ $loop->iteration }}" data-bs-toggle="pill" data-bs-target="#pills-{{ $loop->iteration }}" type="button" role="tab" aria-controls="pills-{{ $loop->iteration }}">{{ $item->name }}</button>
                </li>
            @endforeach
        </ul>
    @endif
    <div class="tab-content" id="pills-tabContent">
        @foreach ($miners as $item)
            <div class="tab-pane fade @if ($loop->first) show active @endif" id="pills-{{ $loop->iteration }}" role="tabpanel" aria-labelledby="tabName{{ $loop->iteration }}">
                <div class="row gy-4 justify-content-center">
                    @foreach ($item->activePlans as $plan)
                        <div class="col-xl-4 col-md-6 col-sm-8">
                            <div class="price-item">

                                <div class="price-item__header">
                                    <div class="price-item__thumb">
                                        <img src="{{ getImage(getFilePath('miner') . '/' . $plan->miner->coin_image, getFileSize('miner')) }}" alt="{{ $plan->title }}">
                                    </div>
                                    <h5 class="price-item__title">{{ __($plan->title) }}</h5>
                                    <h2 class="price-item__price"> {{ gs('cur_sym') . showAmount($plan->price, currencyFormat: false) }}<span class="price-item__price-month ms-1">@lang('for') {{ $plan->period }} {{ __(Str::plural($plan->periodUnitText, $plan->period)) }}</span> </h2>

                                    <div class="price-item__button">
                                        @guest
                                            <a class="btn btn--base" href="{{ route('user.login') }}">@lang('Buy Now')</a>
                                        @else
                                            <button class="btn btn--base buy-plan" data-id="{{ $plan->id }}" data-title="{{ $plan->title }}" data-price="{{ showAmount($plan->price, currencyFormat: false) }}" type="button">@lang('Buy Now')</button>
                                        @endguest
                                    </div>
                                </div>

                                <div class="price-item__content">
                                    <div class="price-item__body">
                                        <ul class="text-list">
                                            <li class="text-list__item">
                                                @lang('Hashrate:')
                                                {{ getAmount($plan->speed) }} {{ $plan->speedUnitText }}
                                            </li>

                                            <li class="text-list__item">@lang('Return per day:')
                                                {{ showAmount($plan->min_return_per_day, 8, currencyFormat: false) }} {{ strtoupper($item->currency_code) }}
                                                @if ($plan->max_return_per_day)
                                                    - {{ showAmount($plan->max_return_per_day, 8, currencyFormat: false) }} {{ strtoupper($item->currency_code) }}
                                                @endif
                                            </li>
                                            <li class="text-list__item">{{ getAmount($plan->maintenance_cost) }}% @lang('Maintenance Cost Per Day')</li>
                                            @foreach ($plan->features ?? [] as $feature)
                                                <li class="text-list__item">{{ $feature }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>
</div>

@auth
    @include('Template::partials.buy_plan_modal')
@endauth
