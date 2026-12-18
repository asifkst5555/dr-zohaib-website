{{-- Two-option callback card: consultation call or share symptoms. Alpine.js switches tabs; both forms work without JS. --}}
@php use App\Support\Icon; $start = old('type') === 'symptom_callback' ? 'symptoms' : 'call'; @endphp
<div class="callback-card" id="enquiry-sent" x-data="{ tab: '{{ $start }}' }">
    @if(session('enquiry_sent'))
        <div class="alert-success" role="status">
            {{ Icon::svg('check') }}
            <div><strong>Your request has been received.</strong><br>{{ session('enquiry_sent') }}</div>
        </div>
    @else
        <div class="tabs" role="tablist" aria-label="Choose how we contact you">
            <button class="tab" type="button" role="tab" id="tab-call" aria-controls="panel-call"
                    :class="{ 'is-on': tab === 'call' }" :aria-selected="(tab === 'call').toString()" @click="tab = 'call'">
                {{ Icon::svg('calendar') }} Schedule a consultation call
            </button>
            <button class="tab" type="button" role="tab" id="tab-symptoms" aria-controls="panel-symptoms"
                    :class="{ 'is-on': tab === 'symptoms' }" :aria-selected="(tab === 'symptoms').toString()" @click="tab = 'symptoms'">
                {{ Icon::svg('chat') }} Share your symptoms
            </button>
        </div>

        <div id="panel-call" role="tabpanel" aria-labelledby="tab-call" x-show="tab === 'call'">
            <p class="callback-desc">Speak with Dr. Zohaib by phone or video at a time that suits you. Your first call is free.</p>
            <x-enquiry-form type="consultation_call" submit="Request a consultation call" hint="We'll confirm your call time by phone or WhatsApp." id-prefix="cc" />
        </div>

        <div id="panel-symptoms" role="tabpanel" aria-labelledby="tab-symptoms" x-show="tab === 'symptoms'" x-cloak>
            <p class="callback-desc">Not ready for a consultation yet? Tell us what you're feeling and Dr. Zohaib's assistant will call you back to guide you on the next step.</p>
            <x-enquiry-form type="symptom_callback" submit="Request a callback" hint="No diagnosis needed. Just tell us what you're feeling." id-prefix="sc" />
        </div>
    @endif
</div>
