@php
    $content = getContent('calculate.content', true);
    $miners = App\Models\Miner::with('activePlans')->whereHas('activePlans')->orderBy('name', 'ASC')->get();
@endphp

<section class="calculate-section">
    <div class="container">
        <div class="cal-area text-center">
            <div class="cal-area-inner">
                <h3 class="title mb-3">{{ __($content->data_values->heading ?? '') }}</h3>
                <form class="cal-form">
                    <div class="cal-wrapper d-flex gap-3 align-items-center justify-content-center flex-wrap">
                        <div class="d-flex gap-3">
                            <div class="cal-select form-group">
                                <select class="form-select" name="miner">
                                    <option value="" disabled>@lang('Select Coin')</option>
                                    @foreach ($miners as $miner)
                                        <option data-currency_code="{{ strtoupper($miner->currency_code) }}" @selected($loop->first) data-plans="{{ $miner->activePlans }}" value="{{ $miner->id }}">{{ __($miner->name) }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="cal-select plans form-group">
                                <select class="revenue-calculate form-select">
                                    <option value="" disabled>@lang('Select Plan')</option>
                                </select>
                            </div>
                        </div>
                        <div class="revenue-area">
                            <span class="sub-title">@lang('Estimated Revenue')</span>
                            <h3 class="title">0</h3>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

@push('script')
    <script>
        'use strict';

        (function($) {

            const setRevenue = () => $('.revenue-area .title').text($(document).find('.revenue-calculate').find(':selected').val());

            const totalPeriodInDay = (time_limit, type) => {
                if (type == 0) {
                    return time_limit;
                } else if (type == 1) {
                    return time_limit * 30;
                } else if (type == 2) {
                    return time_limit * 365;
                }
            }

            $('select[name=miner]').on('change', function() {

                const plans = $(this).find(':selected').data('plans');
                const currency_code = $(this).find(':selected').data('currency_code');

                let output = `<select class="revenue-calculate form-select"> <option value="" selected disabled>@lang('Select Plan')</option>`;

                if (plans && plans.length != 0) {
                    $.each(plans, function(key, plan) {
                        let period = totalPeriodInDay(plan.period, plan.period_unit);
                        let per_day = 0;
                        if (plan.max_return_per_day) {
                            per_day = period * parseFloat(plan.min_return_per_day) + ' - ' + period * parseFloat(plan.max_return_per_day);
                        } else {
                            per_day = period * parseFloat(plan.min_return_per_day);
                        }

                        output += `<option value="${per_day} ${currency_code}" ${key==0 ? 'selected' : ''} > ${plan.title} </option>`;
                    });

                    output += '</select>'

                    $('.plans').html(output);
                }

                setRevenue();
            }).change();

            $(document).on('change', '.revenue-calculate', function() {
                setRevenue();
            });
        })(jQuery)
    </script>
@endpush
