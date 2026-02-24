<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Flight Management Notification</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            background-color: #2c3e50;
            color: white;
            padding: 20px;
            border-radius: 5px 5px 0 0;
            text-align: center;
        }
        .content {
            background-color: #f9f9f9;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 0 0 5px 5px;
        }
        .notification-box {
            background-color: white;
            padding: 15px;
            border-left: 4px solid;
            margin: 15px 0;
            border-radius: 3px;
        }
        .notification-box.info {
            border-left-color: #3498db;
            background-color: #ecf0f1;
        }
        .notification-box.success {
            border-left-color: #27ae60;
            background-color: #ecf0f1;
        }
        .notification-box.warning {
            border-left-color: #f39c12;
            background-color: #fef5e7;
        }
        .notification-box.danger {
            border-left-color: #e74c3c;
            background-color: #fadbd8;
        }
        .footer {
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #ddd;
            text-align: center;
            font-size: 12px;
            color: #999;
        }
        .cta-button {
            display: inline-block;
            background-color: #3498db;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 3px;
            margin-top: 10px;
        }
        .cta-button:hover {
            background-color: #2980b9;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>Flight Management System</h2>
        </div>
        <div class="content">
            <p>Dear {{ $user->name ?? 'Customer' }},</p>

            @php
                $typeClass = 'info';
                $typeIcon = '📢';
                
                if (strpos($type, 'approved') !== false || $type === 'booking_confirmed' || $type === 'ticket_sent') {
                    $typeClass = 'success';
                    $typeIcon = '✓';
                } elseif (strpos($type, 'canceled') !== false || $type === 'passenger_disapproved') {
                    $typeClass = 'danger';
                    $typeIcon = '⚠️';
                } elseif (strpos($type, 'rescheduled') !== false) {
                    $typeClass = 'warning';
                    $typeIcon = '🔔';
                }
            @endphp

            <div class="notification-box {{ $typeClass }}">
                <strong>{{ $typeIcon }} Notification</strong>
                <p>{{ $message }}</p>
            </div>

            <p>If you have any questions or concerns, please contact our support team.</p>

            <p>Best regards,<br><strong>Flight Management Team</strong></p>

            <div class="footer">
                <p>&copy; {{ date('Y') }} Flight Management System. All rights reserved.</p>
                <p>This is an automated message. Please do not reply directly to this email.</p>
            </div>
        </div>
    </div>
</body>
</html>
