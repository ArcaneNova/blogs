<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>You've Been Unsubscribed</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: #6c757d; color: white; padding: 20px; text-align: center; }
        .content { padding: 30px 20px; background: #f9f9f9; }
        .footer { background: #333; color: white; padding: 15px; text-align: center; font-size: 12px; }
        .btn { display: inline-block; background: #4FD675; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>You've Been Unsubscribed</h1>
        </div>
        
        <div class="content">
            <h2>Goodbye{{ $newsletter->name ? ', ' . $newsletter->name : '' }}</h2>
            
            <p>We're sorry to see you go! You have been successfully unsubscribed from our newsletter.</p>
            
            <p><strong>Email:</strong> {{ $newsletter->email }}</p>
            <p><strong>Unsubscribed on:</strong> {{ now()->format('F j, Y \a\t g:i A') }}</p>
            
            <p>If you unsubscribed by mistake or change your mind, you can resubscribe at any time by visiting our website.</p>
            
            <p style="text-align: center; margin: 30px 0;">
                <a href="{{ url('/') }}" class="btn">Visit Our Website</a>
            </p>
            
            <p>We appreciate the time you spent with us and wish you all the best!</p>
            
            <p>Best regards,<br>The {{ config('app.name') }} Team</p>
        </div>
        
        <div class="footer">
            <p>© {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</p>
            <p>
                If you want to resubscribe in the future, 
                <a href="{{ route('newsletter.resubscribe', $newsletter->unsubscribe_token) }}" style="color: #4FD675;">
                    click here
                </a>
            </p>
        </div>
    </div>
</body>
</html>