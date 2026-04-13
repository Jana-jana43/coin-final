@extends('Template::layouts.frontend')
@section('content')
    <div class="ptb-80">
        <div class="container">
            <div class="wb-break-all">@php echo $policy->data_values->description @endphp</div>
        </div>
    </div>
@endsection
