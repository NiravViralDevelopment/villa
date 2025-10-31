<div class="form-section">
    <div class="form-group">
        <label for="name">Client Name <span class="required">*</span></label>
        <input type="text" id="name" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $client->name ?? '') }}" required>
        @error('name')<div class="error-text">{{ $message }}</div>@enderror
    </div>

    <div class="form-group">
        <label for="logo">Logo {{ isset($client) ? '(leave empty to keep current)' : '' }}</label>
        <input type="file" id="logo" name="logo" class="form-control @error('logo') is-invalid @enderror" accept="image/*">
        @error('logo')<div class="error-text">{{ $message }}</div>@enderror
        @if(isset($client) && $client->logo)
            <div style="margin-top:10px;">
                <img src="{{ asset($client->logo) }}" alt="Logo" style="width: 160px; height: 90px; object-fit: contain; background:#fff; border-radius: 4px; padding:6px;">
            </div>
        @endif
    </div>

    <div class="form-group">
        <label for="website_url">Website URL</label>
        <input type="url" id="website_url" name="website_url" class="form-control @error('website_url') is-invalid @enderror" value="{{ old('website_url', $client->website_url ?? '') }}" placeholder="https://...">
        @error('website_url')<div class="error-text">{{ $message }}</div>@enderror
    </div>

    <div class="form-row">
        <div class="form-group">
            <label for="position">Position</label>
            <input type="number" id="position" name="position" class="form-control @error('position') is-invalid @enderror" value="{{ old('position', $client->position ?? 0) }}" min="0">
            @error('position')<div class="error-text">{{ $message }}</div>@enderror
        </div>
        <div class="form-group" style="display:flex; align-items:center; gap:10px; margin-top: 24px;">
            <input type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', $client->is_active ?? true) ? 'checked' : '' }}>
            <label for="is_active" style="margin:0;">Active</label>
        </div>
    </div>
</div>

<style>
    .form-section { margin-bottom: 20px; }
    .form-group { margin-bottom: 15px; }
    .form-group label { display:block; margin-bottom:6px; font-weight:500; }
    .form-control { width:100%; padding:10px 12px; border:1px solid #ddd; border-radius:4px; font-size:14px; }
    .form-row { display:grid; grid-template-columns: 1fr 1fr; gap: 20px; }
    .error-text { color: #dc3545; font-size: 13px; margin-top: 5px; }
    .required { color: #dc3545; }
    @media (max-width: 768px) { .form-row { grid-template-columns: 1fr; } }
</style>
