@extends('admin.layouts.admin')

@section('title', 'Banners')
@section('page-title', 'Manage Banners')

@section('content')
<div class="banners-page">
    <div class="page-header">
        <div class="header-left">
            <p class="page-description">Homepage hero banners</p>
        </div>
        <div class="header-right">
            <a href="{{ route('admin.banners.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i>
                Add Banner
            </a>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            @if($banners->count())
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Image</th>
                                <th>Title</th>
                                <th>Subtitle</th>
                                <th>Link</th>
                                <th>Active</th>
                                <th>Position</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($banners as $banner)
                                <tr>
                                    <td>
                                        <a href="{{ asset($banner->image) }}" target="_blank" title="Open image">
                                            <img src="{{ asset($banner->image) }}" alt="Banner" style="width: 100px; height: 60px; object-fit: cover; border-radius: 6px;">
                                        </a>
                                    </td>
                                    <td>{{ $banner->title }}</td>
                                    <td>{{ $banner->subtitle }}</td>
                                    <td>
                                        @if($banner->link_url)
                                            <a href="{{ $banner->link_url }}" target="_blank">Open</a>
                                        @endif
                                    </td>
                                    <td>
                                        @if($banner->is_active)
                                            <span class="badge badge-success">Active</span>
                                        @else
                                            <span class="badge badge-info">Hidden</span>
                                        @endif
                                    </td>
                                    <td>{{ $banner->position }}</td>
                                    <td>
                                        <div class="action-buttons">
                                            <a href="{{ route('admin.banners.edit', $banner) }}" class="btn btn-primary" title="Update" style="padding:6px 10px;">
                                                <i class="fas fa-edit"></i> Update
                                            </a>
                                            <form action="{{ route('admin.banners.destroy', $banner) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this banner?');" style="display:inline-block; margin-left:6px;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn-icon btn-delete" title="Delete">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div style="padding: 20px; border-top: 1px solid #e5e5e5;">
                    {{ $banners->links() }}
                </div>
            @else
                <div class="empty-state">
                    <i class="fas fa-image"></i>
                    <h3>No Banners Yet</h3>
                    <p>Create your first banner for the homepage slider</p>
                    <a href="{{ route('admin.banners.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i>
                        Add Banner
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
