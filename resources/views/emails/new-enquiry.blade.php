<!DOCTYPE html>
<html lang="en">

<body style="margin:0;padding:24px;background:#f5f7fb;font-family:Arial,Helvetica,sans-serif;color:#202435;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:600px;margin:0 auto;background:#ffffff;border-radius:12px;overflow:hidden;">
        <tr>
            <td style="background:#30385F;padding:20px 24px;color:#ffffff;">
                <p style="margin:0;font-size:12px;letter-spacing:1px;text-transform:uppercase;opacity:.75;">Intenext Solutions</p>
                <h1 style="margin:6px 0 0;font-size:20px;color:#ffffff;">New website enquiry</h1>
            </td>
        </tr>
        <tr>
            <td style="padding:24px;">
                <table role="presentation" width="100%" cellspacing="0" cellpadding="6" style="font-size:14px;">
                    <tr>
                        <td style="color:#697386;width:140px;">Name</td>
                        <td><strong>{{ $enquiry->name }}</strong></td>
                    </tr>
                    <tr>
                        <td style="color:#697386;">Company</td>
                        <td>{{ $enquiry->company ?: '—' }}</td>
                    </tr>
                    <tr>
                        <td style="color:#697386;">Email</td>
                        <td>{{ $enquiry->email }}</td>
                    </tr>
                    <tr>
                        <td style="color:#697386;">Phone</td>
                        <td>{{ $enquiry->phone }}</td>
                    </tr>
                    <tr>
                        <td style="color:#697386;">District</td>
                        <td>{{ $enquiry->district ?: '—' }}</td>
                    </tr>
                    <tr>
                        <td style="color:#697386;">Service</td>
                        <td>{{ $enquiry->service?->name ?? '—' }}</td>
                    </tr>
                    <tr>
                        <td style="color:#697386;">Budget</td>
                        <td>{{ $enquiry->budget ?: '—' }}</td>
                    </tr>
                    <tr>
                        <td style="color:#697386;">Form</td>
                        <td>{{ $enquiry->source === 'quote' ? 'Get a Quote' : 'Contact' }}</td>
                    </tr>
                    <tr>
                        <td style="color:#697386;">Received</td>
                        <td>{{ $enquiry->created_at->format('d M Y, h:i A') }}</td>
                    </tr>
                </table>

                <p style="margin:20px 0 6px;color:#697386;font-size:13px;">Message</p>
                <div style="padding:14px;background:#f5f7fb;border-radius:8px;font-size:14px;line-height:1.6;white-space:pre-line;">{{ $enquiry->message }}</div>

                <p style="margin:24px 0 0;">
                    <a href="{{ route('admin.enquiries.show', $enquiry) }}" style="display:inline-block;background:#30385F;color:#ffffff;text-decoration:none;padding:12px 22px;border-radius:999px;font-size:14px;font-weight:bold;">Open in admin panel</a>
                </p>
                <p style="margin:16px 0 0;font-size:12px;color:#697386;">You can reply to this email to answer the customer directly.</p>
            </td>
        </tr>
    </table>
</body>

</html>