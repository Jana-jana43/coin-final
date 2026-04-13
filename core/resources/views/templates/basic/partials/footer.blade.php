@php
    $footer = getContent('footer.content', true);
    $contact = getContent('contact_us.content', true);
    $socials = getContent('social_icon.element');
    $footerElements = getContent('footer.element');
@endphp

<footer class="footer-section ptb-80">
    <div class="container">
        <div class="footer-area d-flex gap-5 flex-wrap justify-content-between">
            <div class="footer-widget description">
                <h4 class="widget-title">{{ __($footer->data_values->heading ?? '') }}</h4>
                <p>{{ __($footer->data_values->description ?? '') }}</p>
            </div>

            @foreach ($footerElements->where('parent_id', null)->sortBy('sort_order') as $item)
                <div class="footer-widget">
                    @isset($item->data_values->title)
                        <h4 class="widget-title">{{ __($item->data_values->title) }}</h4>
                    @endisset
                    <ul class="footer-list">
                        @foreach ($footerElements->where('parent_id', $item->id)->sortBy('sort_order') as $footerItem)
                            <li>
                                <a href="{{ isURL($footerItem->data_values->link) ? $footerItem->data_values->link : url($footerItem->data_values->link) }}" @if (isURL($footerItem->data_values->link)) target="_blank" rel="noopener noreferrer" @endif>
                                    {{ __($footerItem->data_values->name) }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endforeach

            <div class="footer-widget description">
                <h4 class="widget-title">{{ __($footer->data_values->social_links_header ?? '') }}</h4>
                <ul class="footer-social d-flex gap-3">
                    @foreach ($socials as $item)
                        <li><a href="{{ $item->data_values->url ?? '#' }}" target="_blank">@php echo $item->data_values->social_icon ?? '' @endphp</a></li>
                    @endforeach
                </ul>
                <p class="mt-2">@php echo $footer->data_values->social_description ?? '' @endphp</p>
            </div>
        </div>
    </div>
</footer>
