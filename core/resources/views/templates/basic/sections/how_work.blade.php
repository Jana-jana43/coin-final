@php
    $content = getContent('how_work.content', true);
    $elements = getContent('how_work.element', false, null, true);
@endphp

<section class="section ptb-120 {{ $className }}">
    <div class="container how-works-section">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center">
                <div class="section-header wow fadeInUp">
                    <h2 class="section-title">{{ __($content->data_values->heading ?? '') }}</h2>
                    <span class="title-border"></span>
                    <p>{{ __($content->data_values->description ?? '') }}</p>
                </div>
            </div>
        </div>
        <div class="work-content-area justify-content-center">
            <div class="row gy-4 justify-content-between">
                @foreach ($elements as $item)
                    <div class="col-xl-3 col-sm-6">
                        <div class="work-item-area wow fadeInUp" data-wow-delay="{{ 0.2 * $loop->iteration }}s">
                            <div class="work-item d-flex flex-wrap flex-column align-items-center gap-2 gap-sm-4 ">
                                <div class="work-icon">
                                    {{ __($loop->iteration) }}
                                    @php echo $item->data_values->icon ?? '' @endphp
                                </div>
                                <div class="work-details work-details--style text-center">
                                    <h3 class="title">{{ __($item->data_values->title ?? '') }}</h3>
                                    <p>{{ __($item->data_values->description ?? '') }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
