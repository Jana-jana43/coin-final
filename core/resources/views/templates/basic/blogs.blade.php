@extends('Template::layouts.frontend')

@section('content')

    <section class="ptb-120">
        <div class="container">
            @include('Template::partials.blogs')
            <div class="mt-4 pagination-wrapper">
                {{ paginateLinks($blogs) }}
            </div>
        </div>
    </section>

    @include('Template::partials.sections')

@endsection

@push('style')
    <style>
        .pagination-wrapper .d-flex.justify-content-between.flex-fill {
            display: none !important;
        }

        .pagination-wrapper .flex-sm-fill.d-sm-flex.align-items-sm-center.justify-content-sm-between {
            display: flex !important;
            flex-wrap: wrap;
            gap: 12px;
            align-items: center;
            width: 100%;
            justify-content: space-between;
        }
    </style>
@endpush
