<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\TextGuruService;

class SMSController extends Controller
{
    protected $textGuru;

    public function __construct(TextGuruService $textGuru)
    {
        $this->textGuru = $textGuru;
    }


    public static function sendSms($smsTemplateId, $message, $contactNumber)
    {
        $userId = env('TEXTGURU_USER_ID');
        $password = env('TEXTGURU_PASSWORD');
        $senderId = env('TEXTGURU_SENDER_ID');
        $apiUrl = env('TEXTGURU_URL');

        $ch = curl_init($apiUrl);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query([
            'username' => $userId,
            'password' => $password,
            'source' => $senderId,
            'dmobile' => $contactNumber,
            'dlttempid' => $smsTemplateId,
            'message' => $message
        ]));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        $response = curl_exec($ch);
        curl_close($ch);

        return redirect()->back()->with('message', 'SMS Notification Sent!');
    }



}
