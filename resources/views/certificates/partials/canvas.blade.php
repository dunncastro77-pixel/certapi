@php
    $theme = match ($certificate['template']) {
        'red' => ['primary' => '#991B1B', 'secondary' => '#DC2626', 'surface' => '#FFF7F7', 'text' => '#3F0B0B'],
        'white' => ['primary' => '#E2E8F0', 'secondary' => '#1E3A8A', 'surface' => '#FFFFFF', 'text' => '#0F172A'],
        default => ['primary' => '#1E3A8A', 'secondary' => '#2563EB', 'surface' => '#EFF6FF', 'text' => '#0F172A'],
    };

    $backgroundImage = $forPdf ? public_path('images/testimg.jpg') : asset('images/testimg.jpg');
@endphp

<div style="position: relative; overflow: hidden; border-radius: 32px; border: 12px solid {{ $theme['primary'] }}; background: {{ $theme['surface'] }}; color: {{ $theme['text'] }}; min-height: 760px; padding: 56px; font-family: 'DejaVu Sans', sans-serif;">
    <img src="{{ $backgroundImage }}" alt="" style="position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; opacity: 0.09;">
    <div style="position: absolute; inset: 18px; border: 2px solid {{ $theme['secondary'] }}; border-radius: 24px;"></div>

    <div style="position: relative; z-index: 1; text-align: center;">
        <div style="display: inline-block; padding: 12px 20px; border-radius: 999px; background: {{ $theme['primary'] }}; color: white; font-size: 12px; letter-spacing: 0.35em; text-transform: uppercase;">
            ACLC Student Certificate Generator
        </div>

        <h1 style="margin: 36px 0 8px; font-size: 54px; letter-spacing: 0.12em; text-transform: uppercase;">Certificate of Participation</h1>
        <p style="margin: 0; font-size: 18px;">This certifies that</p>
        <h2 style="margin: 28px 0 16px; font-size: 44px; color: {{ $theme['secondary'] }};">{{ $certificate['participant_name'] }}</h2>
        <p style="margin: 0 auto; max-width: 780px; font-size: 18px; line-height: 1.8;">
            has successfully participated in <strong>{{ $certificate['event_title'] }}</strong> held on
            <strong>{{ $certificate['event_date'] }}</strong>, organized by <strong>{{ $certificate['organizer_name'] }}</strong>.
        </p>

        <div style="display: table; width: 100%; margin-top: 56px;">
            <div style="display: table-cell; width: 50%; vertical-align: top; text-align: left;">
                <p style="margin: 0; font-size: 13px; letter-spacing: 0.2em; text-transform: uppercase; color: {{ $theme['secondary'] }};">Certificate ID</p>
                <p style="margin: 10px 0 0; font-size: 28px; font-weight: bold;">{{ $certificate['certificate_id'] }}</p>
                <p style="margin: 18px 0 0; font-size: 13px; letter-spacing: 0.2em; text-transform: uppercase; color: {{ $theme['secondary'] }};">Verification Link</p>
                <p style="margin: 10px 0 0; font-size: 16px;">{{ $certificate['verification_url'] }}</p>
            </div>

            <div style="display: table-cell; width: 50%; vertical-align: top; text-align: right;">
                <div style="display: inline-block; width: 180px; padding: 14px; border-radius: 24px; background: white;">
                    {!! $certificate['qr_code_svg'] !!}
                </div>
            </div>
        </div>
    </div>
</div>
