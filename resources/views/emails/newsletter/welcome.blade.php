<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to Our Newsletter</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: #4FD675; color: white; padding: 20px; text-align: center; }
        .content { padding: 30px 20px; background: #f9f9f9; }
        .footer { background: #333; color: white; padding: 15px; text-align: center; font-size: 12px; }
        .btn { display: inline-block; background: #4FD675; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Welcome to {{ config('app.name') }}!</h1>
        </div>
        
        <div class="content">
            <h2>Hello{{ $newsletter->name ? ', ' . $newsletter->name : '' }}!</h2>
            
            <p>Thank you for subscribing to our newsletter! We're excited to have you join our community.</p>
            
            <p>You'll receive our latest blog posts, updates, and exclusive content directly in your inbox.</p>
            
            <p>Here's what you can expect from us:</p>
            <ul>
                <li>Latest blog articles and insights</li>
                <li>Exclusive content and resources</li>
                <li>Updates about new features and improvements</li>
                <li>Special offers and announcements</li>
            </ul>
            
            <p style="text-align: center; margin: 30px 0;">
                <a href="{{ url('/') }}" class="btn">Visit Our Blog</a>
            </p>
            
            <p>If you have any questions, feel free to reply to this email or contact us through our website.</p>
            
            <p>Welcome aboard!</p>
            
            <p>Best regards,<br>The {{ config('app.name') }} Team</p>
        </div>
        
        <div class="footer">
            <p>© {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</p>
            <p>
                <a href="{{ route('newsletter.unsubscribe', $newsletter->unsubscribe_token) }}" style="color: #ccc;">
                    Unsubscribe from this newsletter
                </a>
            </p>
        </div>
    </div>
</body>
</html>