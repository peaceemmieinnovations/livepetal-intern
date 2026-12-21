<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; color: #18181b; text-align: center; padding: 48px; }
        .frame { border: 3px solid #059669; border-radius: 24px; padding: 56px 40px; }
        .brand { color: #047857; letter-spacing: 4px; font-size: 13px; text-transform: uppercase; }
        h1 { font-size: 36px; margin: 18px 0 8px; }
        .name { font-size: 30px; font-weight: bold; margin: 28px 0 8px; }
        .course { font-size: 20px; color: #065f46; }
        .meta { margin-top: 40px; color: #52525b; font-size: 13px; }
    </style>
</head>
<body>
    <div class="frame">
        <p class="brand">LivePetal Intern</p>
        <h1>Certificate of Completion</h1>
        <p>This is to certify that</p>
        <p class="name">{{ $certificate->recipient_name }}</p>
        <p>successfully completed</p>
        <p class="course">{{ $certificate->course?->title }}</p>
        <p class="meta">
            Serial {{ $certificate->serial_number }} · Issued {{ $certificate->issued_at?->format('d M Y') }}<br>
            Verify: {{ $certificate->verifyUrl() }}
        </p>
    </div>
</body>
</html>
