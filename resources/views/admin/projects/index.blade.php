@extends('admin.layouts.admin')

@section('title', 'Projects')
@section('page-title', 'Manage Projects')

@section('content')
<div class="projects-page">
    <!-- Header Actions -->
    <div class="page-header">
        <div class="header-left">
            <p class="page-description">Manage all your luxury villa projects</p>
        </div>
        <div class="header-right">
            <a href="{{ route('admin.projects.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i>
                Add New Project
            </a>
        </div>
    </div>

    <!-- Projects Table -->
    <div class="card">
        <div class="card-body">
            @if($projects->count() > 0)
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Image</th>
                                <th>Title</th>
                                <th>Location</th>
                                <th>Status</th>
                                <th>Property Details</th>
                                <th>Created</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($projects as $project)
                                <tr>
                                    <td>
                                        @if($project->images && count($project->images) > 0)
                                            <a href="{{ asset($project->images[0]) }}" target="_blank" title="Open image">
                                                <img src="{{ asset($project->images[0]) }}" alt="{{ $project->title }}" class="project-thumb">
                                            </a>
                                        @else
                                            <div class="project-thumb-placeholder">
                                                <i class="fas fa-image"></i>
                                            </div>
                                        @endif
                                    </td>
                                    <td>
                                        <strong>{{ $project->title }}</strong>
                                    </td>
                                    <td>{{ $project->location ?? 'N/A' }}</td>
                                    <td>
                                        <div class="status-badges">
                                            @if($project->is_featured)
                                                <span class="badge badge-warning">Featured</span>
                                            @endif
                                            @if($project->is_completed)
                                                <span class="badge badge-success">Completed</span>
                                            @endif
                                            @if($project->is_ongoing)
                                                <span class="badge badge-info">Ongoing</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        <small>
                                            {{ $project->bedrooms }} BD | {{ $project->bathrooms }} BA<br>
                                            {{ $project->sqft }} sqft | {{ $project->property_type }}
                                        </small>
                                    </td>
                                    <td>{{ $project->created_at->format('M d, Y') }}</td>
                                    <td>
                                        <div class="action-buttons">
                                            <a href="{{ route('admin.projects.show', $project) }}" class="btn-icon btn-view" title="View">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('admin.projects.edit', $project) }}#images-section" class="btn-icon btn-image" title="Images">
                                                <i class="fas fa-image"></i>
                                            </a>
                                            <a href="{{ route('admin.projects.edit', $project) }}" class="btn-icon btn-edit" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form action="{{ route('admin.projects.destroy', $project) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this project?');">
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

                <!-- Pagination -->
                <div class="pagination-wrapper">
                    {{ $projects->links() }}
                </div>
            @else
                <div class="empty-state">
                    <i class="fas fa-briefcase"></i>
                    <h3>No Projects Yet</h3>
                    <p>Start by creating your first project</p>
                    <a href="{{ route('admin.projects.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i>
                        Add First Project
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@section('extra_css')
<style>
    .projects-page {
        animation: fadeIn 0.4s ease;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
    }

    .page-description {
        color: #666;
        margin-top: 5px;
    }

    .btn {
        padding: 10px 20px;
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

    .card {
        background: white;
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
    }

    .card-body {
        padding: 0;
    }

    .table-responsive { overflow-x: auto; }
    .table { width: 100%; border-collapse: collapse; }
    .table thead { background: #f8f9fa; }
    .table th { padding: 15px; text-align: left; font-weight: 600; font-size: 14px; color: #333; border-bottom: 2px solid #e5e5e5; }
    .table td { padding: 15px; border-bottom: 1px solid #f0f0f0; font-size: 14px; vertical-align: middle; }
    .table tbody tr:hover { background: #f8f9fa; }

    .project-thumb { width: 60px; height: 60px; object-fit: cover; border-radius: 6px; }
    .project-thumb-placeholder { width: 60px; height: 60px; background: #e5e5e5; border-radius: 6px; display:flex; align-items:center; justify-content:center; color:#999; }

    .status-badges { display: flex; flex-wrap: wrap; gap: 5px; }
    .badge { padding: 4px 10px; border-radius: 4px; font-size: 12px; font-weight: 500; }
    .badge-warning { background: #fff3cd; color: #856404; }
    .badge-success { background: #d4edda; color: #155724; }
    .badge-info { background: #d1ecf1; color: #0c5460; }

    .action-buttons { display: flex; gap: 8px; }
    .btn-icon { width: 32px; height: 32px; border-radius: 4px; border: none; display: flex; align-items: center; justify-content: center; cursor: pointer; transition: all 0.2s; background: none; text-decoration: none; }
    .btn-view { color: #007bff; }
    .btn-view:hover { background: #e7f3ff; }
    .btn-image { color: #6f42c1; }
    .btn-image:hover { background: #f1e9fe; }
    .btn-edit { color: #333; }
    .btn-edit:hover { background: #f0f0f0; }
    .btn-delete { color: #dc3545; }
    .btn-delete:hover { background: #ffe5e5; }

    .empty-state { text-align: center; padding: 60px 20px; }
    .empty-state i { font-size: 60px; color: #ddd; margin-bottom: 20px; }
    .empty-state h3 { font-size: 22px; color: #333; margin-bottom: 10px; }
    .empty-state p { color: #999; margin-bottom: 25px; }

    .pagination-wrapper { padding: 20px; border-top: 1px solid #e5e5e5; }
    .d-inline { display: inline; }

    @media (max-width: 768px) {
        .page-header { flex-direction: column; align-items: flex-start; gap: 15px; }
        .table { font-size: 12px; }
        .table th, .table td { padding: 10px; }
    }
</style>
@endsection

