<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Tillmate Account</title>
</head>
<body style="margin: 0; padding: 0; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif; background-color: #f5f5f5; color: #333;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background-color: #f5f5f5;">
        <tr>
            <td align="center" style="padding: 40px 20px;">
                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width: 560px; background-color: #ffffff; border: 1px solid #e8e8e8; border-radius: 8px;">
                    <tr>
                        <td style="padding: 40px 36px;">
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0">
                                <tr>
                                    <td style="padding-bottom: 24px; border-bottom: 1px solid #eee;">
                                        <h1 style="margin: 0; font-size: 20px; font-weight: 600; color: #111;">Tillmate Account</h1>
                                        <p style="margin: 8px 0 0 0; font-size: 14px; color: #666;">Your login credentials</p>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding-top: 28px;">
                                        <p style="margin: 0 0 20px 0; font-size: 15px; line-height: 1.5; color: #333;">Hello {{ $user_data['name'] }},</p>
                                        <p style="margin: 0 0 24px 0; font-size: 15px; line-height: 1.6; color: #444;">An account has been created for you. Use the details below to sign in.</p>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background-color: #fafafa; border: 1px solid #eee; border-radius: 6px;">
                                            <tr>
                                                <td style="padding: 20px 24px;">
                                                    <table role="presentation" width="100%" cellspacing="0" cellpadding="0">
                                                        <tr>
                                                            <td style="padding: 8px 0; font-size: 13px; color: #666;">Username</td>
                                                            <td style="padding: 8px 0; font-size: 14px; font-weight: 500; color: #111;">{{ $user_data['name'] }}</td>
                                                        </tr>
                                                        <tr>
                                                            <td style="padding: 8px 0; font-size: 13px; color: #666;">Email</td>
                                                            <td style="padding: 8px 0; font-size: 14px; font-weight: 500; color: #111;">{{ $user_data['email'] }}</td>
                                                        </tr>
                                                        <tr>
                                                            <td style="padding: 8px 0; font-size: 13px; color: #666;">Password</td>
                                                            <td style="padding: 8px 0; font-size: 14px; font-weight: 500; color: #111;">{{ $user_data['password'] }}</td>
                                                        </tr>
                                                        @if(!empty($user_data['phone'] ?? $user_data['phone_number'] ?? null))
                                                        <tr>
                                                            <td style="padding: 8px 0; font-size: 13px; color: #666;">Phone</td>
                                                            <td style="padding: 8px 0; font-size: 14px; font-weight: 500; color: #111;">{{ $user_data['phone'] ?? $user_data['phone_number'] ?? '' }}</td>
                                                        </tr>
                                                        @endif
                                                    </table>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding-top: 28px;">
                                        <p style="margin: 0 0 16px 0; font-size: 14px; color: #555;">Sign in at:</p>
                                        <p style="margin: 0 0 24px 0;">
                                            <a href="{{ $user_data['login_url'] ?? '#' }}" style="display: inline-block; padding: 12px 24px; background-color: #f0f0f0; color: #333; text-decoration: none; font-size: 14px; font-weight: 500; border-radius: 6px; border: 1px solid #ddd;">Log in to Tillmate</a>
                                        </p>
                                        <p style="margin: 0; font-size: 13px; color: #888;">Or copy this link into your browser:</p>
                                        <p style="margin: 6px 0 0 0; font-size: 13px; word-break: break-all;"><a href="{{ $user_data['login_url'] ?? '#' }}" style="color: #555;">{{ $user_data['login_url'] ?? '' }}</a></p>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding-top: 32px; border-top: 1px solid #eee;">
                                        <p style="margin: 0; font-size: 12px; color: #999;">Keep your password secure. If you did not expect this email, contact your administrator.</p>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
