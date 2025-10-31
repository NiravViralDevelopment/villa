@extends('layouts.app')

@section('title', ($project->title ?? 'Project') . ' - Luxury Villas')

@section('extra_js')
<script src="{{ asset('assets/js/property-detail.js') }}"></script>
@endsection

@section('content')
<!-- Property Header -->
<section class="property-header">
    <div class="container">
        <div class="property-header-content">
            <div class="property-title-section">
                <h1>{{ $project->title }}</h1>
                @if($project->location)
                    <p class="property-location"><i class="fas fa-map-marker-alt"></i> {{ $project->location }}</p>
                @endif
            </div>
            <div class="property-price-section">
                <div class="property-actions">
                    <button class="action-btn"><i class="far fa-heart"></i></button>
                    <button class="action-btn"><i class="fas fa-share-alt"></i></button>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Property Gallery -->
<section class="property-gallery">
    <div class="container">
        <div class="gallery-grid">
            <div class="gallery-main">
                @php
                    $images = is_array($project->images) ? $project->images : [];
                    $mainImage = count($images) > 0 ? asset($images[0]) : 'https://images.unsplash.com/photo-1613490493576-7fde63acd811?w=1200&q=80';
                @endphp
                <img src="{{ $mainImage }}" alt="Main Property Image" id="main-gallery-image">
                <button class="gallery-nav-btn prev-gallery" onclick="changeGalleryImage(-1)">
                    <i class="fas fa-chevron-left"></i>
                </button>
                <button class="gallery-nav-btn next-gallery" onclick="changeGalleryImage(1)">
                    <i class="fas fa-chevron-right"></i>
                </button>
            </div>
            <div class="gallery-thumbnails">
                @foreach($images as $i => $img)
                    <div class="thumbnail {{ $i === 0 ? 'active' : '' }}" onclick="selectGalleryImage({{ $i }})">
                        <img src="{{ asset($img) }}" alt="Thumbnail {{ $i + 1 }}">
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

<!-- Property Details -->
<section class="property-details-section">
    <div class="container">
        <div class="property-layout">
            <div class="property-main-content">
                <!-- Overview -->
                <div class="detail-card">
                    <h2>Property Overview</h2>
                    <div class="property-stats">
                        @if(!is_null($project->bedrooms))
                        <div class="stat-item">
                            <i class="fas fa-bed"></i>
                            <div class="stat-info">
                                <span class="stat-value">{{ $project->bedrooms }}</span>
                                <span class="stat-label">Bedrooms</span>
                            </div>
                        </div>
                        @endif
                        @if(!is_null($project->bathrooms))
                        <div class="stat-item">
                            <i class="fas fa-bath"></i>
                            <div class="stat-info">
                                <span class="stat-value">{{ $project->bathrooms }}</span>
                                <span class="stat-label">Bathrooms</span>
                            </div>
                        </div>
                        @endif
                        @if(!is_null($project->sqft))
                        <div class="stat-item">
                            <i class="fas fa-ruler-combined"></i>
                            <div class="stat-info">
                                <span class="stat-value">{{ number_format($project->sqft, 0) }}</span>
                                <span class="stat-label">Sq Ft</span>
                            </div>
                        </div>
                        @endif
                        <div class="stat-item">
                            <i class="fas fa-car"></i>
                            <div class="stat-info">
                                <span class="stat-value">4</span>
                                <span class="stat-label">Garage</span>
                            </div>
                        </div>
                        @if(!is_null($project->year_built))
                        <div class="stat-item">
                            <i class="fas fa-calendar-alt"></i>
                            <div class="stat-info">
                                <span class="stat-value">{{ $project->year_built }}</span>
                                <span class="stat-label">Year Built</span>
                            </div>
                        </div>
                        @endif
                        @if(!empty($project->property_type))
                        <div class="stat-item">
                            <i class="fas fa-home"></i>
                            <div class="stat-info">
                                <span class="stat-value">{{ $project->property_type }}</span>
                                <span class="stat-label">Type</span>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Description -->
                <div class="detail-card">
                    <h2>Description</h2>
                    <p>{!! nl2br(e($project->description)) !!}</p>
                </div>

                <!-- Features & Amenities -->
                <div class="detail-card">
                    <h2>Features & Amenities</h2>
                    <div class="features-grid">
                        <div class="feature-column">
                            <h4>Interior Features</h4>
                            <ul class="features-list">
                                @php $features = is_array($project->features_amenities) ? $project->features_amenities : []; @endphp
                                @forelse($features as $feature)
                                    <li><i class="fas fa-check"></i> {{ $feature }}</li>
                                @empty
                                    <li><i class="fas fa-check"></i> Premium Finishes</li>
                                @endforelse
                            </ul>
                        </div>
                        <div class="feature-column">
                            <h4>Exterior Features</h4>
                            <ul class="features-list">
                                <li><i class="fas fa-check"></i> Infinity Pool</li>
                                <li><i class="fas fa-check"></i> Private Beach Access</li>
                                <li><i class="fas fa-check"></i> Outdoor Kitchen</li>
                                <li><i class="fas fa-check"></i> Fire Pit</li>
                                <li><i class="fas fa-check"></i> Landscaped Gardens</li>
                                <li><i class="fas fa-check"></i> Security System</li>
                                <li><i class="fas fa-check"></i> 4-Car Garage</li>
                                <li><i class="fas fa-check"></i> Generator Backup</li>
                            </ul>
                        </div>
                        <div class="feature-column">
                            <h4>Lifestyle Amenities</h4>
                            <ul class="features-list">
                                <li><i class="fas fa-check"></i> Private Gym</li>
                                <li><i class="fas fa-check"></i> Spa & Sauna</li>
                                <li><i class="fas fa-check"></i> Office/Study</li>
                                <li><i class="fas fa-check"></i> Guest Suite</li>
                                <li><i class="fas fa-check"></i> Laundry Room</li>
                                <li><i class="fas fa-check"></i> Storage Areas</li>
                                <li><i class="fas fa-check"></i> EV Charging Station</li>
                                <li><i class="fas fa-check"></i> Solar Panels</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Location Map -->
                <div class="detail-card">
                    <h2>Location</h2>
                    <div class="location-map">
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3308.5766155965825!2d-118.82123842346959!3d34.03581817315951!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x80c2a4c5b5f8b6fb%3A0x4e3c4e9ac2e85c0e!2sMalibu%2C%20CA%2C%20USA!5e0!3m2!1sen!2s!4v1234567890" 
                                width="100%" 
                                height="400" 
                                style="border:0;" 
                                allowfullscreen="" 
                                loading="lazy">
                        </iframe>
                    </div>
                    <div class="location-info">
                        <h4>Nearby Amenities</h4>
                        <ul class="amenities-list">
                            <li><i class="fas fa-map-marker-alt"></i> <strong>Beach:</strong> Direct Access</li>
                            <li><i class="fas fa-map-marker-alt"></i> <strong>Shopping:</strong> 5 minutes</li>
                            <li><i class="fas fa-map-marker-alt"></i> <strong>Restaurants:</strong> 3 minutes</li>
                            <li><i class="fas fa-map-marker-alt"></i> <strong>Airport:</strong> 35 minutes to LAX</li>
                            <li><i class="fas fa-map-marker-alt"></i> <strong>Downtown LA:</strong> 45 minutes</li>
                        </ul>
                    </div>
                </div>

                <!-- Similar Properties -->
                <div class="detail-card">
                    <h2>Similar Properties</h2>
                    <div class="similar-properties">
                        @foreach($similar as $sim)
                            @php $simImg = is_array($sim->images) && count($sim->images) ? asset($sim->images[0]) : 'https://images.unsplash.com/photo-1600607687644-c7171b42498f?w=800&q=80'; @endphp
                            <div class="villa-card">
                                <div class="villa-image">
                                    <img src="{{ $simImg }}" alt="Similar Villa">
                                </div>
                                <div class="villa-info">
                                    <h3>{{ $sim->title }}</h3>
                                    @if($sim->location)
                                        <p class="villa-location"><i class="fas fa-map-marker-alt"></i> {{ $sim->location }}</p>
                                    @endif
                                    <div class="villa-features">
                                        @if(!is_null($sim->bedrooms))
                                            <span><i class="fas fa-bed"></i> {{ $sim->bedrooms }} Beds</span>
                                        @endif
                                        @if(!is_null($sim->bathrooms))
                                            <span><i class="fas fa-bath"></i> {{ $sim->bathrooms }} Baths</span>
                                        @endif
                                        @if(!is_null($sim->sqft))
                                            <span><i class="fas fa-ruler-combined"></i> {{ number_format($sim->sqft, 0) }} sqft</span>
                                        @endif
                                    </div>
                                    <div class="villa-footer">
                                        <a href="{{ route('project.detail', $sim->id) }}" class="btn btn-secondary">View Details</a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="property-sidebar">
                <!-- Agent Contact Card -->
                <div class="sidebar-card agent-card">
                    <div class="agent-header">
                        <img src="https://images.unsplash.com/photo-1560250097-0b93528c311a?w=200&q=80" alt="Agent" class="agent-image">
                        <div class="agent-info">
                            <h3>Michael Chen</h3>
                            <p>Luxury Property Specialist</p>
                        </div>
                    </div>
                    <div class="agent-contact">
                        <a href="tel:+13105550123" class="contact-btn">
                            <i class="fas fa-phone"></i> Call Agent
                        </a>
                        <a href="mailto:michael@luxuryvillas.com" class="contact-btn">
                            <i class="fas fa-envelope"></i> Email Agent
                        </a>
                        <a href="https://wa.me/13105550123" target="_blank" class="contact-btn whatsapp-btn">
                            <i class="fab fa-whatsapp"></i> WhatsApp
                        </a>
                    </div>
                </div>

                <!-- Inquiry Form -->
                <div class="sidebar-card inquiry-card">
                    <h3>Request Information</h3>
                    <form class="inquiry-form" id="inquiry-form">
                        <div class="form-group">
                            <input type="text" placeholder="Your Name *" required>
                        </div>
                        <div class="form-group">
                            <input type="email" placeholder="Your Email *" required>
                        </div>
                        <div class="form-group">
                            <input type="tel" placeholder="Your Phone">
                        </div>
                        <div class="form-group">
                            <textarea rows="4" placeholder="Your Message *" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">Send Inquiry</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

