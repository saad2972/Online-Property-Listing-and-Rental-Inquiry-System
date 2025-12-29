<x-main-layout>
    <div class="container section">
        <h1 class="text-center mb-2">My Wishlist</h1>
        
        @if($wishlists->count() > 0)
            <div class="property-grid">
                @foreach($wishlists as $item)
                    <div class="card">
                        <div style="position: relative;">
                            @if($item->property->cover_image)
                                <img src="{{ asset('storage/' . $item->property->cover_image) }}" alt="{{ $item->property->title }}" class="property-img">
                            @else
                                <img src="https://via.placeholder.com/300x200" alt="No Image" class="property-img">
                            @endif
                            <span class="status-badge status-{{ $item->property->status }}">{{ ucfirst($item->property->status) }}</span>
                        </div>
                        <div class="property-content">
                            <h3>{{ Str::limit($item->property->title, 25) }}</h3>
                            <div class="property-meta">
                                <span><i class="fas fa-map-marker-alt"></i> {{ Str::limit($item->property->location, 20) }}</span>
                                <span><i class="fas fa-bed"></i> {{ $item->property->rooms }} Beds</span>
                            </div>
                            <div class="property-price">
                                ${{ number_format($item->property->price) }}
                            </div>
                            
                            <div style="display: flex; gap: 0.5rem; margin-top: 1rem;">
                                <a href="{{ route('properties.show', $item->property) }}" class="btn btn-primary" style="flex: 1;">View</a>
                                <form action="{{ route('wishlist.destroy', $item) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline" style="border-color: #ef4444; color: #ef4444;">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            
            <div class="mt-2">
                {{ $wishlists->links() }}
            </div>
        @else
            <div class="text-center" style="padding: 4rem; background: white; border-radius: 8px; box-shadow: var(--shadow);">
                <i class="far fa-heart" style="font-size: 3rem; color: #cbd5e1; margin-bottom: 1rem;"></i>
                <h3 style="color: var(--text-muted);">Your wishlist is empty.</h3>
                <a href="{{ route('properties.index') }}" class="btn btn-primary mt-2">Browse Properties</a>
            </div>
        @endif
    </div>
</x-main-layout>
