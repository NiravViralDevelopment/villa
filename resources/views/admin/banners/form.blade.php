<div class="form-section">
    <div class="form-group">
        <label for="title">Title</label>
        <input type="text" id="title" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $banner->title ?? '') }}">
        @error('title')<div class="error-text">{{ $message }}</div>@enderror
    </div>

    <div class="form-group">
        <label for="subtitle">Subtitle</label>
        <input type="text" id="subtitle" name="subtitle" class="form-control @error('subtitle') is-invalid @enderror" value="{{ old('subtitle', $banner->subtitle ?? '') }}">
        @error('subtitle')<div class="error-text">{{ $message }}</div>@enderror
    </div>

    <div class="form-group">
        <label for="image">Image {{ isset($banner) ? '(leave empty to keep current)' : '' }}</label>
        <input type="file" id="image" name="image" class="form-control @error('image') is-invalid @enderror" accept="image/*">
        @error('image')<div class="error-text">{{ $message }}</div>@enderror
        @if(isset($banner) && $banner->image)
            <div style="margin-top:10px;">
                <img src="{{ asset($banner->image) }}" alt="Banner" style="width: 200px; height: 110px; object-fit: cover; border-radius: 6px;">
            </div>
        @endif
    </div>

    <div class="form-group">
        <label for="link_url">Link URL</label>
        <input type="url" id="link_url" name="link_url" class="form-control @error('link_url') is-invalid @enderror" value="{{ old('link_url', $banner->link_url ?? '') }}" placeholder="https://...">
        @error('link_url')<div class="error-text">{{ $message }}</div>@enderror
    </div>

    <div class="form-row">
        <div class="form-group">
            <label for="position">Position</label>
            <input type="number" id="position" name="position" class="form-control @error('position') is-invalid @enderror" value="{{ old('position', $banner->position ?? 0) }}" min="0">
            @error('position')<div class="error-text">{{ $message }}</div>@enderror
        </div>
        <div class="form-group" style="display:flex; align-items:center; gap:10px; margin-top: 24px;">
            <input type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', $banner->is_active ?? true) ? 'checked' : '' }}>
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
    @media (max-width: 768px) { .form-row { grid-template-columns: 1fr; } }
</style>
