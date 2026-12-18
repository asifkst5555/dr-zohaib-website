@props(['type', 'submit', 'hint' => null, 'idPrefix' => 'f'])
@php
    use App\Models\Enquiry;
    use App\Support\Icon;
    // Only show errors / old input on the form that was actually submitted.
    $mine = old('type') === $type;
    $err = fn ($field) => $mine ? $errors->first($field) : null;
    $val = fn ($field, $default = null) => $mine ? old($field, $default) : $default;
    $id = fn ($field) => $idPrefix.'-'.$field;
@endphp
<form class="form" method="POST" action="{{ route('enquiries.store') }}" novalidate>
    @csrf
    <input type="hidden" name="type" value="{{ $type }}">
    <input type="hidden" name="source_page" value="{{ url()->current() }}">
    <input type="hidden" name="started_at" value="{{ now()->timestamp }}">
    <div class="hp-field" aria-hidden="true">
        <label for="{{ $id('website') }}">Leave this field empty</label>
        <input type="text" id="{{ $id('website') }}" name="website" tabindex="-1" autocomplete="off">
    </div>

    @if($mine && $errors->any())
        <div class="alert-error" role="alert">Please check the highlighted fields below.</div>
    @endif

    @if($type === 'symptom_callback')
        <fieldset class="field chips-field">
            <legend>What's troubling you?</legend>
            <div class="choice-row">
                @foreach(Enquiry::CONCERNS as $opt)
                    <label class="choice"><input type="radio" name="concern" value="{{ $opt }}" @checked($val('concern') === $opt)><span>{{ $opt }}</span></label>
                @endforeach
            </div>
            @if($e = $err('concern'))<p class="field-error">{{ $e }}</p>@endif
        </fieldset>
        <div class="field">
            <label for="{{ $id('message') }}">A few words about your symptoms <span class="optional">(optional)</span></label>
            <textarea id="{{ $id('message') }}" name="message" rows="3" maxlength="2000" placeholder="e.g. My knee hurts on stairs and swells in the evening">{{ $val('message') }}</textarea>
        </div>
    @endif

    <div class="form-row">
        <div class="field">
            <label for="{{ $id('name') }}">Your name</label>
            <input id="{{ $id('name') }}" name="name" value="{{ $val('name') }}" required maxlength="120" autocomplete="name" @if($e = $err('name')) aria-invalid="true" aria-describedby="{{ $id('name') }}-err" @endif>
            @if($e)<p class="field-error" id="{{ $id('name') }}-err">{{ $e }}</p>@endif
        </div>
        <div class="field">
            <label for="{{ $id('phone') }}">Phone / WhatsApp</label>
            <input id="{{ $id('phone') }}" name="phone" type="tel" value="{{ $val('phone') }}" required maxlength="20" autocomplete="tel" inputmode="tel" placeholder="03XX XXXXXXX" @if($e = $err('phone')) aria-invalid="true" aria-describedby="{{ $id('phone') }}-err" @endif>
            @if($e)<p class="field-error" id="{{ $id('phone') }}-err">{{ $e }}</p>@endif
        </div>
    </div>

    @if($type === 'consultation_call')
        <div class="form-row">
            <div class="field">
                <label for="{{ $id('day') }}">Preferred day</label>
                <select id="{{ $id('day') }}" name="preferred_day">
                    @foreach(Enquiry::DAYS as $d)<option @selected($val('preferred_day') === $d)>{{ $d }}</option>@endforeach
                </select>
            </div>
            <div class="field">
                <label for="{{ $id('time') }}">Preferred time</label>
                <select id="{{ $id('time') }}" name="preferred_time">
                    @foreach(Enquiry::TIMES as $t)<option @selected($val('preferred_time') === $t)>{{ $t }}</option>@endforeach
                </select>
            </div>
        </div>
    @endif

    @if($type === 'contact')
        <div class="form-row">
            <div class="field">
                <label for="{{ $id('concern') }}">Main concern</label>
                <select id="{{ $id('concern') }}" name="concern">
                    @foreach(Enquiry::CONCERNS as $opt)<option @selected($val('concern') === $opt)>{{ $opt }}</option>@endforeach
                </select>
            </div>
            <div class="field">
                <label for="{{ $id('ptype') }}">Where are you based?</label>
                <select id="{{ $id('ptype') }}" name="patient_type">
                    <option value="local" @selected($val('patient_type') === 'local')>Faisalabad &amp; nearby</option>
                    <option value="travel" @selected($val('patient_type') === 'travel')>Another city in Pakistan</option>
                    <option value="abroad" @selected($val('patient_type') === 'abroad')>Outside Pakistan</option>
                </select>
            </div>
        </div>
        <div class="form-row">
            <div class="field">
                <label for="{{ $id('city') }}">City or country <span class="optional">(optional)</span></label>
                <input id="{{ $id('city') }}" name="city" value="{{ $val('city') }}" maxlength="80">
            </div>
            <div class="field">
                <label for="{{ $id('email') }}">Email <span class="optional">(optional)</span></label>
                <input id="{{ $id('email') }}" name="email" type="email" value="{{ $val('email') }}" maxlength="190" autocomplete="email" @if($e = $err('email')) aria-invalid="true" @endif>
                @if($e)<p class="field-error">{{ $e }}</p>@endif
            </div>
        </div>
        <div class="field">
            <label for="{{ $id('message') }}">Tell us a little more <span class="optional">(optional, Urdu or English)</span></label>
            <textarea id="{{ $id('message') }}" name="message" rows="4" maxlength="2000" placeholder="How long have you had the problem? Any previous treatment or surgery?">{{ $val('message') }}</textarea>
        </div>
    @endif

    <label class="consent">
        <input type="checkbox" name="consent" value="1" required @checked($val('consent'))>
        <span>I agree to be contacted by phone or WhatsApp about this inquiry. My details are kept confidential.</span>
    </label>
    @if($e = $err('consent'))<p class="field-error">{{ $e }}</p>@endif
    @if($e = $err('website'))<p class="field-error">{{ $e }}</p>@endif

    <button class="btn btn-primary" type="submit">{{ Icon::svg($type === 'consultation_call' ? 'calendar' : 'phone') }} {{ $submit }}</button>
    @if($hint)<p class="form-hint">{{ $hint }}</p>@endif
</form>
