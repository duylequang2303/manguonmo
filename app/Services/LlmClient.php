<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;

/**
 * Client tương thích OpenAI dùng cho toàn bộ lời gọi AI của ứng dụng.
 *
 * Mặc định trỏ tới RouterPlus (https://api.routerplus.com/v1) và đọc key từ
 * biến môi trường ROUTERPLUS_API_KEY. Đặt AI_PROVIDER=openai trong .env để
 * quay lại nhà cung cấp cũ mà không phải sửa code.
 */
class LlmClient
{
    public function provider(): string
    {
        return (string) config('ai.provider', 'routerplus');
    }

    /**
     * Gửi một lượt hội thoại tới gateway và trả về nội dung văn bản.
     */
    public function chat(string $systemPrompt, string $userPrompt, ?int $maxTokens = null): string
    {
        $settings = (array) config('ai.providers.'.$this->provider(), []);
        $apiKey = (string) ($settings['api_key'] ?? '');

        if ($apiKey === '') {
            throw new RuntimeException(
                'Chưa cấu hình API key cho '.$this->provider().'. Hãy đặt biến môi trường '
                .($this->provider() === 'routerplus' ? 'ROUTERPLUS_API_KEY' : 'OPENAI_API_KEY').'.'
            );
        }

        $model = (string) ($settings['model'] ?? 'gpt-4o-mini');
        $maxTokens = $maxTokens ?? (int) ($settings['max_tokens'] ?? 600);

        try {
            $response = Http::withToken($apiKey)
                ->baseUrl(rtrim((string) ($settings['base_url'] ?? ''), '/'))
                ->timeout((int) ($settings['timeout'] ?? 45))
                ->acceptJson()
                ->asJson()
                ->post('chat/completions', [
                    'model' => $model,
                    'max_tokens' => $maxTokens,
                    'messages' => [
                        ['role' => 'system', 'content' => $systemPrompt],
                        ['role' => 'user', 'content' => $userPrompt],
                    ],
                ]);
        } catch (ConnectionException $exception) {
            throw new RuntimeException('Không kết nối được tới '.$this->provider().'.', 0, $exception);
        }

        if ($response->failed()) {
            $error = (array) $response->json('error', []);
            $errorType = (string) (data_get($error, 'metadata.error_type') ?? $response->header('x-tm-error-code') ?? '');
            $requestId = $response->header('x-request-id');

            Log::warning('LLM request failed', [
                'provider' => $this->provider(),
                'model' => $model,
                'error_type' => $errorType,
                'status' => $response->status(),
                'request_id' => $requestId,
            ]);

            throw new RuntimeException(match ($errorType) {
                'insufficient_quota' => 'Tài khoản '.$this->provider().' đã hết hạn mức hoặc số dư. Vui lòng nạp thêm tiền rồi thử lại.',
                'rate_limit' => 'Đang bị giới hạn tần suất gọi AI, vui lòng thử lại sau vài giây.',
                'content_policy' => 'Nội dung vi phạm chính sách của nhà cung cấp, vui lòng đổi tên sản phẩm.',
                'context_overflow' => 'Nội dung quá dài, vui lòng rút gọn rồi thử lại.',
                default => 'Lỗi từ '.$this->provider().': '.($error['message'] ?? 'không xác định')
                    .($requestId ? ' (mã yêu cầu '.$requestId.')' : ''),
            });
        }

        $text = trim((string) $response->json('choices.0.message.content', ''));

        if ($text === '') {
            throw new RuntimeException('Mô hình không trả về nội dung nào.');
        }

        Log::info('LLM request succeeded', [
            'provider' => $this->provider(),
            'model' => $model,
            'request_id' => $response->header('x-request-id'),
            'cost_usd' => $response->json('usage.cost'),
        ]);

        return $text;
    }
}
