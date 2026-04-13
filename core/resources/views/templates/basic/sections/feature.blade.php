@php
    $elements = getContent('feature.element');
    $elements = $elements->sortBy('sort_order')->chunk(ceil($elements->count() / 2));
@endphp

<section class="choose-section ptb-120">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center">
                <div class="section-header wow fadeInUp">
                    <h2 class="section-title text-white">{{ __($content->data_values->heading ?? '') }}</h2>
                    <span class="title-border"></span>
                    <p>{{ __($content->data_values->description ?? '') }}</p>
                </div>
            </div>
        </div>

        <div class="choose-item-area">
            @if (!blank($elements))
                <div class="row gy-4 justify-content-between">
                    <div class="col-lg-4 col-md-6">
                        <div class="d-flex flex-column gap-3 gap-lg-5 h-100">
                            @foreach ($elements[0] as $item)
                                <div class="choose-item d-flex gap-3 align-items-center flex-wrap wow fadeInUp" data-wow-delay="{{$loop->iteration * 0.2}}s">
                                    <div class="choose-icon">
                                        <img src="{{frontendImage('feature', $item->data_values->icon, '100x100')}}" alt="feature-icon">
                                    </div>
                                    <div class="flex-1">
                                        <h3 class="text-white text-sm-start text-center">{{ __($item->data_values->title) }}</h3>
                                        <p class="text-white text-sm-start text-center">{{ __($item->data_values->description) }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6 d-none d-lg-flex justify-content-center align-items-center">
                        <div class="choose-thumb wow fadeInUp" data-wow-delay="1s">
                            <img src="{{ frontendImage('feature', $content->data_values->feature_image ?? '', '375x375') }}" alt="feature-image">
                        </div>
                    </div>

                    @if (isset($elements[1]))
                        <div class="col-lg-4 col-md-6">
                            <div class="d-flex flex-column gap-3 gap-lg-5 h-100">
                                @foreach ($elements[1] as $item)
                                <div class="choose-item d-flex gap-3 align-items-center flex-wrap wow fadeInUp" data-wow-delay="{{$loop->iteration * 0.2}}s">
                                        <div class="choose-icon text-white ">
                                            <img src="{{frontendImage('feature', $item->data_values->icon, '100x100')}}" alt="feature-icon">
                                        </div>
                                        <div class="flex-1">
                                            <h3 class="text-white text-sm-start text-center">{{ __($item->data_values->title) }}</h3>
                                            <p class="text-white text-sm-start text-center">{{ __($item->data_values->description) }}</p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            @endif
        </div>
    </div>
</section>
