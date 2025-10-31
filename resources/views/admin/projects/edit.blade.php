@extends('admin.layouts.admin')

@section('title', 'Edit Project')
@section('page-title', 'Edit Project')

@section('content')
<div class="project-form-page">
    <div class="form-header">
        <a href="{{ route('admin.projects.index') }}" class="btn-back">
            <i class="fas fa-arrow-left"></i> Back to Projects
        </a>
    </div>

    <div class="card">
        <div class="card-body">
            @if ($errors->any())
                <div class="alert alert-error" style="margin-bottom:20px;">
                    <i class="fas fa-exclamation-circle"></i>
                    <div>
                        <strong>There were problems with your submission:</strong>
                        <ul style="margin-top:8px; padding-left:18px;">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            <form id="projectUpdateForm" action="{{ route('admin.projects.update', $project) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                @include('admin.projects.form')
                
                <div class="form-actions">
                    <button id="updateBtn" type="submit" class="btn btn-primary">
                        <i class="fas fa-save" id="updateBtnIcon"></i>
                        <span id="updateBtnText">Update Project</span>
                    </button>
                    <a href="{{ route('admin.projects.index') }}" class="btn btn-secondary">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('extra_css')
<style>
    .project-form-page {
        animation: fadeIn 0.4s ease;
    }

    .form-header {
        margin-bottom: 25px;
    }

    .btn-back {
        color: #666;
        text-decoration: none;
        font-size: 14px;
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: color 0.2s;
    }

    .btn-back:hover {
        color: #333;
    }

    .card {
        background: white;
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
    }

    .card-body {
        padding: 30px;
    }

    .form-actions {
        display: flex;
        gap: 15px;
        margin-top: 30px;
        padding-top: 30px;
        border-top: 1px solid #e5e5e5;
    }

    .btn {
        padding: 12px 24px;
        border-radius: 6px;
        border: none;
        font-size: 14px;
        font-weight: 500;
        cursor: pointer;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.3s ease;
    }

    .btn-primary {
        background: #333;
        color: white;
    }

    .btn-primary:hover {
        background: #000;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
    }

    .btn-secondary {
        background: #e5e5e5;
        color: #666;
    }

    .btn-secondary:hover {
        background: #d0d0d0;
    }
</style>
@endsection

@section('extra_js')
<script>
    (function() {
        const form = document.getElementById('projectUpdateForm');
        if (!form) return;

        const btn = document.getElementById('updateBtn');
        const btnText = document.getElementById('updateBtnText');
        const btnIcon = document.getElementById('updateBtnIcon');

        form.addEventListener('submit', function() {
            if (btn) {
                btn.disabled = true;
                if (btnIcon) btnIcon.className = 'fas fa-spinner fa-spin';
                if (btnText) btnText.textContent = 'Updating...';
            }
        });

        // Handle image delete buttons via fetch to avoid nested forms
        const tokenMeta = document.querySelector('meta[name="csrf-token"]');
        const csrfToken = tokenMeta ? tokenMeta.getAttribute('content') : '';
        document.querySelectorAll('.btn-delete-image[data-delete-image-index]')
            .forEach(function(button) {
                button.addEventListener('click', function() {
                    if (!confirm('Delete this image?')) return;
                    const index = this.getAttribute('data-delete-image-index');
                    const action = this.getAttribute('data-delete-action');
                    fetch(action, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json',
                            'X-HTTP-Method-Override': 'DELETE'
                        },
                        body: new URLSearchParams({ image_index: index })
                    }).then(function() { window.location.reload(); })
                      .catch(function() { window.location.reload(); });
                });
            });
    })();
</script>
@endsection

