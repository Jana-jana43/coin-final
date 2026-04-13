@extends('Template::layouts.frontend')

@section('content')
    <section class="section pricing-section ptb-80">
        <div class="container">
            @include('Template::partials.plan_card', ['miners' => $miners])
        </div>
    </section>

    @include('Template::partials.sections')
@endsection

@push('style')
    <style>
        .tab-scroll-wrapper {
            margin-top: -40px;
        }
    </style>
@endpush
