<?php

return [
    'label' => 'Mailer',
    'plural-label' => 'Mailers',
    'mailers' => [
        'smtp' => 'SMTP',
        'postmark' => 'Postmark',
        'ses' => 'Amazon SES',
        'mailgun' => 'Mailgun API',
        'mailjet' => 'Mailjet API',
    ],
    'mailer' => [
        'name' => 'Name',
        'slug' => 'Slug',
        'mailer' => 'Mailer',
        'config' => [
            'from' => 'Config "FROM"',
            'reply_to' => 'Config "NO-REPLY"',
            'service' => 'Config "SERVICE"'
        ]
    ],
    'actions' => [
        'send-test-email-action' => [
            'label' => 'Send Test Email Action',
            'email' => 'Test email',
            'notification' => [
                'title' => 'Test email sent',
                'body' => 'Successfully sent a test email.',
                'email' => [
                    'subject' => 'Dyn Mail Manager Send Test',
                    'content' => 'This is a simple test from Filament Dyn Mail Manager Plugin.'
                ]
            ]
        ]
    ]
];
