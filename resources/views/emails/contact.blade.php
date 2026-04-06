<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Contact Form Submission</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: #4FD675; color: white; padding: 20px; text-align: center; }
        .content { padding: 30px 20px; background: #f9f9f9; }
        .footer { background: #333; color: white; padding: 15px; text-align: center; font-size: 12px; }
        .info-table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        .info-table th { background: #f8f9fa; padding: 12px; text-align: left; border: 1px solid #ddd; }
        .info-table td { padding: 12px; border: 1px solid #ddd; }
        .message-box { background: white; padding: 20px; border: 1px solid #ddd; border-radius: 5px; margin: 20px 0; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>New Contact Form Submission</h1>
            <p>{{ config('app.name') }} - {{ now()->format('F j, Y \a\t g:i A') }}</p>
        </div>
        
        <div class="content">
            <h2>Contact Details</h2>
            
            <table class="info-table">
                <tr>
                    <th>Name:</th>
                    <td>{{ $contact->name }}</td>
                </tr>
                <tr>
                    <th>Email:</th>
                    <td>{{ $contact->email }}</td>
                </tr>
                @if($contact->phone)
                <tr>
                    <th>Phone:</th>
                    <td>{{ $contact->phone }}</td>
                </tr>
                @endif
                @if($contact->subject)
                <tr>
                    <th>Subject:</th>
                    <td>{{ $contact->subject }}</td>
                </tr>
                @endif
                <tr>
                    <th>Submitted:</th>
                    <td>{{ $contact->created_at->format('F j, Y \a\t g:i A') }}</td>
                </tr>
                <tr>
                    <th>IP Address:</th>
                    <td>{{ $contact->ip_address ?? 'N/A' }}</td>
                </tr>
            </table>
            
            <h3>Message:</h3>
            <div class="message-box">
                {!! nl2br(e($contact->message)) !!}
            </div>
            
            <p><strong>Reply to this contact:</strong> <a href="mailto:{{ $contact->email }}">{{ $contact->email }}</a></p>
        </div>
        
        <div class="footer">
            <p>© {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</p>
            <p>This email was automatically generated from your contact form.</p>
        </div>
    </div>
</body>
</html>