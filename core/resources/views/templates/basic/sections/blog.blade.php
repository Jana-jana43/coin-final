@php
    $content = getContent('blog.content', true);
    $blogs = getContent('blog.element', false, 6);
@endphp

<section class="section ptb-120 {{ $className }}">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center">
                <div class="section-header">
                    <h2 class="section-title">{{ __($content->data_values->heading ?? '') }}</h2>
                    <span class="title-border"></span>
                    <p>{{ __($content->data_values->description ?? '') }} </p>
                </div>
            </div>
        </div>
        @include('Template::partials.blogs')
    </div>
</section>
