<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Welcome</title>
</head>
<body>
    <h1>Welcome {{ $vendor->name ?? 'Vendor' }}</h1>
    <p>Thank you for joining our platform. We are excited to have you on board.</p>

    @if(isset($vendor->phone))
        <p>Phone: {{ $vendor->phone }}</p>
    @endif

    <p>Best regards,<br/>The Team</p>
</body>
</html>
