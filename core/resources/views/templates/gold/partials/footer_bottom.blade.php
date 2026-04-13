@php
    $socialElement = getContent('social_icon.element', false, null, true);
@endphp
<div class="bottom-footer section-bg">
    <div class="container">
        <div class="flex-between gap-3">
            <ul class="social-list">
                @foreach ($socialElement as $social)
                    <li class="social-list__item">
                        <a href="{{ $social->data_values->url ?? '' }}" class="social-list__link flex-center">
                            @php
                                echo $social->data_values->social_icon ?? '';
                            @endphp
                        </a>
                    </li>
                @endforeach
            </ul>
            <p class="bottom-footer__text"> &copy; @lang('Copyright') {{ date('Y') }} . @lang('All rights reserved').</p>
        </div>
    </div>
</div>
