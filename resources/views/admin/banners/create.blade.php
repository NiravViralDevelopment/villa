@extends('admin.layouts.admin')

@section('title', 'Create Banner')
@section('page-title', 'Create Banner')

@section('content')
<div class="banner-form-page">
    <div class="form-header">
        <a href="{{ route('admin.banners.index') }}" class="btn-back">
            <i class="fas fa-arrow-left"></i> Back to Banners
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

            <form action="{{ route('admin.banners.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @include('admin.banners.form')
                <div class="form-actions" style="margin-top: 20px;">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i>
                        Create Banner
                    </button>
                    <a href="{{ route('admin.banners.index') }}" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
