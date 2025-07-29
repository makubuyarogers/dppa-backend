<!DOCTYPE html>
<html>
<head>
    <title>Your Verification Code</title>
</head>
<body>
    <h1>Hello {{ auth()->user()->name }},</h1>
    <p>Your verification code is:</p>
    <h2>{{ $code }}</h2>
    <p>Enter this code to proceed with DPPACE verification.</p>
    <p>Thank you!</p>
</body>
</html>
