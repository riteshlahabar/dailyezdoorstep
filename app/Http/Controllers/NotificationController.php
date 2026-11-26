<?php

namespace App\Http\Controllers;

use App\Notifications\FcmNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class NotificationController extends Controller
{
    protected $firebaseNotification;

    public function __construct()
    {

    }

    /**
     * Send a notification to specific device tokens
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function sendNotification(Request $request)
    {
        // Extract tokens from request, or use hardcoded tokens for testing


        $title = $request->input('title', 'Default Title');
        $body = $request->input('body', 'Default Body');
        $user=\Auth::user();
        $user->notify(new FcmNotification(
            'hghghghggh',
            '45545454545445',
            ['collapseKey' => '4545'] // Optional additional data
        ));


    }
}
