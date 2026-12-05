<?php
namespace App\Services;
use Illuminate\Support\Facades\Http;
use RuntimeException;
class AutoPayTestProvider {
    public function enabled(int $owner): bool {
        return (bool) config('autopay.enabled') && $owner === (int) config('autopay.owner_id')
            && str_starts_with((string) config('autopay.key_id'),'rzp_test_') && filled(config('autopay.key_secret'));
    }
    public function request(int $owner, string $method, string $path, array $body = []): array {
        abort_unless($this->enabled($owner), 403, 'AutoPay test provider is not configured for this account.');
        $http = Http::baseUrl('https://api.razorpay.com/v1')->withBasicAuth((string)config('autopay.key_id'), (string)config('autopay.key_secret'))->acceptJson()->asJson()->connectTimeout(5)->timeout(15)->withoutRedirecting();
        $response = $method === 'GET' ? $http->get($path) : $http->post($path, $body);
        if (!$response->successful() || !is_array($response->json())) throw new RuntimeException('Provider request was not confirmed.');
        return $response->json();
    }
    public function validLink(mixed $value): ?string {
        if (!is_string($value)) return null;
        $parts = parse_url($value);
        if (!$parts || ($parts['scheme'] ?? '') !== 'https' || isset($parts['user']) || isset($parts['pass']) || isset($parts['port'])) return null;
        $host = strtolower($parts['host'] ?? '');
        return in_array($host, ['rzp.io','rzp.in','razorpay.com','api.razorpay.com'], true) ? $value : null;
    }
}