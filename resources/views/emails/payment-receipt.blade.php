<!DOCTYPE html>
<html lang="en">

<body style="margin:0;padding:24px;background:#f5f7fb;font-family:Arial,Helvetica,sans-serif;color:#202435;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:600px;margin:0 auto;background:#ffffff;border-radius:12px;overflow:hidden;">
        <tr>
            <td style="background:#30385F;padding:20px 24px;color:#ffffff;">
                <p style="margin:0;font-size:12px;letter-spacing:1px;text-transform:uppercase;opacity:.75;">Intenext Solutions</p>
                <h1 style="margin:6px 0 0;font-size:20px;color:#ffffff;">Payment received</h1>
            </td>
        </tr>
        <tr>
            <td style="padding:24px;font-size:14px;line-height:1.6;">
                <p style="margin:0 0 16px;">Hello {{ $payment->student->name }}, thank you. Your payment was received and your access is now active.</p>

                <table role="presentation" width="100%" cellspacing="0" cellpadding="6" style="font-size:14px;">
                    <tr>
                        <td style="color:#697386;width:150px;">Program</td>
                        <td><strong>{{ $payment->course->title }}</strong></td>
                    </tr>
                    <tr>
                        <td style="color:#697386;">Amount paid</td>
                        <td>{{ $payment->amount_label }}</td>
                    </tr>
                    <tr>
                        <td style="color:#697386;">Date</td>
                        <td>{{ $payment->paid_at?->format('d M Y, h:i A') }}</td>
                    </tr>
                    <tr>
                        <td style="color:#697386;">Payment ID</td>
                        <td>{{ $payment->razorpay_payment_id }}</td>
                    </tr>
                    <tr>
                        <td style="color:#697386;">Order ID</td>
                        <td>{{ $payment->razorpay_order_id }}</td>
                    </tr>
                </table>

                <p style="margin:24px 0 0;">
                    <a href="{{ route('student.dashboard') }}" style="display:inline-block;background:#30385F;color:#ffffff;text-decoration:none;padding:12px 22px;border-radius:999px;font-size:14px;font-weight:bold;">Start learning</a>
                </p>
                <p style="margin:20px 0 0;font-size:12px;color:#697386;">This email is a payment receipt. Keep it for your records.</p>
            </td>
        </tr>
    </table>
</body>

</html>