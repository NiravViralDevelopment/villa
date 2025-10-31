@extends('admin.layouts.admin')

@section('title', 'Clients')
@section('page-title', 'Manage Clients')

@section('content')
<div class="clients-page">
    <div class="page-header">
        <div class="header-left">
            <p class="page-description">Logos of your clients/partners</p>
        </div>
        <div class="header-right">
            <a href="{{ route('admin.clients.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i>
                Add Client
            </a>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            @if($clients->count())
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Logo</th>
                                <th>Name</th>
                                <th>Website</th>
                                <th>Active</th>
                                <th>Position</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($clients as $client)
                                <tr>
                                    <td>
                                        <a href="{{ asset($client->logo) }}" target="_blank" title="Open logo">
                                            <img src="{{ asset($client->logo) }}" alt="Logo" style="width: 80px; height: 50px; object-fit: contain; background:#fff; border-radius: 4px; padding:6px;">
                                        </a>
                                    </td>
                                    <td>{{ $client->name }}</td>
                                    <td>
                                        @if($client->website_url)
                                            <a href="{{ $client->website_url }}" target="_blank">{{ $client->website_url }}</a>
                                        @endif
                                    </td>
                                    <td>
                                        @if($client->is_active)
                                            <span class="badge badge-success">Active</span>
                                        @else
                                            <span class="badge badge-info">Hidden</span>
                                        @endif
                                    </td>
                                    <td>{{ $client->position }}</td>
                                    <td>
                                        <div class="action-buttons">
                                            <a href="{{ route('admin.clients.edit', $client) }}" class="btn btn-primary" title="Update" style="padding:6px 10px;">
                                                <i class="fas fa-edit"></i> Update
                                            </a>
                                            <form action="{{ route('admin.clients.destroy', $client) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this client?');" style="display:inline-block; margin-left:6px;">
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
                    {{ $clients->links() }}
                </div>
            @else
                <div class="empty-state">
                    <i class="fas fa-users"></i>
                    <h3>No Clients Yet</h3>
                    <p>Add your clients/partners to show on the website</p>
                    <a href="{{ route('admin.clients.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i>
                        Add Client
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
