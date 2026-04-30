<x-mail::message>
# Hello {{ $certificate->participant->full_name }},

Your certificate for **{{ $certificate->event->title }}** is ready.

Event Date: {{ $certificate->event->event_date->format('F d, Y') }}

Facilitator: {{ $certificate->event->organizer_name }}

Certificate ID: {{ $certificate->certificate_id }}

<x-mail::button :url="route('certificates.verify', $certificate->certificate_id)">
Verify Certificate
</x-mail::button>

Your personalized image certificate is attached to this email.

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
