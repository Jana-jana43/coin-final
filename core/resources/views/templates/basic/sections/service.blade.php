@php
    $elements = getContent('service.element');
@endphp

<section class="section ptb-120 {{ $className }}">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center">
                <div class="section-header wow fadeInUp">
                    <h2 class="section-title">{{ __($content->data_values->heading ?? '') }}</h2>
                    <span class="title-border"></span>
                    <p>{{ __($content->data_values->description ?? '') }} </p>
                </div>
            </div>
        </div>

        <div class="row gy-4">
            @foreach ($elements as $item)
                <div class="col-lg-4 col-md-6 col-sm-6 ">
                    <div class="service-item text-center wow fadeInUp" data-wow-delay="{{ 0.2 * $loop->iteration }}s">
                        <div class="service-icon">
                            <img src="{{ frontendImage('service', $item->data_values->icon ?? '', '100x100') }}">
                        </div>
                        <div class="service-content">
                            <h3 class="title">{{ __($item->data_values->title ?? '') }}</h3>
                            <p>{{ __($item->data_values->description ?? '') }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
