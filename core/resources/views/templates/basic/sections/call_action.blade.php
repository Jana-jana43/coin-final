<section class="cta-section">
    <div class="container">
        <div class="cta-section-inner wow fadeInUp" data-wow-duration="1s" data-wow-delay="0.5s">
            <div class="d-flex gap-3 flex-wrap justify-content-center justify-content-lg-between align-items-center">
                <div class="call-to-action-content">
                    <h2 class="title">{{ __($content->data_values->heading ?? '') }}</h2>
                    <p>{{ __($content->data_values->description ?? '') }}</p>
                </div>
                <div class="call-to-action-btn">
                    <a class="cmn-btn" href="{{ $content->data_values->button_link ?? '#' }}">{{ __($content->data_values->button_text ?? '') }}</a>
                </div>
            </div>
        </div>
    </div>
</section>
