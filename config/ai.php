<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Nhà cung cấp AI
    |--------------------------------------------------------------------------
    |
    | Mọi lời gọi AI trong ứng dụng đi qua App\Services\LlmClient.
    | Mặc định dùng RouterPlus - gateway tương thích OpenAI. Đặt AI_PROVIDER=openai
    | để quay lại OpenAI trực tiếp mà không phải sửa code.
    |
    */

    'provider' => env('AI_PROVIDER', 'routerplus'),

    'providers' => [

        'routerplus' => [
            'api_key' => env('ROUTERPLUS_API_KEY'),
            'base_url' => env('ROUTERPLUS_BASE_URL', 'https://api.routerplus.com/v1'),
            'model' => env('ROUTERPLUS_MODEL', 'gpt-4o-mini'),
            'max_tokens' => (int) env('ROUTERPLUS_MAX_TOKENS', 600),
            'timeout' => (int) env('ROUTERPLUS_TIMEOUT', 45),
        ],

        'openai' => [
            'api_key' => env('OPENAI_API_KEY'),
            'base_url' => env('OPENAI_BASE_URL', 'https://api.openai.com/v1'),
            'model' => env('OPENAI_MODEL', 'gpt-4o-mini'),
            'max_tokens' => (int) env('OPENAI_MAX_TOKENS', 600),
            'timeout' => (int) env('OPENAI_TIMEOUT', 45),
        ],

    ],

];
