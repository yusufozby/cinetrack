<!DOCTYPE html>
<html lang="tr">
<body style="font-family: Arial, sans-serif;">
    <h2>Merhaba {{ $user->name }},</h2>

    <p>Doğrulama kodunuz:</p>

    <p style="font-size: 28px; font-weight: bold; letter-spacing: 6px;">
        {{ $user->verify_code }}
    </p>

<p>Bu kod {{ $expiresInMinutes }} dakika boyunca geçerlidir.</p>
</body>
</html>
