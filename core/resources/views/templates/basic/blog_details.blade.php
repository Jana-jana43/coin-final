@extends('Template::layouts.frontend')
@section('content')
    <!-- blog-section start -->
    <section class="ptb-120">
        <div class="container">
            <div class="blog-details-container">
                <div class="blog-details">
                    <div class="blog-details__header">
                        <h3 class="blog-title">{{ $blog->data_values->title ?? '' }}</h3>
                        <span class="blog-date"><i class="la la-clock"></i> {{ showDateTime($blog->created_at, 'd F Y') }}</span>
                    </div>

                    <div class="blog-thumb">
                        <img src="{{ frontendImage('blog', $blog->data_values->blog_image ?? '', '708x472') }}" alt="Blog">
                    </div>

                    <div class="blog-content">
                        @php echo $blog->data_values->description ?? '' @endphp
                    </div>

                    <div class="follow-us d-flex align-items-center flex-wrap gap-2 mt-3">
                        <h4 class="follow-title me-2 mb-0"> @lang('Share On') </h4>
                        <ul class="social-list">
                            <li class="social-list__item">
                                <a class="social-list__link" href="http://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}"><i class="lab la-facebook-f"></i></a>
                            </li>

                            <li class="social-list__item">
                                <a class="social-list__link" href="https://twitter.com/intent/tweet?text=my share text&amp;url={{ urlencode(url()->current()) }}"><i class="lab la-twitter"></i></a>
                            </li>

                            <li class="social-list__item">
                                <a class="social-list__link" href="http://www.linkedin.com/shareArticle?mini=true&amp;url={{ urlencode(url()->current()) }}"><i class="lab la-linkedin-in"></i></a>
                            </li>

                            <li class="social-list__item">
                                <a class="social-list__link" href="https://www.instagram.com/?url={{ urlencode(url()->current()) }}"><i class="lab la-instagram"></i></a>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="fb-comments" data-href="{{ url()->current() }}" data-width="" data-numposts="5"></div>
                <div class="blog-details__sidebar">
                    <h4 class="blog-details__sidebar-title">@lang('Latest Blogs')</h4>

                    <div class="d-flex flex-column gap-4">
                        @foreach ($latestBlogs as $latestBlog)
                            <div class="latest-blog">
                                <div class="latest-blog__thumb">
                                    <a href="{{ route('blog.details', $latestBlog->slug) }}">
                                        <img src="{{ frontendImage('blog', 'thumb_' . $latestBlog->data_values->blog_image ?? '', '420x280') }}" alt="{{ $latestBlog->slug }}">
                                    </a>
                                </div>
                                <div class="latest-blog__content">
                                    <h5 class="title"><a href="{{ route('blog.details', $latestBlog->slug) }}">{{ __($latestBlog->data_values->title ?? '') }}</a></h5>

                                    <span class="blog-date d-block"> <i class="la la-clock"></i> {{ showDateTime($latestBlog->created_at, $format = 'd F, Y') }}</span>

                                    <div class="short_description"><p>@php echo strLimit(strip_tags($blog->data_values->description ?? ''), 180) @endphp</p> <a class="text--base" href="{{ route('blog.details', $latestBlog->slug) }}">@lang('Read More')</a></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- blog-section end -->
@endsection

@push('style')
    <style>
        body {
            background-color: #f7f7f7;
        }
    </style>
@endpush
