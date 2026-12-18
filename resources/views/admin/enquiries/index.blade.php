@extends('admin.layout')
@php use App\Models\Enquiry; @endphp
@section('title', 'Inquiries')
@section('content')
<h1 class="mb-6 font-serif text-3xl text-ink">Callback &amp; appointment inquiries</h1>

<div class="mb-4 flex flex-wrap items-end gap-2">
    <a href="{{ route('admin.enquiries.index') }}" @class(['a-btn-light', 'bg-sand' => ! $status])>All</a>
    @foreach(Enquiry::STATUSES as $key => $label)
        <a href="{{ route('admin.enquiries.index', ['status' => $key]) }}" @class(['a-btn-light', 'bg-sand' => $status === $key])>{{ $label }} ({{ $counts[$key] ?? 0 }})</a>
    @endforeach
    <form method="GET" class="ml-auto flex gap-2">
        @if($status)<input type="hidden" name="status" value="{{ $status }}">@endif
        <label class="sr-only" for="q">Search by name or phone</label>
        <input id="q" name="q" value="{{ request('q') }}" placeholder="Search name or phone" class="a-input w-56">
        <button class="a-btn-light">Search</button>
    </form>
</div>

<div class="a-card overflow-x-auto p-0">
    <table class="a-table">
        <thead><tr><th>Received</th><th>Name</th><th>Phone</th><th>Type</th><th>Concern</th><th>Status</th><th><span class="sr-only">Actions</span></th></tr></thead>
        <tbody>
        @forelse($enquiries as $e)
            <tr @class(['bg-copper-soft/40' => $e->status === 'new'])>
                <td class="whitespace-nowrap">{{ $e->created_at->format('j M, H:i') }}</td>
                <td class="font-semibold text-ink">{{ $e->name }}</td>
                <td class="whitespace-nowrap"><a class="underline" href="tel:{{ preg_replace('/[^\d+]/', '', $e->phone) }}">{{ $e->phone }}</a></td>
                <td>{{ $e->typeLabel() }}</td>
                <td>{{ $e->concern ?? '—' }}</td>
                <td>{{ Enquiry::STATUSES[$e->status] ?? $e->status }}</td>
                <td class="text-right"><a class="a-btn-light" href="{{ route('admin.enquiries.show', $e) }}">Open</a></td>
            </tr>
        @empty
            <tr><td colspan="7" class="text-gray-500">No inquiries found.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $enquiries->links() }}</div>
@endsection
