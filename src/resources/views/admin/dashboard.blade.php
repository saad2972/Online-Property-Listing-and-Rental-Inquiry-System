<x-admin-layout>
    <div style="margin-bottom: 2.5rem;">
        <h1 style="font-size: 2rem; font-weight: 700; color: #1e293b;">Dashboard Overview</h1>
        <p style="color: #64748b; font-size: 1.1rem;">Welcome back, {{ Auth::user()->name }}.</p>
    </div>

    <!-- Stats Cards (Properties, Users, Inquiries) -->
    <div class="stats-grid" style="grid-template-columns: repeat(3, 1fr);">
        <div class="stat-card">
            <div class="stat-info">
                <h3>Total Properties</h3>
                <div class="value">{{ $stats['properties'] }}</div>
            </div>
            <div class="stat-icon" style="background: rgba(59, 130, 246, 0.1); color: #3b82f6;">
                <i class="fas fa-building"></i>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-info">
                <h3>Total Users</h3>
                <div class="value">{{ $stats['users'] }}</div>
            </div>
            <div class="stat-icon" style="background: rgba(16, 185, 129, 0.1); color: #10b981;">
                <i class="fas fa-users"></i>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-info">
                <h3>Total Inquiries</h3>
                <div class="value">{{ $stats['inquiries'] }}</div>
            </div>
            <div class="stat-icon" style="background: rgba(245, 158, 11, 0.1); color: #f59e0b;">
                <i class="fas fa-comments"></i>
            </div>
        </div>
    </div>

    <!-- Recent Inquiries Table -->
    <div class="table-container" style="margin-bottom: 2.5rem;">
        <div style="padding: 1.5rem; border-bottom: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center;">
            <h3 style="margin: 0; font-size: 1.25rem; font-weight: 700;">Recent Inquiries</h3>
            <a href="{{ route('admin.inquiries.index') }}" style="font-size: 1rem; color: #3b82f6; text-decoration: none; font-weight: 600;">View All</a>
        </div>
        <table>
            <thead>
                <tr>
                    <th>Property</th>
                    <th>User</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($recentInquiries as $inquiry)
                    <tr>
                        <td>{{ Str::limit($inquiry->property->title, 20) }}</td>
                        <td>{{ $inquiry->user->name }}</td>
                        <td>{{ $inquiry->created_at->format('M d, Y') }}</td>
                        <td>
                             @if($inquiry->status == 'pending')
                                <span class="badge badge-yellow">Pending</span>
                            @else
                                <span class="badge badge-green">Responded</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('admin.inquiries.show', $inquiry) }}" class="btn btn-primary" style="padding: 0.35rem 0.75rem; font-size: 0.85rem;">
                                View
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Recent Properties Table -->
     <div class="table-container">
        <div style="padding: 1.5rem; border-bottom: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center;">
            <h3 style="margin: 0; font-size: 1.25rem; font-weight: 700;">Recent Properties</h3>
            <a href="{{ route('admin.properties.index') }}" style="font-size: 1rem; color: #3b82f6; text-decoration: none; font-weight: 600;">View All</a>
        </div>
        <table>
             <thead>
                <tr>
                    <th>Title</th>
                    <th>Price</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                 @foreach(\App\Models\Property::latest()->take(5)->get() as $property)
                    <tr>
                        <td>{{ Str::limit($property->title, 25) }}</td>
                        <td>${{ number_format($property->price) }}</td>
                        <td>
                            @if($property->status == 'available')
                                <span class="badge badge-green">Available</span>
                            @elseif($property->status == 'rented')
                                <span class="badge badge-yellow">Rented</span>
                            @else
                                <span class="badge badge-red">Sold</span>
                            @endif
                        </td>
                        <td>
                             <a href="{{ route('admin.properties.edit', $property) }}" class="btn" style="background: #e0f2fe; color: #0284c7; padding: 0.35rem 0.75rem;">
                                <i class="fas fa-edit"></i>
                            </a>
                        </td>
                    </tr>
                 @endforeach
            </tbody>
        </table>
     </div>
</x-admin-layout>
