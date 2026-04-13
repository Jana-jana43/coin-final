@extends('Template::layouts.' . $layout)

@section('content')

    <div @class(['ptb-80 container' => $layout == 'frontend'])>
        <div class="row justify-content-center">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header d-flex gap-2 justify-content-between align-items-center flex-wrap-reverse">

                        <div class="d-flex gap-1 flex-wrap">
                            <span>
                                @php echo $myTicket->statusBadge; @endphp
                            </span>
                            <h5 class="card-title mb-0">
                                [@lang('Ticket')#{{ $myTicket->ticket }}] {{ $myTicket->subject }}
                            </h5>
                        </div>

                        @if ($myTicket->status != Status::TICKET_CLOSE && $myTicket->user)
                            <button class="btn btn--light close-button fw-semibold confirmationBtn ms-auto" data-action="{{ route('ticket.close', $myTicket->id) }}" data-question="@lang('Are you sure to close this ticket?')" type="button"><i class="la la-times-circle"></i> @lang('Close Ticket')
                            </button>
                        @endif
                    </div>

                    <div class="card-body">
                        <form method="post" class="disableSubmission" action="{{ route('ticket.reply', $myTicket->id) }}" enctype="multipart/form-data">
                            @csrf
                            <div class="row gy-3 justify-content-between">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label>@lang('Your Reply')</label>
                                        <textarea name="message" class="form-control form--control" rows="4" required>{{ old('message') }}</textarea>
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="d-flex flex-wrap justify-content-between align-items-center mb-2 gap-3">
                                        <button type="button" class="btn btn--light addAttachment"> <i class="la la-plus"></i> @lang('Add Attachment') </button>
                                        <button class="btn btn--base" type="submit">
                                            <i class="la la-reply"></i> @lang('Reply')
                                        </button>
                                    </div>


                                    <p class="mb-3 text-muted user-select-none mb-2">
                                        <i class="la la-info-circle"></i> @lang('Max 5 files can be uploaded | Maximum upload size is ' . convertToReadableSize(ini_get('upload_max_filesize')) . ' | Allowed File Extensions: .jpg, .jpeg, .png, .pdf, .doc, .docx')
                                    </p>

                                    <div class="row fileUploadsContainer gy-3">
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="row gy-4 mt-4">
                    @foreach ($messages as $message)
                        <div class="col-12">
                            @if ($message->admin_id == 0)
                                <div class="ticket-reply">
                                    <div class="row">
                                        <div class="col-md-3 border-end text-end">
                                            <h5 class="my-3">{{ $message->ticket->fullname }}</h5>
                                        </div>
                                        <div class="col-md-9">
                                            <p class="text-muted fw-bold my-3">
                                                @lang('Posted on') {{ $message->created_at->format('l, dS F Y @ H:i') }}</p>
                                            <p>{{ $message->message }}</p>
                                            @if ($message->attachments->count() > 0)
                                                <div class="mt-2 d-flex gap-2 flex-wrap">
                                                    @foreach ($message->attachments as $k => $image)
                                                        <a class="me-3" href="{{ route('ticket.download', encrypt($image->id)) }}"><i class="la la-file"></i> @lang('Attachment') {{ ++$k }} </a>
                                                    @endforeach
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @else
                                <div class="ticket-reply admin">
                                    <div class="row">
                                        <div class="col-md-3 border-end text-end">
                                            <h5 class="my-3">{{ $message->admin->name }}</h5>
                                            <p class="lead text-muted">@lang('Staff')</p>
                                        </div>
                                        <div class="col-md-9">
                                            <p class="text-muted fw-bold my-3">
                                                @lang('Posted on') {{ $message->created_at->format('l, dS F Y @ H:i') }}
                                            </p>
                                            <p>{{ $message->message }}</p>
                                            @if ($message->attachments->count() > 0)
                                                <div class="mt-2">
                                                    @foreach ($message->attachments as $k => $image)
                                                        <a class="me-3" href="{{ route('ticket.download', encrypt($image->id)) }}"><i class="fa fa-file"></i> @lang('Attachment')
                                                            {{ ++$k }} </a>
                                                    @endforeach
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>

            </div>
        </div>
    </div>

    <x-confirmation-modal />
@endsection
@push('style')
    <style>
        .ticket-reply {
            border: 1px solid hsl(var(--base));
            background-color: hsl(var(--base) / 0.02);
            padding: 20px;
            border-radius: 3px;
        }

        .ticket-reply.admin {
            border: 1px solid hsl(var(--secondary) / 0.3);
            background-color: hsl(var(--secondary) / 0.02);
        }
    </style>
@endpush

@push('script')
    <script>
        (function($) {
            "use strict";
            var fileAdded = 0;
            $('.addAttachment').on('click', function() {
                fileAdded++;
                if (fileAdded == 5) {
                    $(this).attr('disabled', true)
                }

                $(".fileUploadsContainer").append(`
                    <div class="col-lg-4 col-md-12 removeFileInput">
                        <div class="form-group">
                            <div class="input-group">
                                <input type="file" name="attachments[]" class="form-control" accept=".jpeg,.jpg,.png,.pdf,.doc,.docx" required>
                                <button type="button" class="input-group-text removeFile bg--danger border--danger"><i class="las la-times"></i></button>
                            </div>
                        </div>
                    </div>
                `);
            });

            $(document).on('click', '.removeFile', function() {
                $('.addAttachment').removeAttr('disabled', true)
                fileAdded--;
                $(this).closest('.removeFileInput').remove();
            });
        })(jQuery);
    </script>
@endpush
