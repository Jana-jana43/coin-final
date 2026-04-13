<button type="button" class="language-dropdown-btn d-flex gap-2 justify-content-between align-items-center" data-bs-toggle="dropdown">
    <span class="language-content">
        <span class="language_flag">
            <img src="{{ getImage(getFilePath('language') . '/' . $default->image, getFileSize('language')) }}" alt="{{ $default->name }}">
        </span>
        <span class="language_text_select">{{ __($default->name) }}</span>
    </span>
    <span class="collapse-icon"><i class="las la-angle-down"></i></span>
</button>

<ul class="dropdown-menu langList">
    @foreach ($language->where('code', '!=', $default->code) as $lang)
        <li>
            <a href="{{ route('lang', $lang->code) }}" class="language-list">
                <span class="language_flag">
                    <img src="{{ getImage(getFilePath('language') . '/' . $lang->image, getFileSize('language')) }}" alt="{{ $lang->name }}">
                </span>
                <span class="language_text">{{ __($lang->name) }}</span>
            </a>
        </li>
    @endforeach
</ul>
