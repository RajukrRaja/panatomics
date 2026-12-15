
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="color-scheme" content="light">
    <meta name="supported-color-schemes" content="light">

    <title>Invoice {{ $invoice->invoice_number }}</title>

    <style>
        body {
            margin: 0;
            padding: 0;
            background-color: #f1f5f9;
            color: #1e293b;
            font-family: Arial, Helvetica, sans-serif;
            -webkit-text-size-adjust: 100%;
            -ms-text-size-adjust: 100%;
        }

        table {
            border-collapse: collapse;
        }

        .page {
            width: 100%;
            padding: 30px 12px;
            background-color: #f1f5f9;
        }

        .email-wrapper {
            width: 100%;
            max-width: 680px;
            margin: 0 auto;
            background-color: #ffffff;
            border: 1px solid #dbe3ed;
            border-radius: 12px;
            overflow: hidden;
        }

        /* Banner */
        .banner {
            padding: 36px;
            background-color: #10234b !important;
            color: #ffffff !important;
        }

        .banner * {
            color: #ffffff !important;
        }

        .banner-label {
            display: inline-block;
            margin: 0 0 18px;
            padding: 7px 12px;
            border: 1px solid #bfdbfe;
            border-radius: 4px;
            background-color: #dbeafe;
            color: #173b7a !important;
            font-size: 11px;
            line-height: 1.5;
            font-weight: 700;
            letter-spacing: 1px;
        }

        .banner-title {
            margin: 0;
            padding: 0;
            color: #ffffff !important;
            font-size: 28px;
            line-height: 1.4;
            font-weight: 700;
            overflow-wrap: anywhere;
        }

        .banner-description {
            margin: 14px 0 0;
            padding: 0;
            color: #ffffff !important;
            font-size: 15px;
            line-height: 1.8;
            font-weight: 400;
        }

        .banner-accent {
            width: 56px;
            height: 4px;
            margin-top: 24px;
            background-color: #ffffff;
            font-size: 1px;
            line-height: 1px;
        }

        /* Content */
        .content {
            padding: 34px 36px;
            background-color: #ffffff;
            color: #1e293b;
        }

        .greeting {
            margin: 0 0 12px;
            color: #0f172a;
            font-size: 19px;
            line-height: 1.6;
            font-weight: 700;
        }

        .paragraph {
            margin: 0 0 26px;
            color: #475569;
            font-size: 15px;
            line-height: 1.9;
        }

        .section-title {
            margin: 0 0 16px;
            color: #0f172a;
            font-size: 18px;
            line-height: 1.5;
            font-weight: 700;
        }

        /* Invoice overview */
        .overview {
            width: 100%;
            margin-bottom: 28px;
            border: 1px solid #cbd5e1;
        }

        .overview-cell {
            width: 50%;
            padding: 18px;
            vertical-align: top;
            background-color: #ffffff;
            border-bottom: 1px solid #e2e8f0;
        }

        .overview-label {
            margin: 0 0 8px;
            color: #475569;
            font-size: 11px;
            line-height: 1.5;
            font-weight: 700;
            letter-spacing: 0.5px;
        }

        .overview-value {
            margin: 0;
            color: #111827;
            font-size: 15px;
            line-height: 1.7;
            font-weight: 700;
            overflow-wrap: anywhere;
        }

        .amount-panel {
            padding: 24px 20px;
            background-color: #eff6ff;
            border-top: 2px solid #bfdbfe;
        }

        .amount-label {
            margin: 0 0 8px;
            color: #1e40af;
            font-size: 13px;
            line-height: 1.6;
            font-weight: 700;
        }

        .amount-value {
            margin: 0;
            color: #123781;
            font-size: 30px;
            line-height: 1.5;
            font-weight: 800;
            overflow-wrap: anywhere;
        }

        /* Payment summary */
        .payment-table {
            width: 100%;
            margin-bottom: 28px;
            border: 1px solid #cbd5e1;
        }

        .payment-table td {
            padding: 15px 16px;
            border-bottom: 1px solid #e2e8f0;
            background-color: #ffffff;
            font-size: 14px;
            line-height: 1.7;
        }

        .payment-label {
            color: #334155;
        }

        .payment-value {
            color: #111827;
            text-align: right;
            font-weight: 700;
            overflow-wrap: anywhere;
        }

        .paid-value {
            color: #166534;
        }

        .balance-row td {
            padding-top: 17px;
            padding-bottom: 17px;
            background-color: #dbeafe;
            border-top: 1px solid #93c5fd;
            border-bottom: none;
            color: #1e3a8a;
            font-weight: 700;
        }

        .balance-row .payment-value {
            color: #1e3a8a;
            font-size: 16px;
        }

        /* Notes */
        .notes-box {
            margin-bottom: 26px;
            padding: 18px 20px;
            background-color: #fffbeb;
            border: 1px solid #fcd34d;
            border-left: 4px solid #d97706;
        }

        .notes-title {
            margin: 0 0 8px;
            color: #78350f;
            font-size: 14px;
            line-height: 1.6;
            font-weight: 700;
        }

        .notes-text {
            margin: 0;
            color: #78350f;
            font-size: 14px;
            line-height: 1.9;
            white-space: pre-line;
            overflow-wrap: anywhere;
        }

        /* Button */
        .button-wrap {
            padding: 4px 0 28px;
            text-align: center;
        }

        .invoice-button {
            display: inline-block;
            padding: 15px 32px;
            border: 1px solid #1d4ed8;
            border-radius: 7px;
            background-color: #1d4ed8;
            color: #ffffff !important;
            font-size: 15px;
            line-height: 1.5;
            font-weight: 700;
            text-align: center;
            text-decoration: none;
        }

        .help-text {
            margin: 0;
            color: #475569;
            font-size: 14px;
            line-height: 1.9;
        }

        .thank-you {
            margin: 16px 0 0;
            color: #0f172a;
            font-size: 15px;
            line-height: 1.8;
            font-weight: 700;
        }

        /* Footer */
        .footer {
            padding: 24px 30px;
            background-color: #f1f5f9;
            border-top: 1px solid #cbd5e1;
            text-align: center;
        }

        .footer-brand {
            margin: 0 0 8px;
            color: #334155;
            font-size: 13px;
            line-height: 1.6;
            font-weight: 700;
        }

        .footer-text,
        .footer-reference {
            margin: 0;
            color: #475569;
            font-size: 12px;
            line-height: 1.8;
            overflow-wrap: anywhere;
        }

        .footer-reference {
            margin-top: 10px;
        }

        /* Mobile */
        @media only screen and (max-width: 600px) {
            .page {
                padding: 12px 6px !important;
            }

            .email-wrapper {
                border-radius: 8px !important;
            }

            .banner {
                padding: 26px 20px !important;
            }

            .banner-title {
                font-size: 23px !important;
            }

            .banner-description {
                font-size: 14px !important;
            }

            .content {
                padding: 24px 16px !important;
            }

            .greeting {
                font-size: 17px !important;
            }

            .paragraph {
                font-size: 14px !important;
            }

            .overview-cell {
                padding: 13px 10px !important;
            }

            .overview-label {
                font-size: 10px !important;
                letter-spacing: 0 !important;
            }

            .overview-value {
                font-size: 13px !important;
            }

            .amount-panel {
                padding: 20px 14px !important;
            }

            .amount-value {
                font-size: 25px !important;
            }

            .payment-table td {
                padding: 12px 9px !important;
                font-size: 12px !important;
            }

            .balance-row .payment-value {
                font-size: 13px !important;
            }

            .notes-box {
                padding: 15px !important;
            }

            .invoice-button {
                display: block !important;
                padding: 15px 12px !important;
            }

            .footer {
                padding: 20px 14px !important;
            }
        }

        @media only screen and (max-width: 360px) {
            .banner-title {
                font-size: 21px !important;
            }

            .content {
                padding: 20px 12px !important;
            }

            .overview-cell {
                padding: 11px 8px !important;
            }

            .overview-value {
                font-size: 12px !important;
            }

            .amount-value {
                font-size: 22px !important;
            }

            .payment-table td {
                padding: 11px 7px !important;
                font-size: 11px !important;
            }
        }
    </style>
</head>

<body style="margin:0;padding:0;background-color:#f1f5f9;color:#1e293b;font-family:Arial,Helvetica,sans-serif;">

<table role="presentation" width="100%" cellpadding="0" cellspacing="0"
       class="page"
       style="width:100%;padding:30px 12px;background-color:#f1f5f9;">
    <tr>
        <td align="center">

            <table role="presentation" width="100%" cellpadding="0" cellspacing="0"
                   class="email-wrapper"
                   style="width:100%;max-width:680px;background-color:#ffffff;border:1px solid #dbe3ed;border-radius:12px;">

                <!-- BANNER: FORCE WHITE TEXT -->
                <tr>
                    <td class="banner"
                        bgcolor="#10234b"
                        style="padding:36px;background-color:#10234b !important;color:#ffffff !important;font-family:Arial,Helvetica,sans-serif;">

                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0"
                               border="0" bgcolor="#10234b"
                               style="width:100%;background-color:#10234b !important;">
                            <tr>
                                <td style="color:#ffffff !important;">

                                    <p style="margin:0 0 18px;padding:0;color:#ffffff !important;font-size:12px;line-height:18px;font-weight:bold;letter-spacing:1.5px;">
                                        INVOICE NOTIFICATION
                                    </p>

                                    <h1 class="banner-title"
                                        style="margin:0;padding:0;color:#ffffff !important;font-family:Arial,Helvetica,sans-serif;font-size:28px;line-height:1.4;font-weight:bold;text-align:left;">
                                        Invoice {{ $invoice->invoice_number }}
                                    </h1>

                                    <p class="banner-description"
                                       style="margin:14px 0 0;padding:0;color:#ffffff !important;font-family:Arial,Helvetica,sans-serif;font-size:15px;line-height:1.8;font-weight:normal;text-align:left;">
                                        Your invoice is ready for review.
                                        Please find the details below.
                                    </p>

                                    <table role="presentation" cellpadding="0" cellspacing="0" border="0"
                                           style="margin-top:24px;">
                                        <tr>
                                            <td width="56" height="4" bgcolor="#ffffff"
                                                style="width:56px;height:4px;background-color:#ffffff;font-size:1px;line-height:1px;">
                                                &nbsp;
                                            </td>
                                        </tr>
                                    </table>

                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>

                <!-- MAIN CONTENT -->
                <tr>
                    <td class="content"
                        style="padding:34px 36px;background-color:#ffffff;color:#1e293b;">

                        <p class="greeting"
                           style="margin:0 0 12px;color:#0f172a;font-size:19px;line-height:1.6;font-weight:bold;">
                            Hello {{ $invoice->customer_name }},
                        </p>

                        <p class="paragraph"
                           style="margin:0 0 26px;color:#475569;font-size:15px;line-height:1.9;">
                            We have prepared your invoice for your records.
                            Please review the information below and complete
                            any outstanding payment by the due date.
                        </p>

                        <!-- INVOICE OVERVIEW -->
                        <h2 class="section-title"
                            style="margin:0 0 16px;color:#0f172a;font-size:18px;line-height:1.5;font-weight:bold;">
                            Invoice Overview
                        </h2>

                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0"
                               class="overview"
                               style="width:100%;margin-bottom:28px;border:1px solid #cbd5e1;">

                            <tr>
                                <td class="overview-cell"
                                    style="width:50%;padding:18px;vertical-align:top;background-color:#ffffff;border-bottom:1px solid #e2e8f0;">

                                    <p class="overview-label"
                                       style="margin:0 0 8px;color:#475569;font-size:11px;line-height:1.5;font-weight:bold;">
                                        INVOICE NUMBER
                                    </p>

                                    <p class="overview-value"
                                       style="margin:0;color:#111827;font-size:15px;line-height:1.7;font-weight:bold;overflow-wrap:anywhere;">
                                        {{ $invoice->invoice_number }}
                                    </p>
                                </td>

                                <td class="overview-cell"
                                    style="width:50%;padding:18px;vertical-align:top;background-color:#ffffff;border-bottom:1px solid #e2e8f0;">

                                    <p class="overview-label"
                                       style="margin:0 0 8px;color:#475569;font-size:11px;line-height:1.5;font-weight:bold;">
                                        ISSUE DATE
                                    </p>

                                    <p class="overview-value"
                                       style="margin:0;color:#111827;font-size:15px;line-height:1.7;font-weight:bold;">
                                        {{ $invoice->issue_date ? $invoice->issue_date->format('d M Y') : 'Not specified' }}
                                    </p>
                                </td>
                            </tr>

                            <tr>
                                <td class="overview-cell"
                                    style="width:50%;padding:18px;vertical-align:top;background-color:#ffffff;border-bottom:1px solid #e2e8f0;">

                                    <p class="overview-label"
                                       style="margin:0 0 8px;color:#475569;font-size:11px;line-height:1.5;font-weight:bold;">
                                        DUE DATE
                                    </p>

                                    <p class="overview-value"
                                       style="margin:0;color:#111827;font-size:15px;line-height:1.7;font-weight:bold;">
                                        {{ $invoice->due_date ? $invoice->due_date->format('d M Y') : 'Not specified' }}
                                    </p>
                                </td>

                                <td class="overview-cell"
                                    style="width:50%;padding:18px;vertical-align:top;background-color:#ffffff;border-bottom:1px solid #e2e8f0;">

                                    <p class="overview-label"
                                       style="margin:0 0 8px;color:#475569;font-size:11px;line-height:1.5;font-weight:bold;">
                                        CURRENCY
                                    </p>

                                    <p class="overview-value"
                                       style="margin:0;color:#111827;font-size:15px;line-height:1.7;font-weight:bold;">
                                        {{ $invoice->currency }}
                                    </p>
                                </td>
                            </tr>

                            <tr>
                                <td colspan="2" class="amount-panel"
                                    bgcolor="#eff6ff"
                                    style="padding:24px 20px;background-color:#eff6ff;border-top:2px solid #bfdbfe;">

                                    <p class="amount-label"
                                       style="margin:0 0 8px;color:#1e40af;font-size:13px;line-height:1.6;font-weight:bold;">
                                        TOTAL INVOICE AMOUNT
                                    </p>

                                    <p class="amount-value"
                                       style="margin:0;color:#123781;font-size:30px;line-height:1.5;font-weight:800;overflow-wrap:anywhere;">
                                        {{ $invoice->currency }}
                                        {{ number_format((float) $invoice->total, 2) }}
                                    </p>
                                </td>
                            </tr>
                        </table>

                        <!-- PAYMENT SUMMARY -->
                        <h2 class="section-title"
                            style="margin:0 0 16px;color:#0f172a;font-size:18px;line-height:1.5;font-weight:bold;">
                            Payment Summary
                        </h2>

                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0"
                               class="payment-table"
                               style="width:100%;margin-bottom:28px;border:1px solid #cbd5e1;">

                            <tr>
                                <td class="payment-label"
                                    style="padding:15px 16px;border-bottom:1px solid #e2e8f0;background-color:#ffffff;color:#334155;font-size:14px;line-height:1.7;">
                                    Invoice Total
                                </td>

                                <td class="payment-value" align="right"
                                    style="padding:15px 16px;border-bottom:1px solid #e2e8f0;background-color:#ffffff;color:#111827;font-size:14px;line-height:1.7;font-weight:bold;">
                                    {{ $invoice->currency }}
                                    {{ number_format((float) $invoice->total, 2) }}
                                </td>
                            </tr>

                            <tr>
                                <td class="payment-label"
                                    style="padding:15px 16px;border-bottom:1px solid #e2e8f0;background-color:#ffffff;color:#334155;font-size:14px;line-height:1.7;">
                                    Amount Paid
                                </td>

                                <td class="payment-value paid-value" align="right"
                                    style="padding:15px 16px;border-bottom:1px solid #e2e8f0;background-color:#ffffff;color:#166534;font-size:14px;line-height:1.7;font-weight:bold;">
                                    {{ $invoice->currency }}
                                    {{ number_format((float) $invoice->amount_paid, 2) }}
                                </td>
                            </tr>

                            <tr class="balance-row">
                                <td class="payment-label"
                                    bgcolor="#dbeafe"
                                    style="padding:17px 16px;background-color:#dbeafe;border-top:1px solid #93c5fd;color:#1e3a8a;font-size:14px;line-height:1.7;font-weight:bold;">
                                    Balance Due
                                </td>

                                <td class="payment-value" align="right"
                                    bgcolor="#dbeafe"
                                    style="padding:17px 16px;background-color:#dbeafe;border-top:1px solid #93c5fd;color:#1e3a8a;font-size:16px;line-height:1.7;font-weight:bold;">
                                    {{ $invoice->currency }}
                                    {{ number_format((float) $invoice->balance_due, 2) }}
                                </td>
                            </tr>
                        </table>

                        <!-- OPTIONAL NOTES -->
                        @if ($invoice->notes)
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0"
                                   style="width:100%;margin-bottom:26px;">
                                <tr>
                                    <td class="notes-box"
                                        bgcolor="#fffbeb"
                                        style="padding:18px 20px;background-color:#fffbeb;border:1px solid #fcd34d;border-left:4px solid #d97706;">

                                        <p class="notes-title"
                                           style="margin:0 0 8px;color:#78350f;font-size:14px;line-height:1.6;font-weight:bold;">
                                            Additional Notes
                                        </p>

                                        <p class="notes-text"
                                           style="margin:0;color:#78350f;font-size:14px;line-height:1.9;white-space:pre-line;overflow-wrap:anywhere;">
                                            {{ $invoice->notes }}
                                        </p>
                                    </td>
                                </tr>
                            </table>
                        @endif

                        <!-- VIEW INVOICE BUTTON -->
                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0"
                               style="width:100%;">
                            <tr>
                                <td align="center"
                                    style="padding:4px 0 28px;text-align:center;">

                                    <table role="presentation" cellpadding="0" cellspacing="0" border="0">
                                        <tr>
                                            <td align="center" bgcolor="#1d4ed8"
                                                style="background-color:#1d4ed8;border-radius:7px;">

                                                <a href="{{ $invoiceUrl }}"
                                                   class="invoice-button"
                                                   style="display:inline-block;padding:15px 32px;background-color:#1d4ed8;border:1px solid #1d4ed8;border-radius:7px;color:#ffffff !important;font-family:Arial,Helvetica,sans-serif;font-size:15px;line-height:1.5;font-weight:bold;text-align:center;text-decoration:none;">
                                                    View Invoice &nbsp; &rarr;
                                                </a>
                                            </td>
                                        </tr>
                                    </table>

                                </td>
                            </tr>
                        </table>

                        <p class="help-text"
                           style="margin:0;color:#475569;font-size:14px;line-height:1.9;">
                            If you have any questions regarding this invoice,
                            please contact our team for assistance.
                        </p>

                        <p class="thank-you"
                           style="margin:16px 0 0;color:#0f172a;font-size:15px;line-height:1.8;font-weight:bold;">
                            Thank you for your business.
                        </p>

                    </td>
                </tr>

                <!-- FOOTER -->
                <tr>
                    <td class="footer"
                        bgcolor="#f1f5f9"
                        style="padding:24px 30px;background-color:#f1f5f9;border-top:1px solid #cbd5e1;text-align:center;">

                        <p class="footer-brand"
                           style="margin:0 0 8px;color:#334155;font-size:13px;line-height:1.6;font-weight:bold;">
                            Invoice Notification
                        </p>

                        <p class="footer-text"
                           style="margin:0;color:#475569;font-size:12px;line-height:1.8;">
                            This is an automatically generated email.
                            Please do not reply directly to this message.
                        </p>

                        <p class="footer-reference"
                           style="margin:10px 0 0;color:#475569;font-size:11px;line-height:1.8;overflow-wrap:anywhere;">
                            Invoice Reference: {{ $invoice->invoice_number }}
                        </p>

                    </td>
                </tr>

            </table>

        </td>
    </tr>
</table>

</body>
</html>
