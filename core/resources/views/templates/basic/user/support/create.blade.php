@extends('Template::layouts.master')
@section('content')
    <div class="row justify-content-center gy-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('ticket.store') }}" enctype="multipart/form-data" method="post">
                        @csrf
                        <div class="row gy-4">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">@lang('Subject')</label>
                                    <input class="form-control" name="subject" required type="text" value="{{ old('subject') }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">@lang('Priority')</label>
                                    <select class="form-select form-control" name="priority" required>
                                        <option @selected(old('priority' == 3)) value="3">@lang('High')</option>
                                        <option @selected(old('priority' == 2)) value="2">@lang('Medium')</option>
                                        <option @selected(old('priority' == 1)) value="1">@lang('Low')</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-group">
                                    <label class="form-label">@lang('Message')</label>
                                    <textarea class="form-control" id="inputMessage" name="message" required rows="6">{{ old('message') }}</textarea>
                                </div>
                            </div>

                            <div class="col-md-12">
                                <button type="button" class="btn btn--light addAttachment mb-2"> <i class="la la-plus"></i> @lang('Add Attachment') </button>


                                <p class="mb-3 text-muted user-select-none mb-2">
                                    <i class="la la-info-circle"></i> @lang('Max 5 files can be uploaded | Maximum upload size is ' . convertToReadableSize(ini_get('upload_max_filesize')) . ' | Allowed File Extensions: .jpg, .jpeg, .png, .pdf, .doc, .docx')
                                </p>

                                <div class="row fileUploadsContainer gy-3">
                                </div>
                            </div>
                        </div>


                        <button class="btn btn--base w-100 mt-3" type="submit"><i class="fa fa-paper-plane"></i>&nbsp;@lang('Submit')</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('style')
    <style>
        .input-group-text:focus {
            box-shadow: none !important;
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
                                <button type="button" class="input-group-text removeFile bg--danger border--danger"><i class="fas fa-times"></i></button>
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
