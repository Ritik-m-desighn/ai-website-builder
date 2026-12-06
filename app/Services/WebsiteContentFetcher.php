<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Throwable;

class WebsiteContentFetcher
{
    public function fetch(?string $url): array
    {
        $result = [
            'url' => $url,
            'status' => 'unavailable',
            'content' => null,
            'note' => 'No website content was retrieved.',
        ];

        if (!$url || !filter_var($url, FILTER_VALIDATE_URL)) {
            $result['note'] = 'No valid website URL was provided.';
            return $result;
        }

        try {
            $parts = parse_url($url);

            if (
                !is_array($parts) ||
                !in_array(strtolower($parts['scheme'] ?? ''), ['http', 'https'], true) ||
                empty($parts['host']) ||
                isset($parts['user']) ||
                isset($parts['pass'])
            ) {
                $result['note'] = 'The website URL is not allowed.';
                return $result;
            }

            $host = strtolower(rtrim($parts['host'], '.'));

            if ($host === 'localhost' || str_ends_with($host, '.local')) {
                $result['note'] = 'Local website addresses are not allowed.';
                return $result;
            }

            // Reject private, reserved, and non-public IP addresses.
            if (filter_var($host, FILTER_VALIDATE_IP)) {
                if (!filter_var(
                    $host,
                    FILTER_VALIDATE_IP,
                    FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE
                )) {
                    $result['note'] = 'Private or reserved addresses are not allowed.';
                    return $result;
                }
            } else {
                $records = dns_get_record($host, DNS_A | DNS_AAAA);

                if (!$records) {
                    $result['note'] = 'The website domain could not be resolved.';
                    return $result;
                }

                foreach ($records as $record) {
                    $ip = $record['ip'] ?? $record['ipv6'] ?? null;

                    if (
                        $ip &&
                        !filter_var(
                            $ip,
                            FILTER_VALIDATE_IP,
                            FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE
                        )
                    ) {
                        $result['note'] = 'The domain resolves to a non-public address.';
                        return $result;
                    }
                }
            }

            $response = Http::timeout(12)
                ->connectTimeout(5)
                ->withOptions(['allow_redirects' => false])
                ->accept('text/html')
                ->get($url);

            if (!$response->successful()) {
                $result['note'] = 'The website could not be accessed. HTTP status: ' . $response->status();
                return $result;
            }

            $contentType = strtolower($response->header('Content-Type', ''));

            if (!str_contains($contentType, 'text/html')) {
                $result['note'] = 'The website did not return an HTML page.';
                return $result;
            }

            $html = $response->body();

            // Remove non-content elements before extracting readable text.
            $html = preg_replace(
                '~<(script|style|noscript|svg|iframe|header|footer|nav|form)\b[^>]*>.*?</\1>~is',
                ' ',
                $html
            );

            $html = preg_replace('~<!--.*?-->~s', ' ', $html);
            $html = preg_replace('~<(br|/p|/div|/section|/article|/h[1-6]|/li)\b[^>]*>~i', "\n", $html);

            $text = html_entity_decode(
                strip_tags($html),
                ENT_QUOTES | ENT_HTML5,
                'UTF-8'
            );

            $text = preg_replace('/[ \t]+/', ' ', $text);
            $text = preg_replace('/\n\s*\n+/', "\n", $text);
            $text = trim($text);

            if ($text === '') {
                $result['note'] = 'The website did not contain readable text.';
                return $result;
            }

            $result['status'] = 'success';
            $result['content'] = Str::limit($text, 8000, '');
            $result['note'] = 'Website content successfully retrieved.';

            return $result;

        } catch (Throwable $e) {
            report($e);

            $result['note'] = 'Website retrieval failed. The URL may be unavailable or block automated access.';
            return $result;
        }
    }
}