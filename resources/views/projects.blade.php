@extends('layouts.app')

@section('title', 'Projects - Luxury Villas')

@section('content')
<!-- Page Header -->
<section class="page-header">
    <div class="page-header-bg" style="background-image: url('https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?w=1920&q=80');"></div>
    <div class="page-header-content">
        <div class="container">
            <h1>Our Projects</h1>
            <p>Explore our exclusive collection of luxury villas</p>
        </div>
    </div>
</section>

<!-- Projects Section -->
<section class="projects-section">
    <div class="container">
        <div class="projects-filter">
            <button class="filter-btn active" data-filter="all">All Properties</button>
            <button class="filter-btn" data-filter="beachfront">Beachfront</button>
            <button class="filter-btn" data-filter="mountain">Mountain</button>
            <button class="filter-btn" data-filter="urban">Urban</button>
            <button class="filter-btn" data-filter="island">Island</button>
        </div>

        <div class="villas-grid">
            @forelse($projects as $project)
                @php
                    $firstImage = is_array($project->images) && count($project->images) > 0 ? asset($project->images[0]) : 'https://images.unsplash.com/photo-1600607687644-c7171b42498f?w=800&q=80';
                    $category = strtolower($project->property_type ?? 'all');
                @endphp
                <div class="villa-card" data-category="{{ $category }}">
                    <div class="villa-image">
                        <img src="{{ $firstImage }}" alt="{{ $project->title }}">
                        @if($project->is_featured)
                            <div class="villa-badge">Featured</div>
                        @endif
                    </div>
                    <div class="villa-info">
                        <h3>{{ $project->title }}</h3>
                        @if($project->location)
                            <p class="villa-location"><i class="fas fa-map-marker-alt"></i> {{ $project->location }}</p>
                        @endif
                        <p class="villa-description">{{ \Illuminate\Support\Str::limit(strip_tags($project->description), 140) }}</p>
                        <div class="villa-features">
                            @if(!is_null($project->bedrooms))
                                <span><i class="fas fa-bed"></i> {{ $project->bedrooms }} Beds</span>
                            @endif
                            @if(!is_null($project->bathrooms))
                                <span><i class="fas fa-bath"></i> {{ $project->bathrooms }} Baths</span>
                            @endif
                            @if(!is_null($project->sqft))
                                <span><i class="fas fa-ruler-combined"></i> {{ number_format($project->sqft, 0) }} sqft</span>
                            @endif
                        </div>
                        <div class="villa-footer">
                            <a href="{{ route('project.detail', $project->id) }}" class="btn btn-secondary">View Details</a>
                        </div>
                    </div>
                </div>
            @empty
                <p>No projects found.</p>
            @endforelse
        </div>

        <div style="margin-top: 30px; display: flex; justify-content: center;">
            {{ $projects->links() }}
        </div>
    </div>
</section>
@endsection

