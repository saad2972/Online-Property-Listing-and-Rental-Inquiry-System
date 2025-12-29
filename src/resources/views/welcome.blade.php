<x-main-layout>
    <!-- Hero Section -->
    <section class="hero" style="position: relative; background-color: #111827; min-height: 80vh; display: flex; align-items: center;"> <!-- Added fallback color and height -->
        <div class="hero-slider">
            <div class="hero-slide active"></div> <!-- Villa (Active by default) -->
            <div class="hero-slide"></div> <!-- Apartment -->
            <div class="hero-slide"></div> <!-- Bungalow -->
        </div>

        <div class="container text-center" style="position: relative; z-index: 2; width: 100%;">
            <h1 style="color: white; margin-bottom: 1rem; text-shadow: 0 2px 4px rgba(0,0,0,0.5);">Find Your Dream Home Effortlessly</h1>
            <p style="color: #f3f4f6; font-size: 1.25rem; margin-bottom: 3rem; max-width: 600px; margin-left: auto; margin-right: auto; text-shadow: 0 1px 2px rgba(0,0,0,0.5);">Browse verified properties, save favorites, and connect instantly with owners.</p>
            
            <!-- Search Widget -->
            <div style="background: white; padding: 1rem; border-radius: 12px; box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04); max-width: 800px; margin: 0 auto; display: flex; gap: 1rem; flex-wrap: wrap;">
                <form action="{{ route('properties.index') }}" method="GET" style="display: flex; gap: 1rem; width: 100%; flex-wrap: wrap;">
                    <div style="flex: 2; min-width: 200px;">
                        <input type="text" name="search" placeholder="Enter location, keyword..." class="form-control" style="height: 50px; border: 1px solid #e2e8f0; background: #f8fafc;">
                    </div>
                    <div style="flex: 1; min-width: 150px;">
                        <select name="type" class="form-control" style="height: 50px; border: 1px solid #e2e8f0; background: #f8fafc;">
                            <option value="">All Types</option>
                            <option value="rent">For Rent</option>
                            <option value="sale">For Sale</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary" style="height: 50px; padding: 0 2rem; white-space: nowrap;">
                        <i class="fas fa-search" style="margin-right: 0.5rem;"></i> Search
                    </button>
                </form>
            </div>
        </div>
    </section>

    <!-- Featured Properties -->
    <section class="section">
        <div class="container">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
                <h2 style="margin: 0;">Latest Properties</h2>
                <a href="{{ route('properties.index') }}" style="color: var(--primary); font-weight: 600;">View All &rarr;</a>
            </div>
            
            <div class="property-grid">
                @foreach($featuredProperties as $property)
                    <div class="card">
                        <div style="position: relative; height: 240px; overflow: hidden;">
                            @if($property->cover_image)
                                <img src="{{ asset('storage/' . $property->cover_image) }}" alt="{{ $property->title }}" class="property-img" style="height: 100%; object-fit: cover; transition: transform 0.3s;">
                            @else
                                <img src="https://images.unsplash.com/photo-1512917774080-9991f1c4c750?auto=format&fit=crop&w=400&q=80" alt="No Image" class="property-img" style="height: 100%; object-fit: cover;">
                            @endif
                            <span class="status-badge status-{{ $property->status }}">{{ ucfirst($property->status) }}</span>

                           <!-- Wishlist Button -->
                             @guest
                                 <a href="{{ route('login') }}" class="wishlist-btn" title="Save to Wishlist">
                                     <i class="far fa-heart" style="color: #94a3b8;"></i>
                                 </a>
                             @else
                                 @php
                                     $inWishlist = Auth::user()->wishlists()->where('property_id', $property->id)->exists();
                                 @endphp
                                 <form action="{{ $inWishlist ? route('wishlist.destroy', Auth::user()->wishlists()->where('property_id', $property->id)->first()) : route('wishlist.store') }}" method="POST" style="display: inline;">
                                     @csrf
                                     @if($inWishlist)
                                         @method('DELETE')
                                         <button type="submit" class="wishlist-btn" title="Remove from Wishlist">
                                             <i class="fas fa-heart" style="color: #ef4444;"></i>
                                         </button>
                                     @else
                                         <input type="hidden" name="property_id" value="{{ $property->id }}">
                                         <button type="submit" class="wishlist-btn" title="Add to Wishlist">
                                             <i class="far fa-heart" style="color: #94a3b8;"></i>
                                         </button>
                                     @endif
                                 </form>
                             @endguest
                        </div>
                        <div class="property-content">
                            <div style="color: var(--primary); font-size: 1.25rem; font-weight: 700; margin-bottom: 0.5rem;">
                                ${{ number_format($property->price) }}
                            </div>
                            <h3 style="font-size: 1.1rem; margin-bottom: 0.5rem;">{{ Str::limit($property->title, 30) }}</h3>
                            <div class="property-meta">
                                <span><i class="fas fa-map-marker-alt"></i> {{ Str::limit($property->location, 15) }}</span>
                                <span><i class="fas fa-bed"></i> {{ $property->rooms }} Beds</span>
                                <span><i class="fas fa-tag"></i> {{ ucfirst($property->type) }}</span>
                            </div>
                            <a href="{{ route('properties.show', $property) }}" class="btn btn-primary" style="width: 100%; justify-content: center;">View Details</a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- How It Works Section -->
    <section class="section" style="background: #f8fafc;">
        <div class="container">
            <div class="text-center" style="margin-bottom: 3rem;">
                <h2 style="margin-bottom: 0.5rem;">How It Works</h2>
                <p style="color: var(--text-muted); max-width: 500px; margin: 0 auto;">Find your perfect home in just 3 simple steps</p>
            </div>
            
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 2rem;">
                <!-- Step 1 -->
                <div style="text-align: center; padding: 2.5rem 2rem; background: white; border-radius: 16px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); border: 1px solid #e5e7eb;">
                    <div style="width: 80px; height: 80px; background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem;">
                        <i class="fas fa-search" style="font-size: 1.75rem; color: #2563eb;"></i>
                    </div>
                    <h3 style="margin-bottom: 0.75rem; font-size: 1.25rem;">Search</h3>
                    <p style="color: var(--text-muted); font-size: 0.95rem; line-height: 1.6; margin: 0;">Use our advanced filters to find properties that match your specific needs and budget.</p>
                </div>
                
                <!-- Step 2 -->
                <div style="text-align: center; padding: 2.5rem 2rem; background: white; border-radius: 16px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); border: 1px solid #e5e7eb;">
                    <div style="width: 80px; height: 80px; background: linear-gradient(135deg, #dcfce7 0%, #bbf7d0 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem;">
                        <i class="fas fa-comments" style="font-size: 1.75rem; color: #16a34a;"></i>
                    </div>
                    <h3 style="margin-bottom: 0.75rem; font-size: 1.25rem;">Connect</h3>
                    <p style="color: var(--text-muted); font-size: 0.95rem; line-height: 1.6; margin: 0;">Contact property owners directly through our secure messaging platform.</p>
                </div>
                
                <!-- Step 3 -->
                <div style="text-align: center; padding: 2.5rem 2rem; background: white; border-radius: 16px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); border: 1px solid #e5e7eb;">
                    <div style="width: 80px; height: 80px; background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem;">
                        <i class="fas fa-key" style="font-size: 1.75rem; color: #d97706;"></i>
                    </div>
                    <h3 style="margin-bottom: 0.75rem; font-size: 1.25rem;">Move In</h3>
                    <p style="color: var(--text-muted); font-size: 0.95rem; line-height: 1.6; margin: 0;">Finalize the deal and move into your new dream home with complete peace of mind.</p>
                </div>
            </div>
        </div>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const slides = document.querySelectorAll('.hero-slide');
            let currentSlide = 0;
            const intervalTime = 5000; // 5 seconds

            function nextSlide() {
                slides[currentSlide].classList.remove('active');
                currentSlide = (currentSlide + 1) % slides.length;
                slides[currentSlide].classList.add('active');
            }

            setInterval(nextSlide, intervalTime);
        });
    </script>
</x-main-layout>
