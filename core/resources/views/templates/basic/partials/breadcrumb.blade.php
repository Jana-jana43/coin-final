@php
    $breadcrumb = getContent('breadcrumb.content', true);
@endphp

<section class="site-breadcrumb bg-overlay-primary bg_img" data-background="{{ frontendImage('breadcrumb', $breadcrumb->data_values->breadcrumb_image ?? '', '1920x280') }}">
    <div class="container">
        <div class="row justify-content-center align-items-center">
            <div class="col-lg-10 text-center">
                <h2 class="title mb-0">{{ __($pageTitle) }}</h2>
            </div>
        </div>
    </div>
</section>
