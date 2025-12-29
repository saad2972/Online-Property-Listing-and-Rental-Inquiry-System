<x-admin-layout>
    <div style="margin-bottom: 2rem; display: flex; justify-content: space-between; align-items: center;">
        <h2 style="font-size: 1.75rem; font-weight: 700; color: #1e293b;">Inquiries Management</h2>
        <span style="color: #64748b;">Total: {{ $inquiries->total() }}</span>
    </div>

    <div class="card" style="padding: 0; border: 1px solid #e2e8f0; border-radius: 8px; overflow: hidden;">
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="background: #f8fafc; border-bottom: 1px solid #e2e8f0;">
                    <th style="padding: 1rem 1.5rem; text-align: left; font-weight: 600; color: #64748b; font-size: 0.85rem; text-transform: uppercase;">User</th>
                    <th style="padding: 1rem 1.5rem; text-align: left; font-weight: 600; color: #64748b; font-size: 0.85rem; text-transform: uppercase;">Property</th>
                    <th style="padding: 1rem 1.5rem; text-align: left; font-weight: 600; color: #64748b; font-size: 0.85rem; text-transform: uppercase;">Message</th>
                    <th style="padding: 1rem 1.5rem; text-align: left; font-weight: 600; color: #64748b; font-size: 0.85rem; text-transform: uppercase;">Status</th>
                    <th style="padding: 1rem 1.5rem; text-align: left; font-weight: 600; color: #64748b; font-size: 0.85rem; text-transform: uppercase;">Date</th>
                    <th style="padding: 1rem 1.5rem; text-align: left; font-weight: 600; color: #64748b; font-size: 0.85rem; text-transform: uppercase;">Action</th>
                </tr>
            </thead>
            <tbody style="background: white;">
                @foreach($inquiries as $inquiry)
                    <tr style="border-bottom: 1px solid #f1f5f9; transition: background 0.1s;" onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background='white'">
                        <td style="padding: 1rem 1.5rem;">
                            <div style="font-weight: 600; color: #1e293b;">{{ $inquiry->user->name }}</div>
                            <div style="color: #64748b; font-size: 0.85rem;">{{ $inquiry->user->email }}</div>
                        </td>
                        <td style="padding: 1rem 1.5rem;">
                            <a href="{{ route('properties.show', $inquiry->property) }}" target="_blank" style="color: #3b82f6; font-weight: 500; text-decoration: none;">
                                {{ Str::limit($inquiry->property->title, 25) }}
                            </a>
                        </td>
                        <td style="padding: 1rem 1.5rem; color: #475569;">
                            {{ Str::limit($inquiry->message, 40) }}
                        </td>
                        <td style="padding: 1rem 1.5rem;">
                             @if($inquiry->status == 'pending')
                                <span style="display: inline-block; padding: 0.25rem 0.75rem; border-radius: 9999px; font-size: 0.75rem; font-weight: 600; background: #fffbeb; color: #b45309;">
                                    Pending
                                </span>
                            @else
                                <span style="display: inline-block; padding: 0.25rem 0.75rem; border-radius: 9999px; font-size: 0.75rem; font-weight: 600; background: #dcfce7; color: #15803d;">
                                    Responded
                                </span>
                            @endif
                        </td>
                        <td style="padding: 1rem 1.5rem; color: #64748b; font-size: 0.9rem;">
                            {{ $inquiry->created_at->diffForHumans() }}
                        </td>
                        <td style="padding: 1rem 1.5rem;">
                            <a href="{{ route('admin.inquiries.show', $inquiry) }}" style="display: inline-flex; align-items: center; justify-content: center; padding: 0.5rem 1rem; background: #0f172a; color: white; border-radius: 6px; font-size: 0.85rem; font-weight: 500; text-decoration: none; transition: background 0.2s;">
                                Reply
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div style="margin-top: 2rem;">
        {{ $inquiries->links() }}
    </div>
</x-admin-layout>
