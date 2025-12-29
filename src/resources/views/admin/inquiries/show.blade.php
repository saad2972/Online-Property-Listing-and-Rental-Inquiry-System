<x-admin-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Inquiry Details') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            
            <!-- Property Card -->
            <div class="bg-white shadow-sm overflow-hidden sm:rounded-lg mb-6 border border-gray-100">
                <div class="px-6 py-5 border-b border-gray-100 bg-gray-50 flex justify-between items-center">
                    <h3 class="text-lg font-medium text-gray-900">Property Information</h3>
                    <a href="{{ route('properties.show', $inquiry->property) }}" class="text-sm text-indigo-700 hover:text-indigo-900 font-medium">View Property &rarr;</a>
                </div>
                <div class="px-6 py-5">
                    <dl class="grid grid-cols-1 md:grid-cols-2 gap-x-4 gap-y-4">
                        <div class="sm:col-span-1">
                            <dt class="text-sm font-medium text-gray-500">Property Title</dt>
                            <dd class="mt-1 text-sm text-gray-900 font-semibold">{{ $inquiry->property->title }}</dd>
                        </div>
                        <div class="sm:col-span-1">
                            <dt class="text-sm font-medium text-gray-500">Location</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $inquiry->property->location }}</dd>
                        </div>
                    </dl>
                </div>
            </div>

            <!-- Message Card -->
            <div class="bg-white shadow-sm overflow-hidden sm:rounded-lg mb-6 border border-gray-100">
                <div class="px-6 py-5 border-b border-gray-100 bg-gray-50">
                    <h3 class="text-lg font-medium text-gray-900">Inquiry Message</h3>
                    <p class="mt-1 max-w-2xl text-sm text-gray-500">From: <span class="font-medium text-gray-900">{{ $inquiry->user->name }}</span> ({{ $inquiry->user->email }})</p>
                </div>
                <div class="px-6 py-6">
                    <div class="bg-gray-50 p-4 rounded-md border border-gray-200 text-gray-800 text-base leading-relaxed">
                        "{{ $inquiry->message }}"
                    </div>
                </div>
            </div>

            <!-- Response Section -->
            <div class="bg-white shadow-sm overflow-hidden sm:rounded-lg border border-gray-100">
                <div class="px-6 py-5 border-b border-gray-100 bg-gray-50">
                    <h3 class="text-lg font-medium text-gray-900">Admin Response</h3>
                </div>
                <div class="px-6 py-6">
                    @if($inquiry->status === 'responded')
                        <div class="bg-green-50 p-4 rounded-md border border-green-200">
                            <div class="flex">
                                <div class="flex-shrink-0">
                                    <i class="fas fa-check-circle text-green-400"></i>
                                </div>
                                <div class="ml-3">
                                    <h3 class="text-sm font-medium text-green-800">Response Sent</h3>
                                    <div class="mt-2 text-sm text-green-700">
                                        <p>{{ $inquiry->response }}</p>
                                    </div>
                                    <div class="mt-4">
                                        <div class="-mx-2 -my-1.5 flex">
                                            <span class="px-2 py-1.5 rounded-md text-xs font-medium text-green-600">
                                                By Admin &bull; {{ $inquiry->updated_at->format('M d, Y H:i') }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @else
                        <form method="POST" action="{{ route('admin.inquiries.update', $inquiry) }}">
                            @csrf
                            @method('PUT')
                            <div>
                                <x-input-label for="response" :value="__('Write a Response')" />
                                <p class="text-sm text-gray-500 mb-2">This response will be visible to the user in their inquiry dashbaord.</p>
                                <textarea id="response" name="response" rows="5" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-900 focus:ring focus:ring-indigo-200 focus:ring-opacity-50" placeholder="Type your reply here..." required></textarea>
                            </div>
                            <div class="mt-4 flex justify-end items-center gap-4">
                                <a href="{{ route('admin.inquiries.index') }}" class="text-gray-600 hover:text-gray-900 font-medium text-sm">Cancel</a>
                                <x-primary-button>
                                    {{ __('Send Response') }} <i class="fas fa-paper-plane ml-2"></i>
                                </x-primary-button>
                            </div>
                        </form>
                    @endif
                </div>
            </div>
            
        </div>
    </div>
</x-admin-layout>
