<x-main-layout>
    <div class="bg-gray-50 min-h-screen pb-12">
        <!-- Breadcrumb / Top Bar -->
        <div class="bg-white border-b border-gray-200">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 flex items-center justify-between">
                <a href="{{ route('properties.index') }}" class="text-sm font-medium text-gray-500 hover:text-gray-900 flex items-center transition">
                    <i class="fas fa-arrow-left mr-2"></i> Back to listings
                </a>
                
                <div class="hidden sm:flex items-center space-x-6 text-sm text-gray-500">
                    <div class="flex items-center"><i class="fas fa-map-marker-alt mr-2"></i> {{ Str::before($property->location, ',') }}</div>
                    <div class="flex items-center"><i class="far fa-calendar mr-2"></i> Listed {{ $property->created_at->diffForHumans() }}</div>
                    <div class="flex items-center font-medium text-gray-900"><i class="fas fa-tag mr-2"></i> ${{ number_format($property->price) }}</div>
                </div>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-8">
            <!-- Header Section -->
            <div class="flex flex-col md:flex-row justify-between items-start md:items-end mb-6">
                <div>
                    <h1 class="text-3xl md:text-4xl font-serif font-bold text-gray-900 mb-2">{{ $property->title }}</h1>
                    <div class="flex items-center text-gray-500">
                        <span class="mr-3">{{ $property->location }}</span>
                        <span class="h-1 w-1 bg-gray-400 rounded-full mr-3"></span>
                        <span class="text-accent font-medium">{{ ucfirst($property->type) }}</span>
                    </div>
                </div>
                <div class="flex space-x-3 mt-4 md:mt-0">
                    <button class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50 transition">
                        <i class="fas fa-share-alt mr-2"></i> Share
                    </button>
                    <!-- Wishlist Toggle Form -->
                     @guest
                        <a href="{{ route('login') }}" class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50 transition">
                            <i class="far fa-heart mr-2"></i> Save
                        </a>
                     @else
                        @php
                             $inWishlist = Auth::user()->wishlists()->where('property_id', $property->id)->exists();
                        @endphp
                        <form action="{{ $inWishlist ? route('wishlist.destroy', Auth::user()->wishlists()->where('property_id', $property->id)->first()) : route('wishlist.store') }}" method="POST">
                            @csrf
                            @if($inWishlist)
                                @method('DELETE')
                                <button type="submit" class="inline-flex items-center px-4 py-2 bg-red-50 border border-red-200 rounded-lg text-sm font-medium text-red-600 hover:bg-red-100 transition">
                                    <i class="fas fa-heart mr-2"></i> Saved
                                </button>
                            @else
                                <input type="hidden" name="property_id" value="{{ $property->id }}">
                                <button type="submit" class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50 transition">
                                    <i class="far fa-heart mr-2"></i> Save
                                </button>
                            @endif
                        </form>
                     @endguest
                </div>
            </div>

            <!-- Gallery Grid (Throne Style) -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8 h-[500px] rounded-2xl overflow-hidden shadow-sm">
                <!-- Main Large Image -->
                <div class="md:col-span-2 md:row-span-2 h-full relative group">
                    @if($property->cover_image)
                        <img src="{{ asset('storage/' . $property->cover_image) }}" alt="{{ $property->title }}" class="w-full h-full object-cover transition transform group-hover:scale-105 duration-700">
                    @else
                        <img src="https://images.unsplash.com/photo-1600596542815-2a4d04792c95?auto=format&fit=crop&w=1600&q=80" alt="Property" class="w-full h-full object-cover">
                    @endif
                </div>
                
                <!-- Secondary Images (Placeholders for layout visualization) -->
                <div class="hidden md:block h-full relative group">
                    <img src="https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?auto=format&fit=crop&w=800&q=80" alt="Interior" class="w-full h-full object-cover transition transform group-hover:scale-105 duration-700">
                </div>
                <div class="hidden md:block h-full relative group">
                    <img src="https://images.unsplash.com/photo-1600566753190-17f0baa2a6c3?auto=format&fit=crop&w=800&q=80" alt="Kitchen" class="w-full h-full object-cover transition transform group-hover:scale-105 duration-700 relative">
                     <button class="absolute bottom-4 right-4 bg-white text-gray-900 px-3 py-1.5 rounded-md text-sm font-medium shadow-lg hover:bg-gray-100 transition z-10">
                        Show all photos
                    </button>
                    <div class="absolute inset-0 bg-black bg-opacity-10 group-hover:bg-opacity-0 transition duration-500"></div>
                </div>
            </div>

            <!-- Main Layout Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                
                <!-- Left Column: Content -->
                <div class="lg:col-span-2">
                    <!-- Summary Card -->
                    <div class="bg-white rounded-xl p-0 mb-8">
                        <h2 class="text-2xl font-serif font-bold text-gray-900 mb-4">Summary</h2>
                        <div class="prose prose-slate max-w-none text-gray-600 leading-relaxed mb-8">
                            <p>{{ $property->description }}</p>
                        </div>

                        <!-- Stats Grid -->
                        <div class="grid grid-cols-2 md:grid-cols-3 gap-6 py-8 border-t border-gray-100">
                            <!-- Helper function or simple mapping for stats -->
                            <div class="flex items-start">
                                <div class="bg-gray-100 p-2.5 rounded-lg mr-4 text-gray-600">
                                    <i class="fas fa-dollar-sign text-lg"></i>
                                </div>
                                <div>
                                    <div class="text-sm font-medium text-gray-900">Price</div>
                                    <div class="text-sm text-gray-500">${{ number_format($property->price) }}</div>
                                </div>
                            </div>

                            <div class="flex items-start">
                                <div class="bg-gray-100 p-2.5 rounded-lg mr-4 text-gray-600">
                                    <i class="fas fa-bed text-lg"></i>
                                </div>
                                <div>
                                    <div class="text-sm font-medium text-gray-900">Bedrooms</div>
                                    <div class="text-sm text-gray-500">{{ $property->rooms }} Rooms</div>
                                </div>
                            </div>

                            <div class="flex items-start">
                                <div class="bg-gray-100 p-2.5 rounded-lg mr-4 text-gray-600">
                                    <i class="fas fa-home text-lg"></i>
                                </div>
                                <div>
                                    <div class="text-sm font-medium text-gray-900">Type</div>
                                    <div class="text-sm text-gray-500">{{ ucfirst($property->type) }}</div>
                                </div>
                            </div>

                            <div class="flex items-start">
                                <div class="bg-gray-100 p-2.5 rounded-lg mr-4 text-gray-600">
                                    <i class="fas fa-hashtag text-lg"></i>
                                </div>
                                <div>
                                    <div class="text-sm font-medium text-gray-900">Property ID</div>
                                    <div class="text-sm text-gray-500">#{{ $property->id }}</div>
                                </div>
                            </div>
                            
                            <div class="flex items-start">
                                <div class="bg-gray-100 p-2.5 rounded-lg mr-4 text-gray-600">
                                    <i class="fas fa-check-circle text-lg"></i>
                                </div>
                                <div>
                                    <div class="text-sm font-medium text-gray-900">Status</div>
                                    <div class="text-sm text-gray-500">{{ ucfirst($property->status) }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Sidebar -->
                <div class="space-y-6">
                    
                    <!-- Rating / Highlights Card (Visual Mock) -->
                    <div class="bg-[#dcfce7] rounded-xl p-6 border border-green-100">
                        <div class="flex items-center justify-between mb-4">
                            <div class="flex items-center space-x-2">
                                <i class="fas fa-bolt text-green-700"></i>
                                <span class="font-medium text-green-900">Property Rating</span>
                            </div>
                        </div>
                        <div class="flex items-baseline mb-4">
                            <span class="text-4xl font-bold text-green-900 tracking-tight">4.8</span>
                            <div class="ml-4 flex text-green-600">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star-half-alt"></i>
                            </div>
                        </div>
                        <div class="space-y-3">
                            <div>
                                <div class="flex justify-between text-xs font-medium text-green-800 mb-1">
                                    <span>Condition</span>
                                    <span>4.9</span>
                                </div>
                                <div class="w-full bg-green-200 rounded-full h-1.5">
                                    <div class="bg-green-600 h-1.5 rounded-full" style="width: 98%"></div>
                                </div>
                            </div>
                             <div>
                                <div class="flex justify-between text-xs font-medium text-green-800 mb-1">
                                    <span>Location</span>
                                    <span>4.7</span>
                                </div>
                                <div class="w-full bg-green-200 rounded-full h-1.5">
                                    <div class="bg-green-600 h-1.5 rounded-full" style="width: 94%"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Agent / Contact Card -->
                    <div class="bg-white rounded-xl shadow-[0_8px_30px_rgb(0,0,0,0.04)] border border-gray-100 p-6 sticky top-24">
                        <h3 class="text-lg font-bold text-gray-900 mb-6 flex items-center">
                            <i class="far fa-user-circle mr-2 text-gray-400"></i> Agent Details
                        </h3>
                        
                        <div class="flex items-center mb-6">
                            <img src="https://ui-avatars.com/api/?name=Melissa+Joyne&background=0D8ABC&color=fff&size=128" alt="Agent" class="h-16 w-16 rounded-full border-2 border-white shadow-sm">
                            <div class="ml-4">
                                <h4 class="text-base font-bold text-gray-900">Melissa Joyne</h4>
                                <p class="text-xs text-gray-500">Senior Real Estate Agent</p>
                                <div class="flex items-center mt-1 text-xs text-yellow-500">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <span class="text-gray-400 ml-1">(124 reviews)</span>
                                </div>
                            </div>
                        </div>

                        @guest
                             <div class="bg-gray-50 rounded-lg p-4 text-center mb-4">
                                <p class="text-sm text-gray-600 mb-3">Please login to contact the agent for this property.</p>
                                <a href="{{ route('login') }}" class="w-full block bg-primary text-white font-medium py-3 rounded-lg hover:bg-gray-800 transition shadow-lg shadow-gray-200">
                                    Login to Connect
                                </a>
                            </div>
                        @else
                            @if(auth()->user()->role === 'user')
                                <form action="{{ route('inquiries.store', $property) }}" method="POST">
                                    @csrf
                                    <div class="mb-4">
                                        <label class="block text-xs font-medium text-gray-700 mb-1">Your Message</label>
                                        <textarea name="message" rows="3" class="w-full text-sm rounded-lg border-gray-200 text-gray-900 focus:ring-accent focus:border-accent" placeholder="I am interested in {{ $property->title }}..." required></textarea>
                                    </div>
                                    <button type="submit" class="w-full bg-[#111827] text-white font-medium py-3 rounded-lg hover:bg-black transition shadow-lg shadow-gray-300 transform active:scale-95 duration-100">
                                        Contact Agent
                                    </button>
                                </form>
                                <p class="text-xs text-gray-400 mt-4 text-center">Typically replies within 2 hours</p>
                            @else
                                <a href="{{ route('admin.properties.edit', $property) }}" class="w-full block text-center bg-indigo-600 text-white font-medium py-3 rounded-lg hover:bg-indigo-700 transition">
                                    Edit This Listing
                                </a>
                            @endif
                        @endguest
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-main-layout>
