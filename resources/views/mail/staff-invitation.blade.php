<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ trans('admin.moderator_invitation_title') }} - {{ trans('admin.app_name') }}</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            background-color: #f5f5f5;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
        }
        .email-container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .header {
            background: linear-gradient(135deg, #e91e63 0%, #f06292 100%);
            padding: 40px 20px;
            text-align: center;
            color: white;
        }
        .logo {
            font-size: 28px;
            font-weight: bold;
            margin-bottom: 10px;
        }
        .logo::before {
            content: "⚡";
            margin-right: 8px;
        }
        .content {
            padding: 40px 30px;
            color: #333333;
        }
        .invitation-title {
            text-align: center;
            font-size: 24px;
            font-weight: bold;
            color: #333;
            margin-bottom: 30px;
            letter-spacing: 1px;
        }
        .invitation-title .highlight {
            background: linear-gradient(135deg, #ffc107, #ff9800);
            padding: 4px 12px;
            border-radius: 4px;
            color: #333;
            font-weight: normal;
        }
        .greeting {
            font-size: 16px;
            margin-bottom: 20px;
            color: #333;
        }
        .message {
            font-size: 16px;
            line-height: 1.6;
            margin-bottom: 20px;
            color: #555;
        }
        .highlight-text {
            background: linear-gradient(135deg, #ffc107, #ff9800);
            padding: 2px 6px;
            border-radius: 3px;
            color: #333;
            font-weight: 500;
        }
        .accept-button {
            display: block;
            width: 200px;
            margin: 30px auto;
            padding: 15px 25px;
            background: linear-gradient(135deg, #e91e63, #f06292);
            color: white;
            text-decoration: none;
            border-radius: 25px;
            text-align: center;
            font-size: 16px;
            font-weight: bold;
            letter-spacing: 0.5px;
            transition: transform 0.2s;
        }
        .accept-button:hover {
            transform: translateY(-1px);
        }
        .accept-button .highlight {
            background: linear-gradient(135deg, #ffc107, #ff9800);
            padding: 2px 8px;
            border-radius: 3px;
            color: #333;
            font-weight: normal;
        }
        .expiry-notice {
            font-size: 14px;
            color: #666;
            margin-bottom: 30px;
        }
        .thank-you {
            font-size: 16px;
            line-height: 1.6;
            margin-bottom: 30px;
            color: #333;
        }
        .signature {
            font-size: 16px;
            color: #333;
            margin-bottom: 10px;
        }
        .company-name {
            font-size: 16px;
            color: #333;
            font-weight: 500;
        }
        .footer {
            background-color: #f8f9fa;
            padding: 20px;
            text-align: center;
            border-top: 1px solid #e9ecef;
        }
        .footer-text {
            font-size: 12px;
            color: #666;
            margin-bottom: 10px;
        }
        .footer-link {
            color: #e91e63;
            text-decoration: none;
        }
        .social-media {
            font-size: 12px;
            color: #666;
        }
        
        /* RTL Support */
        [dir="rtl"] .logo::before {
            margin-right: 0;
            margin-left: 8px;
        }
        
        [dir="rtl"] .content {
            text-align: right;
        }
        
        [dir="rtl"] .invitation-title {
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="email-container">
        <!-- Header -->
        <div class="header">
           <div class="logo">{{ trans('admin.app_name') }}</div>
       </div>
        
        <!-- Content -->
        <div class="content">
            <h1 class="invitation-title">
                {{ trans('admin.moderator') }} <span class="highlight">{{ trans('admin.invitation') }}</span>
            </h1>

            <p class="greeting">{{ trans('admin.greeting_hi', ['name' => $staffName]) }}</p>

            <p class="message">
                {{ trans('admin.invitation_message_part1') }} <span class="highlight-text">{{ trans('admin.invited') }}</span> {{ trans('admin.invitation_message_part2') }}
            </p>

            <p class="message">
                {{ trans('admin.invitation_instructions') }} <span class="highlight-text">{{ trans('admin.invitation') }}</span> {{ trans('admin.and_begin_managing') }}. {{ trans('admin.invitation_expiry_notice') }}, <span class="highlight-text">{{ trans('admin.invitation') }}</span> {{ trans('admin.expires_30_minutes') }}.
            </p>

            <a href="{{ $invitationUrl }}" class="accept-button">
                {{ trans('admin.accept') }} <span class="highlight">{{ trans('admin.invite') }}</span>
            </a>

            <p class="thank-you">
                {{ trans('admin.thank_you_collaboration') }}
            </p>

            <p class="signature">{{ trans('admin.regards') }},</p>
            <p class="company-name">{{ trans('admin.app_name') }}</p>
        </div>

        <!-- Footer -->
        <div class="footer">
            <p class="footer-text">
                {{ trans('admin.copyright', ['year' => date('Y')]) }} <a href="{{ trans('admin.website_url') }}" class="footer-link">{{ trans('admin.website') }}</a>. {{ trans('admin.all_rights_reserved') }}
            </p>
            <p class="social-media">
                {{ trans('admin.follow_social_media') }}:
            </p>
        </div>
    </div>
</body>
</html>