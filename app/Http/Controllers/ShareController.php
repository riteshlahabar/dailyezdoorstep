<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ShareController extends Controller
{
    public function share(Request $request)
    {
        // Extract the blog ID from the request
        $productId = $request->input('product_id');
      
      	$isIOS = $request->header('user-agent') && strpos($request->header('user-agent'), 'iPhone') !== false;

        // Build the deep link URL based on the user's device
        
      	$deepLinkUrl = 'android://subscription.app.com/product/'.$productId;

        // Build the fallback URL based on the user's device
        $fallbackUrl = 'https://play.google.com/store/apps/details?id=subscription.app.com';

        // JavaScript code to redirect if the app is not installed
        $script = "
            <script>
                setTimeout(function() {
                    window.location.href = '$fallbackUrl';
                }, 100); // Redirect to the App Store or Play Store after 10 seconds
                window.location.href = '$deepLinkUrl';
            </script>
        ";

        // Return a response with the JavaScript code
        return response($script)->header('Content-Type', 'text/html');
    }

    
}