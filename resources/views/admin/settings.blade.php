@extends('admin.layout')
@section('title', 'Settings')
@section('content')
<h1 class="mb-6 font-serif text-3xl text-ink">Settings, contact details &amp; video</h1>

<form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data" class="grid max-w-4xl gap-6">
    @csrf @method('PUT')
    @foreach($fields as $group => $items)
        <section class="a-card grid gap-4">
            <h2 class="font-serif text-xl text-ink">{{ $group }}</h2>
            @foreach($items as $key => [$label, $rules, $help])
                @if(in_array($key, ['credentials', 'specialties', 'memberships']))
                    <x-admin.textarea :name="$key" :label="$label" :value="$values[$key] ?? ''" rows="7" :help="$help" />
                @else
                    <x-admin.input :name="$key" :label="$label" :value="$values[$key] ?? ''" :help="$help" />
                @endif
            @endforeach
            @if($group === 'Doctor')
                <div class="rounded-xl border border-line p-4">
                    <p class="a-label">Doctor's photo (used for social previews & structured data)</p>
                    @if(!empty($values['doctor_photo']))<img src="{{ \App\Support\Seo::imageUrl($values['doctor_photo']) }}" alt="" class="mb-2 h-28 rounded">@endif
                    <input type="file" name="doctor_photo_file" accept="image/jpeg,image/png,image/webp" class="text-sm" aria-label="Upload doctor's photo">
                </div>
            @endif
            @if($group === 'Introductory video')
                <div class="rounded-xl border border-line p-4">
                    <p class="a-label">Video cover image</p>
                    @if(!empty($values['intro_video_poster']))<img src="{{ \App\Support\Seo::imageUrl($values['intro_video_poster']) }}" alt="" class="mb-2 h-28 rounded">@endif
                    <input type="file" name="intro_video_poster_file" accept="image/jpeg,image/png,image/webp" class="text-sm" aria-label="Upload video cover image">
                    <p class="a-help">Shown before the video plays. Defaults to the doctor's photo.</p>
                </div>
            @endif
            @if($group === 'Search & display')
                <x-admin.check name="stethoscope_cursor" label="Stethoscope mouse pointer on desktop" :checked="($values['stethoscope_cursor'] ?? '1') === '1'" help="Shows a small stethoscope pointer over links and buttons on computers with a mouse." />
            @endif
        </section>
    @endforeach
    <div><button class="a-btn">Save settings</button></div>
</form>
@endsection
