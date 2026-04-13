@extends('Template::layouts.master')

@section('content')
    <div class="row gy-4">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <div class="form-group">
                        <div class="d-flex justify-content-between">
                            <label class="form-label">
                                @lang('Referral Link')</span>
                            </label>

                            @if (auth()->user()->referrer)
                            <span class="text-info">@lang('You are referred by') {{ auth()->user()->referrer?->fullname }}</span>
                            @endif
                        </div>

                        <div class="input-group">
                            <input class="form-control referralURL" name="text" type="text" value="{{ route('home') }}?reference={{ auth()->user()->username }}" readonly>
                            <button class="input-group-text copyBoard" id="copyBoard"> <i class="la la-copy"></i> </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @if ($user->allReferrals->count() > 0 && $maxLevel > 0)
            <div class="col-12">
                <div class="row justify-content-center">
                    <div class="col-lg-12">
                        <h5>@lang('My Referees')</h5>
                        <div class="treeview-container">
                            <ul class="treeview">
                                <li class="items-expanded"> {{ $user->fullname }} ( {{ $user->username }} )
                                    @include('Template::partials.under_tree', ['user' => $user, 'layer' => 0, 'isFirst' => true])
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
@endsection

@push('style-lib')
    <link type="text/css" href="{{ asset('assets/global/css/jquery.treeView.css') }}" rel="stylesheet">
@endpush
@push('script')
    <script src="{{ asset('assets/global/js/jquery.treeView.js') }}"></script>
    <script>
        (function($) {
            "use strict";

            $('.treeview').treeView();
            $('.copyBoard').click(function() {
                var copyText = document.getElementsByClassName("referralURL");
                copyText = copyText[0];
                copyText.select();
                copyText.setSelectionRange(0, 99999);

                /*For mobile devices*/
                document.execCommand("copy");
            });
        })(jQuery);
    </script>
@endpush

@push('style')
    <style>
        .input-group input {
            padding-left: 15px !important;
        }

        .form-control:disabled,
        .form-control[readonly] {
            background: #fff !important;
        }
    </style>
@endpush
