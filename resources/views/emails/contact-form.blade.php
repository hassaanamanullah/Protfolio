<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Form Submission</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }

        .header {
            background-color: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .content {
            background-color: #ffffff;
            padding: 20px;
            border: 1px solid #dee2e6;
            border-radius: 8px;
        }

        .field {
            margin-bottom: 15px;
        }

        .field-label {
            font-weight: bold;
            color: #495057;
            display: block;
            margin-bottom: 5px;
        }

        .field-value {
            background-color: #f8f9fa;
            padding: 10px;
            border-radius: 4px;
            border-left: 4px solid #007bff;
        }

        .message-field .field-value {
            min-height: 100px;
            white-space: pre-wrap;
        }

        .footer {
            margin-top: 20px;
            padding: 15px;
            background-color: #f8f9fa;
            border-radius: 8px;
            font-size: 14px;
            color: #6c757d;
        }
    </style>
</head>

<body>
    <div class="header">
        <h2 style="margin: 0; color: #007bff;">New Contact Form</h2>
        <p style="margin: 10px 0 0 0; color: #6c757d;">You have received a new message from your website contact form.
        </p>
    </div>

    <div class="content">
        <div class="field">
            <span class="field-label">Name:</span>
            <div class="field-value">{{ $firstName }} {{ $lastName }}</div>
        </div>

        <div class="field">
            <span class="field-label">Email Address:</span>
            <div class="field-value">{{ $email }}</div>
        </div>

        <div class="field">
            <span class="field-label">Phone Number:</span>
            <div class="field-value">{{ $phone }}</div>
        </div>

        <div class="field">
            <span class="field-label">Subject:</span>
            <div class="field-value">{{ $subject }}</div>
        </div>

        <div class="field message-field">
            <span class="field-label">Message:</span>
            <div class="field-value">{{ $messageContent }}</div>
        </div>
    </div>

    <div class="footer">
        <p><strong>Note:</strong> You can reply directly to this email to respond to {{ $firstName }}.</p>
        <p>This email was sent from your website contact form on {{ date('F j, Y \a\t g:i A') }}.</p>
    </div>
</body>

</html>
