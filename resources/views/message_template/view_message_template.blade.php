@extends('layout.app')

@section('title', 'View Message Template')

@section('content')
<div class="content">
    <div class="page-header">
        <h4>View Message Template</h4>
    </div>

    <div class="card">
        <div class="card-body">

            <div class="mb-3">
                <strong>Template Type:</strong>
                <div class="text-muted">{{ $template->template_type }}</div>
            </div>

            <div class="mb-3">
                <strong>Title:</strong>
                <div class="text-muted">{{ $template->title }}</div>
            </div>

            <div class="mb-3">
                <strong>Status:</strong>
                @if($template->is_active)
                    <span class="badge bg-success">Active</span>
                @else
                    <span class="badge bg-danger">Inactive</span>
                @endif
            </div>

            <div class="mb-3">
                <strong>Message Body:</strong>
                <div class="border rounded p-3 bg-light" style="min-height:300px; font-size:15px; line-height:1.7;">
                    {!! $template->message_body !!}
                </div>
            </div>

            <div class="mt-4">
                <a href="{{ route('message_template.all_message_template') }}"
                   class="btn btn-secondary btn-sm">
                    Back
                </a>

                <a href="{{ url('/edit-message-template/'.$template->id) }}"
                   class="btn btn-primary btn-sm">
                    Edit
                </a>
            </div>

        </div>
    </div>
</div>
@endsection
