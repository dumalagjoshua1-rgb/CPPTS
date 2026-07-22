<!DOCTYPE html>
<html lang="en" xmlns:v="urn:schemas-microsoft-com:vml">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify Your Email Address</title>
    <style>
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            background-color: #0b1121; /* Deep dark blue background */
            margin: 0;
            padding: 0;
            -webkit-font-smoothing: antialiased;
            color: #f8fafc;
        }
        .wrapper {
            width: 100%;
            table-layout: fixed;
            background-color: #0b1121;
            padding: 40px 0 60px;
        }
        .main {
            background-color: #1e293b; /* Slate 800 */
            margin: 0 auto;
            width: 100%;
            max-width: 550px;
            border-spacing: 0;
            border-radius: 20px;
            overflow: hidden;
            border-top: 4px solid #3b82f6; /* Bright blue accent line */
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        }
        .header {
            padding: 40px 0 10px;
            text-align: center;
        }
        .header img {
            height: 65px;
            width: auto;
            object-fit: contain;
        }
        .content {
            padding: 20px 48px 48px;
            color: #cbd5e1; /* Slate 300 */
            line-height: 1.7;
        }
        .title {
            font-size: 24px;
            font-weight: 800;
            color: #ffffff;
            margin-bottom: 24px;
            text-align: center;
            letter-spacing: -0.025em;
        }
        .greeting {
            font-size: 16px;
            font-weight: 600;
            color: #f1f5f9;
            margin-bottom: 12px;
        }
        .message {
            font-size: 16px;
            margin-bottom: 40px;
            color: #94a3b8; /* Slate 400 */
            text-align: center;
        }
        .message strong {
            color: #e2e8f0;
        }
        .btn-container {
            text-align: center;
            margin-bottom: 40px;
        }
        .btn {
            background-color: #3b82f6; /* Vibrant Blue */
            color: #ffffff !important;
            text-decoration: none;
            padding: 16px 40px;
            border-radius: 9999px; /* Pill shape */
            font-size: 16px;
            font-weight: 700;
            display: inline-block;
            box-shadow: 0 4px 20px 0 rgba(59, 130, 246, 0.4);
            text-transform: uppercase;
            letter-spacing: 0.05em;
            transition: all 0.3s ease;
        }
        .footer {
            font-size: 13px;
            color: #64748b; /* Slate 500 */
            text-align: center;
            border-top: 1px solid #334155; /* Slate 700 */
            padding-top: 24px;
            line-height: 1.6;
        }
        .fallback {
            margin-top: 32px;
            padding: 16px;
            background-color: #0f172a; /* Slate 900 */
            border-radius: 12px;
            font-size: 12px;
            color: #64748b;
            word-break: break-all;
            border: 1px dashed #334155;
            text-align: left;
        }
        .fallback a {
            color: #60a5fa; /* Blue 400 */
            text-decoration: none;
        }
    </style>
</head>
<body>
    <center class="wrapper">
        <table class="main" width="100%" cellpadding="0" cellspacing="0">
            <tr>
                <td class="header">
                    <img src="{{ asset('img/logo.png') }}" alt="{{ config('app.name') }} Logo">
                </td>
            </tr>
            <tr>
                <td class="content">
                    <div class="title">Verify Your Email Address</div>
                    
                    <div class="greeting">Hi {{ $user->name }},</div>
                    
                    <div class="message">
                        Welcome to <strong>{{ config('app.name') }}</strong>! Your account has been created. Before you can start tracking your construction projects, please verify your email address to activate your account.
                    </div>
                    
                    <div class="btn-container">
                        <!--[if mso]>
                          <v:roundrect xmlns:v="urn:schemas-microsoft-com:vml" xmlns:w="urn:schemas-microsoft-com:office:word" href="{{ $url }}" style="height:54px;v-text-anchor:middle;width:260px;" arcsize="50%" stroke="f" fillcolor="#3b82f6">
                            <w:anchorlock/>
                            <center style="color:#ffffff;font-family:sans-serif;font-size:16px;font-weight:bold;">VERIFY EMAIL ADDRESS</center>
                          </v:roundrect>
                        <![endif]-->
                        <!--[if !mso]><!-->
                        <a href="{{ $url }}" class="btn">Verify Email Address</a>
                        <!--<![endif]-->
                    </div>
                    
                    <div class="footer">
                        If you did not create this account, no further action is required.<br><br>
                        <strong>The {{ config('app.name') }} Team</strong>
                    </div>

                    <div class="fallback">
                        If you're having trouble clicking the verification button, copy and paste the URL below into your web browser:<br><br>
                        <a href="{{ $url }}">{{ $url }}</a>
                    </div>
                </td>
            </tr>
        </table>
    </center>
</body>
</html>
