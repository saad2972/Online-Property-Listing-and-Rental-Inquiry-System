<x-admin-layout>
    <div class="py-6">
        <!-- Page Header -->
        <div class="max-w-4xl mx-auto px-6 mb-6">
            <div class="flex justify-between items-center">
                <div>
                    <a href="{{ route('admin.properties.index') }}" class="text-sm text-gray-500 hover:text-gray-700 flex items-center mb-2">
                        <i class="fas fa-arrow-left mr-2"></i> Back to Properties
                    </a>
                    <h1 class="text-2xl font-bold text-gray-800">Add New Property</h1>
                    <p class="text-gray-500 text-sm mt-1">Fill in the details below to create a new property listing</p>
                </div>
            </div>
        </div>

        <div class="max-w-4xl mx-auto px-6">
            <form method="POST" action="{{ route('admin.properties.store') }}" enctype="multipart/form-data" id="propertyForm">
                @csrf

                <!-- Basic Information Card -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                        <i class="fas fa-info-circle mr-2 text-blue-600"></i> Basic Information
                    </h3>

                    <!-- Title -->
                    <div class="mb-4">
                        <x-input-label for="title" :value="__('Property Title')" />
                        <x-text-input id="title" class="block mt-1 w-full" type="text" name="title" :value="old('title')" required autofocus placeholder="Enter property title..." />
                        <x-input-error :messages="$errors->get('title')" class="mt-2" />
                    </div>

                    <!-- Description -->
                    <div class="mb-4">
                        <x-input-label for="description" :value="__('Description')" />
                        <textarea id="description" name="description" class="block mt-1 w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50" rows="4" required placeholder="Describe the property features, amenities, etc...">{{ old('description') }}</textarea>
                        <x-input-error :messages="$errors->get('description')" class="mt-2" />
                    </div>

                    <!-- Location -->
                    <div>
                        <x-input-label for="location" :value="__('Location')" />
                        <div class="relative mt-1">
                            <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                                <i class="fas fa-map-marker-alt"></i>
                            </span>
                            <x-text-input id="location" class="block w-full pl-10" type="text" name="location" :value="old('location')" required placeholder="City, State or Address" />
                        </div>
                        <x-input-error :messages="$errors->get('location')" class="mt-2" />
                    </div>
                </div>

                <!-- Property Details Card -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                        <i class="fas fa-home mr-2 text-green-600"></i> Property Details
                    </h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <!-- Price -->
                        <div>
                            <x-input-label for="price" :value="__('Price ($)')" />
                            <div class="relative mt-1">
                                <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">$</span>
                                <x-text-input id="price" class="block w-full pl-8" type="number" step="0.01" name="price" :value="old('price')" required placeholder="0.00" />
                            </div>
                            <x-input-error :messages="$errors->get('price')" class="mt-2" />
                        </div>

                        <!-- Rooms -->
                        <div>
                            <x-input-label for="rooms" :value="__('Bedrooms')" />
                            <x-text-input id="rooms" class="block mt-1 w-full" type="number" name="rooms" :value="old('rooms')" required placeholder="Number of bedrooms" />
                            <x-input-error :messages="$errors->get('rooms')" class="mt-2" />
                        </div>

                        <!-- Type -->
                        <div>
                            <x-input-label for="type" :value="__('Listing Type')" />
                            <select id="type" name="type" class="block mt-1 w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                                <option value="rent" {{ old('type') == 'rent' ? 'selected' : '' }}>For Rent</option>
                                <option value="sale" {{ old('type') == 'sale' ? 'selected' : '' }}>For Sale</option>
                            </select>
                            <x-input-error :messages="$errors->get('type')" class="mt-2" />
                        </div>

                        <!-- Status -->
                        <div>
                            <x-input-label for="status" :value="__('Status')" />
                            <select id="status" name="status" class="block mt-1 w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                                <option value="available" {{ old('status', 'available') == 'available' ? 'selected' : '' }}>Available</option>
                                <option value="sold" {{ old('status') == 'sold' ? 'selected' : '' }}>Sold</option>
                                <option value="rented" {{ old('status') == 'rented' ? 'selected' : '' }}>Rented</option>
                            </select>
                            <x-input-error :messages="$errors->get('status')" class="mt-2" />
                        </div>
                    </div>
                </div>

                <!-- Images Card -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                        <i class="fas fa-images mr-2 text-purple-600"></i> Property Images
                    </h3>

                    <!-- Image Preview Area -->
                    <div id="imagePreviewContainer" class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-4" style="display: none;">
                        <!-- Previews will be added here by JavaScript -->
                    </div>

                    <!-- Upload Area -->
                    <div id="uploadArea" class="border-2 border-dashed border-gray-300 rounded-xl p-8 text-center hover:border-blue-400 transition cursor-pointer" onclick="document.getElementById('cover_image').click()">
                        <i class="fas fa-cloud-upload-alt text-4xl text-gray-400 mb-3"></i>
                        <p class="text-gray-600 font-medium">Click to upload images</p>
                        <p class="text-gray-400 text-sm mt-1">PNG, JPG, GIF up to 5MB</p>
                        <input id="cover_image" type="file" name="cover_image" class="hidden" accept="image/*" onchange="previewImages(event)">
                    </div>

                    <!-- Add More Button (shown after upload) -->
                    <div id="addMoreContainer" class="mt-4" style="display: none;">
                        <button type="button" onclick="document.getElementById('cover_image').click()" class="inline-flex items-center px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition">
                            <i class="fas fa-plus mr-2"></i> Add More Images
                        </button>
                    </div>

                    <x-input-error :messages="$errors->get('cover_image')" class="mt-2" />
                </div>

                <!-- Action Buttons -->
                <div class="flex items-center justify-end gap-4">
                    <a href="{{ route('admin.properties.index') }}" class="px-6 py-2.5 text-gray-600 hover:text-gray-800 font-medium transition">Cancel</a>
                    <button type="submit" class="px-6 py-2.5 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition font-medium flex items-center">
                        <i class="fas fa-plus mr-2"></i> Create Property
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        let uploadedFiles = [];

        function previewImages(event) {
            const files = event.target.files;
            const container = document.getElementById('imagePreviewContainer');
            const uploadArea = document.getElementById('uploadArea');
            const addMoreContainer = document.getElementById('addMoreContainer');
            
            for (let file of files) {
                if (!file.type.startsWith('image/')) continue;
                
                const reader = new FileReader();
                reader.onload = function(e) {
                    const previewId = 'preview-' + Date.now() + Math.random().toString(36).substr(2, 9);
                    
                    const div = document.createElement('div');
                    div.id = previewId;
                    div.className = 'relative group';
                    div.innerHTML = `
                        <img src="${e.target.result}" class="w-full h-32 object-cover rounded-lg border border-gray-200">
                        <button type="button" onclick="removeImage('${previewId}')" class="absolute -top-2 -right-2 w-6 h-6 bg-red-500 text-white rounded-full flex items-center justify-center hover:bg-red-600 transition shadow-lg">
                            <i class="fas fa-times text-xs"></i>
                        </button>
                    `;
                    container.appendChild(div);
                };
                reader.readAsDataURL(file);
            }
            
            container.style.display = 'grid';
            uploadArea.classList.add('border-green-400', 'bg-green-50');
            uploadArea.querySelector('p').textContent = 'Image selected!';
            addMoreContainer.style.display = 'block';
        }

        function removeImage(previewId) {
            const element = document.getElementById(previewId);
            if (element) {
                element.remove();
            }
            
            const container = document.getElementById('imagePreviewContainer');
            if (container.children.length === 0) {
                container.style.display = 'none';
                document.getElementById('addMoreContainer').style.display = 'none';
                const uploadArea = document.getElementById('uploadArea');
                uploadArea.classList.remove('border-green-400', 'bg-green-50');
                uploadArea.querySelector('p').textContent = 'Click to upload images';
                document.getElementById('cover_image').value = '';
            }
        }
    </script>
</x-admin-layout>

