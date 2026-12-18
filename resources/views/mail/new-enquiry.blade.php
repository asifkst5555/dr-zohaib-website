<x-mail::message>
# New {{ strtolower($enquiry->typeLabel()) }}

**Name:** {{ $enquiry->name }}
**Phone / WhatsApp:** {{ $enquiry->phone }}
@if($enquiry->concern)**Concern:** {{ $enquiry->concern }}
@endif
@if($enquiry->preferred_day || $enquiry->preferred_time)**Preferred time:** {{ $enquiry->preferred_day }} {{ $enquiry->preferred_time }}
@endif
@if($enquiry->message)
**Message:**
{{ $enquiry->message }}
@endif

<x-mail::button :url="route('admin.enquiries.show', $enquiry)">
Open in dashboard
</x-mail::button>
</x-mail::message>
