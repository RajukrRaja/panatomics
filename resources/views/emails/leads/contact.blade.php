
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="color-scheme" content="light">
    <title>{{ $subject ?? 'Message from Panatomics' }}</title>
</head>

<body style="margin:0;padding:0;background:#ffffff;font-family:Arial,Helvetica,sans-serif;color:#334155;">

    <!-- Inbox preview -->
    <div style="display:none!important;font-size:1px;color:#ffffff;line-height:1px;max-height:0;max-width:0;opacity:0;overflow:hidden;">
        {{ $subject ?? 'A message from Panatomics' }}
    </div>

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0"
           style="width:100%;border-collapse:collapse;background:#ffffff;">
        <tr>
            <td style="padding:0;">

                <!-- Brand header -->
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0"
                       style="border-collapse:collapse;">
                    <tr>
                        <td style="padding:19px 24px 17px;background:#172554;">
                            <p style="margin:0;font-size:22px;line-height:27px;font-weight:700;color:#ffffff;">
                                {{ $appName ?? 'Panatomics' }}
                            </p>
                            <p style="margin:4px 0 0;font-size:11px;line-height:16px;color:#dbeafe;">
                                Digital Solutions for Growing Businesses
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <td height="3" style="height:3px;background:#3b82f6;font-size:0;line-height:0;">
                            &nbsp;
                        </td>
                    </tr>
                </table>

                <!-- Email subject -->
                @if(!empty($subject))
                    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
                        <tr>
                            <td style="padding:23px 24px 13px;">
                                <h2 style="margin:0;font-size:19px;line-height:25px;font-weight:700;color:#172554;">
                                    {{ $subject }}
                                </h2>
                            </td>
                        </tr>
                    </table>
                @endif

                <!-- Admin-written message -->
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
                    <tr>
                        <td style="padding:0 24px 22px;font-size:14px;line-height:1.55;color:#334155;overflow-wrap:anywhere;">

                            @if(isset($emailBody) && is_string($emailBody))
                                {!! nl2br(e($emailBody)) !!}
                            @elseif(isset($emailText) && is_string($emailText))
                                {!! nl2br(e($emailText)) !!}
                            @elseif(isset($messageHtml) && is_string($messageHtml))
                                {!! $messageHtml !!}
                            @endif

                        </td>
                    </tr>
                </table>

                <!-- Subtle divider -->
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
                    <tr>
                        <td style="padding:0 24px;">
                            <div style="height:1px;background:#e2e8f0;font-size:0;line-height:0;">
                                &nbsp;
                            </div>
                        </td>
                    </tr>
                </table>

                <!-- Compact footer; no website URL -->
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
                    <tr>
                        <td style="padding:12px 24px 16px;">
                            <p style="margin:0;font-size:11px;line-height:16px;color:#64748b;">
                                <strong style="color:#334155;">{{ $appName ?? 'Panatomics' }}</strong>
                                <span style="color:#94a3b8;">&nbsp;|&nbsp; Digital Solutions</span>
                            </p>
                            <p style="margin:4px 0 0;font-size:10px;line-height:15px;color:#94a3b8;">
                                &copy; {{ date('Y') }} {{ $appName ?? 'Panatomics' }}. All rights reserved.
                            </p>
                        </td>
                    </tr>
                </table>

            </td>
        </tr>
    </table>

</body>
</html>
