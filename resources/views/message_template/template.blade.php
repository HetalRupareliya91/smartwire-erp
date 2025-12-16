@extends('layout.app')

@section('title', 'Create Message Template')

@section('content')
<div class="content">
    <div class="page-header">
        <h4>Create Message Template</h4>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form id="createTemplateForm">
        @csrf

        <div class="form-group">
            <label>Template Type</label>
             <input type="text" name="template_type" class="form-control" required>
        </div>

        <div class="form-group">
            <label>Title</label>
            <input type="text" name="title" class="form-control" required>
        </div>

        <div class="form-group">
            <label>Message Body</label>
            <textarea name="message_body" id="editor" class="form-control"></textarea>
        </div>

        <button type="submit" class="btn btn-submit">
            Save Template
        </button>
        <a href="{{ route('message_template.all_message_template') }}" class="btn btn-cancel">Cancel</a></br>
    </form>
</div>
@endsection

@push('js')
<script>
$(document).ready(function () {

    var authToken = localStorage.getItem("authToken");
    const selectedSubAdminId = localStorage.getItem('selectedSubAdminId');

    CKEDITOR.replace('editor');

    $('#createTemplateForm').on('submit', function (e) {
        e.preventDefault();

        // Update CKEditor textarea
        for (instance in CKEDITOR.instances) {
            CKEDITOR.instances[instance].updateElement();
        }

        let formData = new FormData(this);

        if (selectedSubAdminId) {
            formData.append('sub_admin_id', selectedSubAdminId);
        }

        $.ajax({
            url: "/api/add-message-template",
            type: "POST",
            data: formData,
            processData: false,
            contentType: false,
            headers: {
                "Authorization": "Bearer " + authToken
            },
            success: function (response) {
                Swal.fire("Success!", response.message, "success").then(() => {
                window.location.href = "{{ route('message_template.all_message_template') }}";
            });
                $('#createTemplateForm')[0].reset();
                CKEDITOR.instances.editor.setData('');
            },
            error: function (xhr) {
                if (xhr.status === 422) {
                    let errors = xhr.responseJSON.errors;
                    $.each(errors, function (key, value) {
                        $('#' + key + '_error').text(value[0]);
                    });
                }
            }
        });
    });

});
</script>
@endpush

<!-- @push('js')
<script src="https://cdn.ckeditor.com/4.22.1/full/ckeditor.js"></script>

<script>
    CKEDITOR.replace('editor', {
        height: 300,
        removeButtons: '',
        toolbarGroups: [
            { name: 'clipboard', groups: [ 'clipboard', 'undo' ] },
            { name: 'editing', groups: [ 'find', 'selection', 'spellchecker' ] },
            { name: 'links' },
            { name: 'insert' },
            { name: 'forms' },
            { name: 'tools' },
            { name: 'document', groups: [ 'mode', 'document', 'doctools' ] },
            '/',
            { name: 'basicstyles', groups: [ 'basicstyles', 'cleanup' ] },
            { name: 'paragraph', groups: [ 'list', 'indent', 'blocks', 'align' ] },
            { name: 'styles' },
            { name: 'colors' },
            { name: 'about' }
        ]
    });
</script>
@endpush -->

