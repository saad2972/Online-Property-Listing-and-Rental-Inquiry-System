@php
    $layout = auth()->user()->role === 'admin' ? 'admin-layout' : 'main-layout';
@endphp

<x-dynamic-component :component="$layout">
    <div class="container section">
        <!-- Account Settings Page -->
        <h2 class="text-2xl font-bold text-gray-800 mb-6">Account Settings</h2>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            
            <!-- Profile Information -->
            <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                <h3 class="text-lg font-semibold text-gray-700 mb-4 pb-2 border-b border-gray-100">Profile Information</h3>
                
                <form method="post" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    @method('patch')

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-600 mb-1">First Name</label>
                            <input type="text" name="name" class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500" value="{{ old('name', $user->name) }}" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-600 mb-1">Last Name</label>
                            <input type="text" name="last_name" class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500" value="{{ old('last_name', $user->last_name) }}" required>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-600 mb-1">Email</label>
                        <input type="email" name="email" class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500" value="{{ old('email', $user->email) }}" required>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-600 mb-1">Contact Number</label>
                        <input type="text" name="contact_number" class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500" value="{{ old('contact_number', $user->contact_number) }}">
                    </div>

                    <div>
                         <label class="block text-sm font-medium text-gray-600 mb-1">Address</label>
                         <textarea name="address" rows="3" class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">{{ old('address', $user->address) }}</textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-600 mb-1">Profile Avatar</label>
                        <div class="flex items-center space-x-4">
                            @if($user->avatar)
                                <img src="{{ asset('storage/' . $user->avatar) }}" alt="Avatar" class="h-12 w-12 rounded-full object-cover border border-gray-200">
                            @endif
                            <input type="file" name="avatar" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                        </div>
                    </div>

                    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">Save Changes</button>
                    
                    @if (session('status') === 'profile-updated')
                        <span class="text-green-600 text-sm ml-2">Saved successfully.</span>
                    @endif
                </form>
            </div>

            <!-- Update Password -->
            <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 h-fit">
                <h3 class="text-lg font-semibold text-gray-700 mb-4 pb-2 border-b border-gray-100">Update Password</h3>
                
                <form method="post" action="{{ route('password.update') }}" class="space-y-4">
                    @csrf
                    @method('put')

                    <div>
                        <label class="block text-sm font-medium text-gray-600 mb-1">Current Password</label>
                        <input type="password" name="current_password" class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500" required>
                    </div>

                    <div>
                         <label class="block text-sm font-medium text-gray-600 mb-1">New Password</label>
                         <input type="password" name="password" class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500" required>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-600 mb-1">Confirm Password</label>
                        <input type="password" name="password_confirmation" class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500" required>
                    </div>

                    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">Update Password</button>

                    @if (session('status') === 'password-updated')
                        <span class="text-green-600 text-sm ml-2">Password updated.</span>
                    @endif
                </form>
            </div>

        </div>
    </div>
</x-dynamic-component>
