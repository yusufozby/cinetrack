
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Şifre Sıfırlama</title>
</head>
<body style="margin: 0; padding: 0; background-color: #111111; font-family: Arial, sans-serif; color: #ffffff;">

    <table width="100%" cellpadding="0" cellspacing="0" style="background-color: #111111; padding: 40px 15px;">
        <tr>
            <td align="center">

                <table width="100%" cellpadding="0" cellspacing="0" style="max-width: 500px; background-color: #1c1c1c; border-radius: 12px; padding: 35px;">

                    <tr>
                        <td align="center">
                            <h1 style="margin: 0; color: #dc2626; font-size: 28px;">
                                Cinetrack
                            </h1>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding-top: 30px;">
                            <h2 style="margin: 0; color: #ffffff; font-size: 22px;">
                                Şifrenizi mi unuttunuz?
                            </h2>

                            <p style="margin-top: 15px; color: #a3a3a3; font-size: 14px; line-height: 1.7;">
                                Hesabınız için bir şifre sıfırlama isteği aldık.
                                Yeni şifrenizi belirlemek için aşağıdaki butona tıklayın.
                            </p>
                        </td>
                    </tr>

                    <tr>
                        <td align="center" style="padding: 25px 0;">
                            <a href="{{ $link }}"
                               style="display: inline-block; padding: 14px 30px; background-color: #dc2626; color: #ffffff; text-decoration: none; border-radius: 8px; font-size: 14px; font-weight: bold;">
                                Şifremi Sıfırla
                            </a>
                        </td>
                    </tr>

                    <tr>
                        <td>
                            <p style="color: #737373; font-size: 13px; line-height: 1.7;">
                                Bu bağlantının süresi sınırlıdır.
                                Şifre sıfırlama talebinde bulunmadıysanız
                                bu e-postayı görmezden gelebilirsiniz.
                            </p>

                            <p style="color: #737373; font-size: 12px; line-height: 1.6;">
                                Buton çalışmıyorsa aşağıdaki bağlantıyı tarayıcınıza kopyalayabilirsiniz:
                            </p>

                            <a href="{{ $link }}"
                               style="color: #ef4444; font-size: 12px; word-break: break-all;">
                                {{ $link }}
                            </a>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding-top: 30px; border-top: 1px solid #333333;">
                            <p style="margin-bottom: 0; text-align: center; color: #525252; font-size: 12px;">
                                © {{ date('Y') }} Cinetrack. Tüm hakları saklıdır.
                            </p>
                        </td>
                    </tr>

                </table>

            </td>
        </tr>
    </table>

</body>
</html>
