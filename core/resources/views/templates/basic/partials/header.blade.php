@php
    $contactCaption = getContent('contact_us.content', true);
    $pages = App\Models\Page::where('is_default', Status::NO)->where('tempname', activeTemplateName())->get();
    $socials = getContent('social_icon.element');

    if (gs('multi_language')) {
        $language = getLanguages();
        $default = getLanguages(true);
    }
@endphp

<header class="header-section">
    <div class="header">
        <div class="header-bottom-area">
            <div class="container">
                <div class="header-menu-content">
                    <nav class="navbar navbar-expand-lg justify-content-between p-0">
                        {{-- Site Logo --}}
                        <a class="site-logo site-title" href="{{ route('home') }}">
                            <img src="{{ siteLogo() }}" alt="@lang('site-logo')">
                        </a>

                        {{-- Mobile Toggle --}}
                        <div class="d-flex gap-3 justify-content-between">
                            @if (gs('multi_language'))
                                <div class="dropdown d-lg-none d-block ">
                                    @include('Template::partials.language-dropdown', ['language' => $language, 'default' => $default])
                                </div>
                            @endif

                            <button type="button" class="primary-menu-button header-button d-flex d-lg-none" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent">
                                <span></span>
                                <span></span>
                                <span></span>
                            </button>
                        </div>

                        {{-- Navigation Menu --}}
                        <div class="collapse navbar-collapse justify-content-lg-center" id="navbarSupportedContent">
                            <ul class="navbar-nav main-menu ml-auto mr-auto">
                                <li><a href="{{ route('home') }}">@lang('Home')</a></li>

                                @foreach ($pages as $item)
                                    <li><a href="{{ route('pages', ['slug' => $item->slug]) }}" class="{{ menuActive('pages', null, $item->slug) }}">{{ __($item->name) }}</a></li>
                                @endforeach

                                <li><a href="{{ route('plans') }}" class="{{ menuActive('plans') }}">@lang('Mining Plans')</a></li>
                                <li><a href="{{ route('blog') }}" class="{{ menuActive('blog*') }}">@lang('Blog')</a></li>
                                <li><a href="{{ route('contact') }}" class="{{ menuActive('contact') }}">@lang('Contact')</a></li>

                                @auth
                                    <li class="d-flex d-lg-none d-block flex-wrap gap-2">
                                        @include('Template::partials.auth_menu_dropdown')
                                    </li>
                                @else
                                    <li class="d-flex d-lg-none d-block flex-wrap gap-2">
                                        <a class="cmn-btn" href="{{ route('user.register') }}">@lang('Register')</a>
                                        <a class="cmn-btn-active" href="{{ route('user.login') }}">@lang('Login')</a>
                                    </li>
                                @endauth
                            </ul>
                        </div>

                        <div class="header-right-info d-lg-flex gap-3 d-none">
                            {{-- Desktop Language Switcher + Auth Buttons --}}
                            @if (gs('multi_language'))
                                <div class="dropdown ">
                                    @include('Template::partials.language-dropdown', ['language' => $language, 'default' => $default])
                                </div>
                            @endif

                            @guest
                                @if (gs('registration'))
                                    <a class="cmn-btn" href="{{ route('user.register') }}">@lang('Register')</a>
                                @endif
                                <a class="cmn-btn-active" href="{{ route('user.login') }}">@lang('Login')</a>
                            @else
                                @include('Template::partials.auth_menu_dropdown')
                            @endguest
                        </div>
                    </nav>
                </div>
            </div>
        </div>
    </div>
</header>
