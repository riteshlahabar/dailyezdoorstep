<?php

return [

    /**
     * Public Key From Paystack Dashboard
     *
     */
    'publicKey' => '',

    /**
     * Secret Key From Paystack Dashboard
     *
     */
    'secretKey' => '',

    /**
     * Paystack Payment URL
     *
     */
    'paymentUrl' => 'https://api.paystack.co',

    /**
     * Optional email address of the merchant
     *
     */
    'merchantEmail' => '',

    'paystackSupportedCurrencies' => [
        'GHS', // Ghana
        'NGN', // Nigeria
        'USD', // Nigeria (also used in Kenya)
        'ZAR', // South Africa
        'KES'  // Kenya
    ],

];
