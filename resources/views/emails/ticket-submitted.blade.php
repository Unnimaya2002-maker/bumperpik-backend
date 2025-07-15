<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Support Ticket Notification</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f4f4f4; margin: 0; padding: 0;">
    <table width="100%" cellpadding="0" cellspacing="0">
        <tr>
            <td align="center" style="padding: 20px 0;">
                <table width="600" cellpadding="0" cellspacing="0" style="background-color: #ffffff; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
                    <tr>
                        <td style="background-color: #113fd3; padding: 20px; color: #ffffff; text-align: center; border-top-left-radius: 8px; border-top-right-radius: 8px;">
                            <h2 style="margin: 0;">
                                {{ $actionType === 'new' ? 'New Support Ticket Submitted' : 'New Reply on Support Ticket' }}
                            </h2>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding: 30px; color: #333;">
                            <p>Hello <strong>{{ $notifiable->name }}</strong>,</p>

                            <p>
                                A {{ $actionType === 'new' ? 'new support ticket has been submitted' : 'customer/vendor has replied to a support ticket' }}.
                            </p>

                            <p><strong>Subject:</strong> {{ $ticket->subject }}</p>
                            <p><strong>From:</strong> {{ class_basename($ticket->sender_type) }} — {{ $ticket->sender->name ?? 'N/A' }}</p>

                            @php
                                $latestMessage = $ticket->messages->last();
                            @endphp

                            @if($latestMessage)
                                <hr style="margin: 20px 0;">
                                <p><strong>Latest Message:</strong></p>
                                <p style="font-style: italic; background: #f9f9f9; padding: 10px; border-left: 4px solid #113fd3;">
                                    {{ $latestMessage->body }}
                                </p>
                            @endif

                            <p>You can review and respond to the ticket by clicking the button below:</p>

                            <p style="text-align: center;">
                                <a href="{{ url('/admin/tickets/' . $ticket->id) }}" 
                                   style="background-color: #113fd3; color: #ffffff; padding: 12px 24px; text-decoration: none; border-radius: 4px;">
                                    View Ticket
                                </a>
                            </p>

                            <p>Thank you,<br><strong>{{ config('app.name') }}</strong></p>
                        </td>
                    </tr>
                    <tr>
                        <td style="background-color: #f0f0f0; padding: 15px; text-align: center; border-bottom-left-radius: 8px; border-bottom-right-radius: 8px; font-size: 12px; color: #666;">
                            &copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>