<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>We miss you!</title>
</head>
<body>
    <h2>Hello {{ $customer->name ?? 'Customer' }},</h2>
    <p>We noticed you haven’t placed an order yet. Come back and check out our latest products!</p>
    <p><a href="{{ url('/') }}">Shop Now</a></p>
</body>
</html>
