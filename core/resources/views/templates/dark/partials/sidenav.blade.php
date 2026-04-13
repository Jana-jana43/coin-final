<aside class="dashboard-sidebar-menu">

    <button class="dashboard-sidebar__close-icon  d-lg-none d-block">
        <i class="las la-times"></i>
    </button>

    <ul class="dashboard-menu">
        <li class="dashboard-menu__item">
            <a href="{{ route('user.home') }}" @class(['dashboard-menu__link', menuActive('user.home')])>
                <span class="dashboard-menu__link-icon"><x-icons.dashboard-icon/></span>
                @lang('Dashboard')
            </a>
        </li>

        <li class="dashboard-menu__item">
            <a href="{{ route('user.wallets') }}" @class(['dashboard-menu__link', menuActive('user.wallets')])>
                <span class="dashboard-menu__link-icon"><x-icons.coin-wallets-icon/></span>
                @lang('Coin Wallets')
            </a>
        </li>

        <li class="dashboard-menu__item">
            <a href="{{ route('user.plans.purchased') }}" @class(['dashboard-menu__link', menuActive('user.plans.purchased')])>
                <span class="dashboard-menu__link-icon"><x-icons.mining-tracks-icon/></span>
                @lang('Mining Tracks')
            </a>
        </li>

        <li class="dashboard-menu__item">
            <a href="{{ route('user.deposit.index') }}" @class(['dashboard-menu__link', menuActive('user.deposit.index')])>
                <span class="dashboard-menu__link-icon"><x-icons.deposit-money-icon/></span>
                @lang('Deposit Money')
            </a>
        </li>

        <li class="dashboard-menu__item">
            <a href="{{ route('user.withdraw') }}" @class(['dashboard-menu__link', menuActive('user.withdraw')])>
                <span class="dashboard-menu__link-icon"><x-icons.withdraw-money-icon/></span>
                @lang('Withdraw Money')
            </a>
        </li>

        <li class="text-muted fs--14 mt-2">
            @lang('Report')
        </li>

        @if (gs('referral_system'))
            <li class="dashboard-menu__item">
                <a href="{{ route('user.referral.log') }}" @class(['dashboard-menu__link', menuActive('user.referral.log')])>
                    <span class="dashboard-menu__link-icon"> <x-icons.referral-commissions-icon/></span>
                    @lang('Ref. Commissions')
                </a>
            </li>
        @endif

        <li class="dashboard-menu__item">
            <a href="{{ route('user.deposit.history') }}" @class(['dashboard-menu__link', menuActive('user.deposit.history')])>
                <span class="dashboard-menu__link-icon"><x-icons.deposit-history-icon/></span>
                @lang('Deposit History')
            </a>
        </li>

        <li class="dashboard-menu__item">
            <a href="{{ route('user.orders') }}" @class(['dashboard-menu__link', menuActive('user.orders')])>
                <span class="dashboard-menu__link-icon"><x-icons.orders-history-icon/></span>
                @lang('Order History')
            </a>
        </li>

        <li class="dashboard-menu__item">
            <a href="{{ route('user.withdraw.history') }}" @class(['dashboard-menu__link', menuActive('user.withdraw.history')])>
                <span class="dashboard-menu__link-icon"><x-icons.withdrawals-log-icon/></span>
                @lang('Withdrawals Log')
            </a>
        </li>

        <li class="dashboard-menu__item">
            <a href="{{ route('user.transactions') }}" @class(['dashboard-menu__link', menuActive('user.transactions')])>
                <span class="dashboard-menu__link-icon"><x-icons.transactions-icon/></span>
                @lang('Transactions')
            </a>
        </li>


        <li class="text-muted fs--14 mt-2">@lang('Support')</li>

        <li class="dashboard-menu__item">
            <a href="{{ route('ticket.open') }}" @class(['dashboard-menu__link', menuActive('ticket.open')])>
                <span class="dashboard-menu__link-icon"><x-icons.open-support-ticket-icon/></span>
                @lang('Open Support Ticket')
            </a>
        </li>

        <li class="dashboard-menu__item">
            <a href="{{ route('ticket.index') }}" @class([
                'dashboard-menu__link',
                menuActive(['ticket.index', 'ticket.view']),
            ])>
                <span class="dashboard-menu__link-icon"><x-icons.support-tickets-icon/></span>
                @lang('Support Tickets')
            </a>
        </li>
    </ul>
</aside>
