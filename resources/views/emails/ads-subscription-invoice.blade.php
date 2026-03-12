<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Welcome to Bumperpick – Subscription Confirmation & Invoice</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f4f4f4; margin: 0; padding: 0;">
    <table width="100%" cellpadding="0" cellspacing="0">
        <tr>
            <td align="center" style="padding: 20px 0;">
                <table width="600" cellpadding="0" cellspacing="0" style="background-color: #ffffff; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
                    <tr>
                        <td style="background-color: #DB353F; padding: 20px; color: #ffffff; text-align: center; border-top-left-radius: 8px; border-top-right-radius: 8px;">
                            <h2 style="margin: 0;">Welcome to Bumperpick – Subscription Confirmation & Invoice</h2>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding: 30px; color: #333;">
                            <p>Dear <strong>{{ $vendor->name ?? $vendor->establishment_name }}</strong>,</p>

                            <p>Thank you for subscribing to Bumperpick updates — we’re excited to have you with us!</p>
                            <p>You will now receive the latest news, updates, and exclusive content delivered directly to your inbox. We truly appreciate your interest and support.</p>
                            <p>Please find your <b>subscription invoice</b> attached with this email for your reference.</p>
                            <p>If you have any questions or need assistance, feel free to reply to this email or contact our support team at <a href="mailto:support@triosys.in" style="color: #DB353F;">support@triosys.in</a>. We’re always happy to help.</p>

                            <p>Best regards,<br>Bumperpick Team</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="background-color: #f0f0f0; padding: 15px; text-align: center; border-bottom-left-radius: 8px; border-bottom-right-radius: 8px; font-size: 12px; color: #666;">
                            &copy; {{ date('Y') }} Your Company. All rights reserved.
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>