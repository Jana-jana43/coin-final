@extends('Template::layouts.frontend')

@section('content')
    @php
        $content = getContent('contact_us.content', true);
        $elements = getContent('contact_us.element');
    @endphp

    <section class="contact-section ptb-120 d-flex flex-column gap-6">
        <div class="container">
            <div class="row justify-content-center justify-content-lg-between">
                <div class="col-xl-6 col-lg-6 col-md-10">
                    <h1>{{ __($content->data_values->heading ?? '') }}</h1>
                    <p class="mb-4">@php echo $content->data_values->description ?? ''; @endphp</p>

                    <div class="contact-thumb wow slideInLeft d-lg-block d-none">
                        <img src="{{ frontendImage('contact_us', $content?->data_values?->image ??'', '618x406') }}" alt="">
                    </div>
                </div>
                <div class="col-xl-5 col-lg-6 col-md-10">
                    <div class="wow slideInRight">
                        <h3 class="title">{{ __($content->data_values->form_heading ?? '') }}</h3>
                        <span class="title-border"></span>
                        <form class="verify-gcaptcha" method="POST">
                            @csrf
                            <div class="row gy-3 justify-content-center">
                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <label class="form-label">@lang('Name')</label>
                                        <input class="form-control" name="name" type="text" value="{{ old('name', isset($user->fullname) ? $user->fullname : '') }}" @if (isset($user) && $user->profile_complete) readonly @endif required>
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <label class="form-label">@lang('Email')</label>
                                        <input class="form-control" name="email" type="email" value="{{ old('email', isset($user->email) ? $user->email : '') }}" @if (isset($user) && $user->profile_complete) readonly @endif required>
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <label class="form-label">@lang('Subject')</label>
                                        <input class="form-control" name="subject" type="text" value="{{ old('subject') }}" required>
                                    </div>
                                </div>

                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <label class="form-label">@lang('Message')</label>
                                        <textarea class="form-control" name="message" rows="3" required>{{ old('message') }}</textarea>
                                    </div>
                                </div>
                                <x-captcha />
                            </div>

                            <button class="cmn-btn w-100 mt-4" id="recaptcha" type="submit">@lang('Submit')</button>
                        </form>
                    </div>
                </div>
            </div>
            <div class="contact-info-area mt-5">
                <div class="container">
                    <div class="contact-info-item-area">
                        <div class="row gy-4 justify-content-center justify-content-lg-start">
                            @foreach ($elements as $element)
                                <div class="col-lg-4 col-md-10">
                                    <div class="contact-info-item wow fadeInUp">

                                        <div class="contact-icon">
                                            @if (isset($element->data_values->icon))
                                                @php echo $element->data_values->icon @endphp
                                            @endif
                                        </div>

                                        <div class="contact-description">
                                            <span class="title">{{ __($element->data_values->title ?? '') }}</span>
                                            <p>{{ __($element->data_values->content ?? '') }}</p>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    @include('Template::partials.sections')
@endsection
