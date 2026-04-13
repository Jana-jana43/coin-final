@php
    $content = getContent('plan.content', true);
    $miners = App\Models\Miner::with('activePlans')->whereHas('activePlans')->orderBy('name', 'ASC')->get();
@endphp

<section class="section ptb-120 {{ $className }}">
    <div class="container pricing-section">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center">
                <div class="section-header wow fadeInUp">
                    <h2 class="section-title">{{ __($content->data_values->heading ?? '') }}</h2>
                    <span class="title-border"></span>
                    <p>{{ __($content->data_values->description ?? '') }} </p>
                </div>
            </div>
        </div>
        @if (count($miners))
            @include('Template::partials.plan_card', ['miners' => $miners])
        @endif
    </div>
</section>
