@extends('Template::layouts.master')
@section('content')
    <div class="row gy-4">
        @foreach ($badges as $badge)
            @php
                $userBadge = $userBadges->where('badge_id', $badge->id)->first() ?? false;
                $currentBadge = $userBadge ? $userBadge : $badge;
            @endphp
            <div class="col-sm-6 col-lg-4 ">
                <div class="achievement {{ $userBadge ? 'completed' : 'locked' }}">
                    <div class="image icon">
                        <img src="{{ getImage(getFilePath('badge') . '/' . $badge->image, getFileSize('badge')) }}" alt="{{ __($badge->name) }}">
                    </div>

                    <h3 class="mb-2">{{ __($badge->name) }}</h3>
                    <h5 class="mb-3">@lang('Min Earning'): {{ showAmount($currentBadge->earning_amount) }}</h5>

                    @if ($userBadge)
                        <span class="achivement__ribbon success">@lang('Unlocked')</span>
                    @endif

                    <ul class="badge-benefits">
                        <li>@lang('Maintenance Discount'):
                            {{ getBadgeAmount($currentBadge->discount_maintenance_cost) }}
                        </li>
                        <li>@lang('Plan Purchase Discount'):
                            {{ getBadgeAmount($currentBadge->plan_price_discount) }}
                        </li>
                        <li>@lang('Increase Earning Boost'):
                            {{ getBadgeAmount($currentBadge->earning_boost) }}
                        </li>
                        <li>@lang('Enhance Referral Bonus'):
                            {{ getBadgeAmount($currentBadge->referral_bonus_boost) }}
                        </li>
                    </ul>

                </div>
            </div>
        @endforeach

    </div>
@endsection
