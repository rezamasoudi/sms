<?php
return [

    "default" => "kavenegar", // default driver

    // kavenegar
    "kavenegar" => [
        "token" => env("KAVENEGAR_TOKEN"),
        "lookup_url" => env("KAVENEGAR_LOOKUP_URL", 'https://api.kavenegar.com/v1/:token/verify/lookup.json'),
    ],

    // farazsms — https://farazsms.com | docs: https://docs.farazsms.com
    "farazsms" => [
        "api_key" => env("FARAZSMS_API_KEY"),
        "line_number" => env("FARAZSMS_LINE_NUMBER"),
        "base_url" => env("FARAZSMS_BASE_URL", "https://api.farazsms.com"),
        "number_format" => env("FARAZSMS_NUMBER_FORMAT", "english"),
    ],

];