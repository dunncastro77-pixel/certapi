<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <title>{{ $certificate['certificate_id'] }}</title>
    </head>
    <body style="margin: 0;">
        @include('certificates.partials.canvas', ['certificate' => $certificate, 'forPdf' => true])
    </body>
</html>
