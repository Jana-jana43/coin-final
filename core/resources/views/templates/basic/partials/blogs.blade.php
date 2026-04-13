<div class="row gy-5">
    @foreach ($blogs as $blog)
        <div class="col-lg-4 col-sm-6">
            <div class="blog-item wow fadeInUp" data-wow-delay="{{$loop->iteration * 0.1}}s" data-wow-delay="0.5s">
                <div class="blog-thumb">
                    <img src="{{ frontendImage('blog', 'thumb_' . $blog->data_values->blog_image ?? '', '318x212') }}" alt="{{ __($blog->data_values->title ?? '') }}">
                    <div class="overlay-date">{{ strtoupper(showDateTime($blog->created_at, 'd M')) }}</div>
                </div>
                <div class="blog-content">
                    <h3 class="title"><a href="{{ route('blog.details', $blog->slug) }}">{{ __($blog->data_values->title ?? '') }}</a></h3>
                    <p> @php echo strLimit(strip_tags($blog->data_values->description ?? ''), 180) @endphp</p>
                    <div class="blog-btn">
                        <a class="custom-btn" href="{{ route('blog.details', $blog->slug) }}">@lang('Read More')</a>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>
