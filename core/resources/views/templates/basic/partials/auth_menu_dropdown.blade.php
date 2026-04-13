<div class="dropdown user-dropdown">
    <button class="dropdown-btn" type="button" data-bs-toggle="dropdown" aria-expanded="false">
        <span class="user-icon">
            <x-icons.user-icon />
        </span>
        @lang('My Account')
        <span class="toggle-icon"><i class="las la-angle-down"></i></span>
    </button>
    <ul class="dropdown-menu">
        <li class="dropdown-item">
            <a href="{{ route('user.home') }}" @class(['active' => Route::is('user.home')])>
                <span class="menu-icon"><x-icons.dashboard-icon /></span>
                @lang('Dashboard')
            </a>
        </li>
        @if (gs('referral_system'))
            <li class="dropdown-item">
                <a href="{{ route('user.referral') }}" @class(['active' => Route::is('user.referral')])>
                    <span class="menu-icon"><x-icons.my-referrals-icon /></span>
                    @lang('My Referrals')
                </a>
            </li>
        @endif
        <li class="dropdown-item">
            <a href="{{ route('user.profile.setting') }}" @class(['active' => Route::is('user.profile.setting')])>
                <span class="menu-icon"><x-icons.user-profile-icon /></span>
                @lang('My Profile')
            </a>
        </li>
        <li class="dropdown-item">
            <a href="{{ route('user.change.password') }}" @class(['active' => Route::is('user.change.password')])>
                <span class="menu-icon"><x-icons.change-password-icon /></span>
                @lang('Change Password')
            </a>
        </li>
        <li class="dropdown-item">
            <a href="{{ route('user.twofactor') }}" @class(['active' => Route::is('user.twofactor')])>
                <span class="menu-icon"><x-icons.2fa-security-icon /></span>
                @lang('2FA Security')
            </a>
        </li>

        <li class="dropdown-item">
            <a href="{{ route('user.badge') }}" @class(['active' => Route::is('user.badge')])>
                <span class="menu-icon"><x-icons.user-achievements-icon /></span>
                @lang('Achievements')
            </a>
        </li>

        <li class="dropdown-item">
            <a href="{{ route('user.logout') }}">
                <span class="menu-icon"><x-icons.logout-icon /></span>
                @lang('Logout')
            </a>
        </li>
    </ul>
</div>
