@extends('layout.app')

@section('title', 'Edit Message Template')

@section('content')
<div class="content">
    <div class="page-header">
        <div class="page-title">
            <h4>Edit Message Template</h4>
        </div>
        <div class="page-btn">
            <a href="{{ route('message_template.template') }}" class="btn btn-sm btn-added">
                <img src="{{ env('ImagePath') . 'admin/assets/img/icons/plus.svg' }}" alt="img">New Template
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success" id="success-message">
            {{ session('success') }}
        </div>
        <script>
            setTimeout(function() {
                document.getElementById('success-message').style.display = 'none';
            }, 4000);
        </script>
    @endif

    @if(session('error'))
        <div class="alert alert-danger" id="error-message">
            {{ session('error') }}
        </div>
        <script>
            setTimeout(function() {
                document.getElementById('error-message').style.display = 'none';
            }, 4000);
        </script>
    @endif

    <div class="card">
        <div class="card-body">
            <form id="editTemplateForm">
                @csrf
                <input type="hidden" id="templateId" name="id">

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Template Type</label>
                            <input type="text" id="templateType" name="template_type" class="form-control">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Title</label>
                            <input type="text" id="title" name="title" class="form-control">
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label>Message Body</label>
                    <textarea name="message_body" id="editor" class="form-control"></textarea>
                </div>

                <div class="form-group">
                    <div class="form-check">
                        <input type="checkbox" class="form-check-input" id="isActive" name="is_active" value="1">
                        <label class="form-check-label" for="isActive">Active</label>
                    </div>
                </div>

                <div class="text-end">
                    <button type="submit" class="btn btn-submit">Update Template</button>
                    <a href="{{ route('message_template.all_message_template') }}" class="btn btn-cancel">Cancel</a></br>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('js')
<script src="https://cdn.ckeditor.com/4.22.1/full/ckeditor.js"></script>
<script>
    const TEMPLATE_ID = {{ $template->id }};
</script>
<script>
$(document).ready(function () {
    let authToken = localStorage.getItem("authToken");
    const selectedSubAdminId = localStorage.getItem('selectedSubAdminId');
    let templateId = TEMPLATE_ID;
    console.log(templateId);
    
    // Initialize CKEditor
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

    // Get template ID from URL or localStorage
    // const urlParams = new URLSearchParams(window.location.search);
    // let templateId = urlParams.get('id') || localStorage.getItem('currentEditTemplateId');

    // if (!templateId) {
    //     Swal.fire({
    //         icon: 'error',
    //         title: 'Error',
    //         text: 'Template ID not found. Redirecting to template list...',
    //         confirmButtonText: 'OK'
    //     }).then(() => {
    //         window.location.href = "{{ route('message_template.template') }}";
    //     });
    //     return;
    // }

    // Clear the stored ID so it's fresh for next time
    localStorage.removeItem('currentEditTemplateId');

    // Load template data
    $.ajax({
        url: "/api/message-template/" + templateId,
        type: "GET",
        headers: {
            "Authorization": "Bearer " + authToken
        },
        success: function (response) {
            console.log("Template data loaded:", response);
            if (response.status === true && response.data) {
                const template = response.data;
                
                // Fill form fields
                $('#templateId').val(template.id);
                $('#templateType').val(template.template_type || '');
                $('#title').val(template.title || '');
                $('#isActive').prop('checked', template.is_active === true || template.is_active === 1 || template.is_active === '1');
                 CKEDITOR.instances.editor.setData(template.message_body || '');
                // Set CKEditor content
                // if (typeof CKEDITOR !== 'undefined' && CKEDITOR.instances.editor) {
                //     CKEDITOR.instances.editor.setData(template.message_body || '');
                // }
                if (CKEDITOR.instances.editor) {
                    CKEDITOR.instances.editor.setData(template.message_body || '');
                }
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: response.message || 'Failed to load template data',
                    confirmButtonText: 'OK'
                }).then(() => {
                    window.history.back();
                });
            }
        },
        error: function (xhr) {
            console.error("Error loading template:", xhr);
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Failed to load template data. Please try again.',
                confirmButtonText: 'OK'
            }).then(() => {
                window.history.back();
            });
        }
    });

    // Handle form submission
    $('#editTemplateForm').on('submit', function (e) {
        e.preventDefault();

        // Show loading state
        const submitBtn = $(this).find('button[type="submit"]');
        const originalText = submitBtn.text();
        submitBtn.prop('disabled', true).text('Updating...');

        // Update CKEditor textarea
        for (instance in CKEDITOR.instances) {
            CKEDITOR.instances[instance].updateElement();
        }

        let formData = new FormData(this);

        // Add selectedSubAdminId if needed (based on your create form)
        if (selectedSubAdminId) {
            formData.append('sub_admin_id', selectedSubAdminId);
        }

        $.ajax({
            url: "/api/edit-message-template/"  + templateId,
            type: "POST",
            data: formData,
            processData: false,
            contentType: false,
            headers: {
                "Authorization": "Bearer " + authToken
            },
            success: function (response) {
                submitBtn.prop('disabled', false).text(originalText);
                
                if (response.status === true) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success',
                        text: response.message || 'Template updated successfully',
                        confirmButtonText: 'OK',
                        timer: 2000,
                        showConfirmButton: false
                    }).then(() => {
                        // Redirect back to listing page
                        window.location.href = "{{ route('message_template.all_message_template') }}";
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: response.message || 'Update failed',
                        confirmButtonText: 'OK'
                    });
                }
            },
            error: function (xhr) {
                submitBtn.prop('disabled', false).text(originalText);
                
                if (xhr.status === 422) {
                    let errors = xhr.responseJSON.errors;
                    let errorMsg = '';
                    $.each(errors, function (key, value) {
                        errorMsg += value[0] + '\n';
                    });
                    Swal.fire({
                        icon: 'error',
                        title: 'Validation Error',
                        text: errorMsg,
                        confirmButtonText: 'OK'
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Something went wrong. Please try again.',
                        confirmButtonText: 'OK'
                    });
                }
            }
        });
    });

    // Handle cancel button
    $('.btn-secondary').on('click', function() {
        window.history.back();
    });
});
</script>
@endpush