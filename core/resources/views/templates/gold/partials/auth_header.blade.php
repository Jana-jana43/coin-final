@php
    if (gs('multi_language')) {
        $language = getLanguages();
        $default = getLanguages(true);
    }
@endphp
<header class="header dashboard-header" id="header">
    <div class="container">
        <nav class="navbar">
            <a class="navbar-brand logo" href="{{ route('home') }}"><img src="{{ siteLogo() }}" alt="@lang('image')"></a>

            <div class="d-flex flex-wrap gap-3 align-items-center justify-content-between ms-auto">
                @include('Template::partials.auth_menu_dropdown')

                <div class="sidenav-bar d-lg-none d-block">
                    <button class="sidenav-bar__icon">
                        <i class="las la-bars"></i>
                    </button>
                </div>
            </div>
        </nav>
    </div>
</header>
