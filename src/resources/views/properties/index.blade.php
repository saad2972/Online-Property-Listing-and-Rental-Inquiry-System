<x-main-layout>
    <!-- Properties Header -->
    <section style="background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%); padding: 3.5rem 0; margin-bottom: 2rem;">
        <div class="container">
            <h1 style="color: white; font-size: 2.25rem; margin-bottom: 0.5rem; text-align: center;">Browse Properties</h1>
            <p style="color: #94a3b8; text-align: center; margin-bottom: 2rem;">Find your perfect home from our verified listings</p>
            
            <!-- Search Bar -->
            <form action="{{ route('properties.index') }}" method="GET" style="display: flex; gap: 1rem; max-width: 800px; margin: 0 auto; flex-wrap: wrap;">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by location, title..." style="flex: 2; min-width: 200px; padding: 0.875rem 1.25rem; border: none; border-radius: 8px; font-size: 1rem;">
                <select name="type" style="flex: 1; min-width: 150px; padding: 0.875rem 1.25rem; border: none; border-radius: 8px; font-size: 1rem; background: white; cursor: pointer;">
                    <option value="">All Types</option>
                    <option value="rent" {{ request('type') == 'rent' ? 'selected' : '' }}>For Rent</option>
                    <option value="sale" {{ request('type') == 'sale' ? 'selected' : '' }}>For Sale</option>
                </select>
                <button type="submit" class="btn btn-primary" style="padding: 0.875rem 2rem; font-size: 1rem;">
                    <i class="fas fa-search" style="margin-right: 0.5rem;"></i> Search
                </button>
            </form>
        </div>
    </section>

    <div class="container" style="padding-bottom: 4rem;">

        <div class="property-grid">
            @forelse($properties as $property)
                <div class="card">
                     <div style="position: relative;">
                         @if($property->cover_image)
                             <img src="{{ asset('storage/' . $property->cover_image) }}" alt="{{ $property->title }}" class="property-img">
                         @else
                             <img src="https://via.placeholder.com/300x200" alt="No Image" class="property-img">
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
                         <h3>{{ Str::limit($property->title, 25) }}</h3>
                         <div class="property-meta">
                             <span><i class="fas fa-map-marker-alt"></i> {{ Str::limit($property->location, 20) }}</span>
                             <span><i class="fas fa-bed"></i> {{ $property->rooms }} Beds</span>
                         </div>
                         <div class="property-price">
                             ${{ number_format($property->price) }}
                         </div>
                         <a href="{{ route('properties.show', $property) }}" class="btn btn-primary" style="width: 100%; margin-top: 1rem;">View Details</a>
                     </div>
                 </div>
            @empty
                <div style="width: 100%; text-align: center; padding: 4rem; color: var(--text-muted);">
                    <i class="fas fa-search" style="font-size: 3rem; margin-bottom: 1rem; opacity: 0.5;"></i>
                    <p>No properties found matching your criteria.</p>
                </div>
            @endforelse
        </div>

        <div class="mt-2">
            {{ $properties->appends(request()->query())->links() }}
        </div>
    </div>
</x-main-layout>
