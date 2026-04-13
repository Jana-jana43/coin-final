<aside class="dashboard-menu">

    <button class="close-btn"><i class="la la-times"></i></button>

    <div class="dashboard-menu-header">
        <a href="{{ route('user.deposit.index') }}" class="payment-btn deposit"><i class="la la-wallet"></i>@lang('Deposit')</a>
        <a href="{{ route('user.withdraw') }}" class="payment-btn withdraw"> <i class="la la-wallet"></i> @lang('Withdraw')</a>
    </div>

    <ul>
        <li>
            <a href="{{ route('user.home') }}" @class(['active' => Route::is('user.home')])>
                <span class="menu-icon">
                    <x-icons.dashboard-icon/>
                </span>
               @lang('Dashboard')
            </a>
        </li>

        <li>
            <a href="{{ route('user.wallets') }}" @class(['active' => Route::is('user.wallets')])>
                <span class="menu-icon">
                    <x-icons.coin-wallets-icon/>
                </span>
                @lang('Coin Wallets')
            </a>
        </li>

        <li>
            <a href="{{ route('user.plans.purchased') }}" @class(['active' => Route::is('user.plans.purchased')])>
                <span class="menu-icon">
                    <x-icons.mining-tracks-icon/>
                </span>
                @lang('Mining Tracks')
            </a>
        </li>

        <li class="text-muted fs-14 pb-0">
            @lang('Report')
        </li>

        @if (gs('referral_system'))
            <li>
                <a href="{{ route('user.referral.log') }}" @class(['active' => Route::is('user.referral.log')])>
                    <span class="menu-icon">
                        <x-icons.referral-commissions-icon/>
                    </span>
                    @lang('Ref. Commissions')
                </a>
            </li>
        @endif

        <li>
            <a href="{{ route('user.deposit.history') }}" @class(['active' => Route::is('user.deposit.history')])>
                <span class="menu-icon">
                    <x-icons.deposit-history-icon/>
                </span>
                @lang('Deposit History')
            </a>
        </li>

        <li class="dashboard-menu__item">
            <a href="{{ route('user.orders') }}" @class(['active' => Route::is('user.orders')])>
                <span class="menu-icon">
                    <x-icons.orders-history-icon/>
                </span>
                @lang('Order History')
            </a>
        </li>

        <li>
            <a href="{{ route('user.withdraw.history') }}" @class(['active' => Route::is('user.withdraw.history')])>
                <span class="menu-icon">
                    <x-icons.withdrawals-log-icon/>
                </span>
                @lang('Withdrawals Log')
            </a>
        </li>

        <li>
            <a href="{{ route('user.transactions') }}" @class(['active' => Route::is('user.transactions')])>
                <span class="menu-icon">
                    <x-icons.transactions-icon/>
                </span>
                @lang('Transactions')
            </a>
        </li>

        <li class="text-muted fs-14 pb-0">@lang('Support')</li>

        <li>
            <a href="{{ route('ticket.open') }}" @class(['active' => Route::is('ticket.open')])>
                <span class="menu-icon">
                    <x-icons.open-support-ticket-icon/>
                </span>

                @lang('Open New Ticket')
            </a>
        </li>

        <li>
            <a href="{{ route('ticket.index') }}" @class(['active' => Route::is('ticket.index') || Route::is('ticket.view')])>
                <span class="menu-icon">
                    <x-icons.support-tickets-icon/>
                </span>
                @lang('Support Tickets')
            </a>
        </li>
    </ul>
</aside>
