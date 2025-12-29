<x-main-layout>
    <div class="container section">
        <h1 class="text-center mb-2">My Inquiries</h1>

        @if($inquiries->count() > 0)
            <div style="background: white; border-radius: 8px; box-shadow: var(--shadow); overflow: hidden;">
                <table style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="background: #f8fafc; border-bottom: 1px solid #e2e8f0;">
                            <th style="padding: 1rem; text-align: left;">Property</th>
                            <th style="padding: 1rem; text-align: left;">Message</th>
                            <th style="padding: 1rem; text-align: left;">Date</th>
                            <th style="padding: 1rem; text-align: left;">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($inquiries as $inquiry)
                            <tr style="border-bottom: 1px solid #f1f5f9;">
                                <td style="padding: 1rem;">
                                    <a href="{{ route('properties.show', $inquiry->property) }}" style="font-weight: 600; color: var(--primary);">
                                        {{ $inquiry->property->title }}
                                    </a>
                                </td>
                                <td style="padding: 1rem; color: var(--text-muted);">
                                    {{ Str::limit($inquiry->message, 50) }}
                                </td>
                                <td style="padding: 1rem; white-space: nowrap; color: var(--text-muted); font-size: 0.9rem;">
                                    {{ $inquiry->created_at->format('M d, Y') }}
                                </td>
                                <td style="padding: 1rem;">
                                    <span style="padding: 0.25rem 0.75rem; border-radius: 9999px; font-size: 0.85rem; font-weight: 600; background: #e0f2fe; color: #0284c7;">
                                        Sent
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <div class="mt-2">
                {{ $inquiries->links() }}
            </div>
        @else
            <div class="text-center" style="padding: 4rem; background: white; border-radius: 8px; box-shadow: var(--shadow);">
                <i class="far fa-paper-plane" style="font-size: 3rem; color: #cbd5e1; margin-bottom: 1rem;"></i>
                <h3 style="color: var(--text-muted);">You haven't made any inquiries yet.</h3>
                <a href="{{ route('properties.index') }}" class="btn btn-primary mt-2">Find Properties</a>
            </div>
        @endif
    </div>
</x-main-layout>
