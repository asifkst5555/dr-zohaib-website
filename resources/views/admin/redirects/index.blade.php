@extends('admin.layout')
@section('title', 'Redirects')
@section('content')
<h1 class="mb-2 font-serif text-3xl text-ink">Redirects</h1>
<p class="mb-6 text-gray-500">When you change a page's URL slug, a permanent (301) redirect from the old address is added here automatically. You can also add one manually, e.g. for pages from an old website.</p>

<form method="POST" action="{{ route('admin.redirects.store') }}" class="a-card mb-6 grid gap-4 sm:grid-cols-[1fr_1fr_auto] sm:items-end">
    @csrf
    <x-admin.input name="from_path" label="Old path" placeholder="/old-page" required />
    <x-admin.input name="to_path" label="New path" placeholder="/treatments/joint-replacement" required />
    <button class="a-btn">Add redirect</button>
</form>

<div class="a-card overflow-x-auto p-0">
    <table class="a-table">
        <thead><tr><th>From</th><th>To</th><th>Hits</th><th><span class="sr-only">Actions</span></th></tr></thead>
        <tbody>
        @forelse($redirects as $r)
            <tr>
                <td>{{ $r->from_path }}</td><td>{{ $r->to_path }}</td><td>{{ $r->hits }}</td>
                <td class="text-right">
                    <form method="POST" action="{{ route('admin.redirects.destroy', $r) }}" onsubmit="return confirm('Remove this redirect?')">@csrf @method('DELETE')<button class="a-btn-danger">Remove</button></form>
                </td>
            </tr>
        @empty
            <tr><td colspan="4" class="text-gray-500">No redirects yet.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $redirects->links() }}</div>
@endsection
