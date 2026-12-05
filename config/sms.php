<?php

return [
    // Bulk SMS gateway (the "smsapi" panel format: api_key, type, contacts, senderid, msg)
    'url' => env('SMS_API_URL', 'http://sms.uttarainfotech.com/smsapi'),
    'api_key' => env('SMS_API_KEY'),
    'sender_id' => env('SMS_SENDER_ID'),

    // How several numbers are joined in one request, and how many per request
    'separator' => env('SMS_CONTACT_SEPARATOR', '+'),
    'batch_size' => (int) env('SMS_BATCH_SIZE', 100),
];
