@extends('admin.layouts.admin')

@section('title', 'Create Client')
@section('page-title', 'Create Client')

@section('content')
<div class="client-form-page">
    <div class="form-header">
        <a href="{{ route('admin.clients.index') }}" class="btn-back">
            <i class="fas fa-arrow-left"></i> Back to Clients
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

            <form action="{{ route('admin.clients.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @include('admin.clients.form')
                <div class="form-actions" style="margin-top: 20px;">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i>
                        Create Client
                    </button>
                    <a href="{{ route('admin.clients.index') }}" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
