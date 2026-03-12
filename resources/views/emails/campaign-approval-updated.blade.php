<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Campaign Approval Update</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f4f4f4; margin: 0; padding: 0;">
    <table width="100%" cellpadding="0" cellspacing="0">
        <tr>
            <td align="center" style="padding: 20px 0;">
                <table width="600" cellpadding="0" cellspacing="0" style="background-color: #ffffff; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
                    <tr>
                        <td style="background-color: #DB353F; padding: 20px; color: #ffffff; text-align: center; border-top-left-radius: 8px; border-top-right-radius: 8px;">
                            <h2 style="margin: 0;">Campaign Approval Status Has Changed!</h2>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding: 30px; color: #333;">
                            <p>Hello <strong>{{ $campaign->vendor->establishment_name }}</strong>,</p>

                            <p>Your campaign approval status has been updated to:</p>
                            <p><strong>{{ ucfirst($campaign->approval) }}</strong></p>

                            @if($campaign->approval === 'Rejected' && $campaign->rejection_reason)
                                <p><strong>Rejection Reason:</strong> {{ $campaign->rejection_reason }}</p>
                            @endif

                            <p>If you have any questions, feel free to reach out to our support team at 
                                <a href="mailto:support@triosys.in" style="color: #DB353F;">support@triosys.in</a>.
                            </p>

                            <p>Best,<br><strong>Bumper</strong></p>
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