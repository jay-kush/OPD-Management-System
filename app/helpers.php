<?php
use Illuminate\Support\Facades\Http;

function sendSMS($mobile, $message)
{
    $response = Http::get('https://www.textguru.in/api/v22.0/', [
        'user' => env('TEXTGURU_USER_ID'),
        'password' => env('TEXTGURU_PASSWORD'),
        'senderid' => env('TEXTGURU_SENDER_ID'),
        'channel' => 'Trans',
        'DCS' => 0,
        'flashsms' => 0,
        'number' => $mobile,
        'text' => $message,
        'route' => '04'
    ]);

    return $response->body();
}
