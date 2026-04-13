@php
    $elements = getContent('about.element');
@endphp
<section class="section ptb-120 {{ $className }}">
    <div class="container about-section">
        <div class="row gy-5 justify-content-center justify-content-lg-between flex-wrap-reverse">
            <div class="col-lg-5 col-6 d-lg-block">
                <div class="about-thumb wow slideInLeft d-flex justify-content-center align-items-center h-100">
                    <img src="{{ frontendImage('about', $content->data_values?->image??'', '409x535') }}" alt="about-section-image">
                </div>
            </div>
            <div class="col-lg-6">
                <div class="position-relative wow slideInRight">
                    <h2 class="section-title">{{ __($content->data_values->heading??'') }}</h2>
                    <span class="title-border"></span>
                </div>
                <div class="about-content wow slideInRight">
                    <p>{{ __($content->data_values->description??'') }}</p>
                    <div class="about-item-area">
                        @foreach ($elements as $item)
                            <div class="about-item d-flex align-items-center gap-3 wow fadeInUp" data-wow-delay="0.5s">
                                <div class="about-icon flex-shrink-0">
                                    @php echo $item->data_values->icon @endphp
                                </div>
                                <div class="about-details flex-grow-1">
                                    <h3 class="title">{{ __($item->data_values->title??'') }}</h3>
                                    <p>{{ __($item->data_values->description??'') }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
