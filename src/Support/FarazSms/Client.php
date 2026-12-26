<?php

namespace Masoudi\SMS\Support\FarazSms;

use Illuminate\Support\Facades\Http;
use Masoudi\SMS\Exceptions\InvalidSettingException;

class Client
{
    public const DEFAULT_BASE_URL = 'https://api.farazsms.com';

    public const DEFAULT_NUMBER_FORMAT = 'english';

    public function __construct(protected array $settings)
    {
        //
    }

    /**
     * @throws InvalidSettingException|\Exception
     */
    public function post(string $path, array $payload): array
    {
        $this->validate();
        $endpoint = rtrim($this->baseUrl(), '/') . $path;
        $result = Http::withHeaders([
            'Api-Key' => $this->settings['api_key'],
            'Content-Type' => 'application/json',
            'Accept' => 'application/json',
        ])->asJson()->post($endpoint, $payload);

        if (!$result->successful()) {
            $result->throw();
        }

        return json_decode($result->body(), associative: true);
    }

    public function lineNumber(?string $lineNumber = null): string
    {
        if ($lineNumber !== null && $lineNumber !== '') {
            return $lineNumber;
        }

        return (string) ($this->settings['line_number'] ?? '');
    }

    public function numberFormat(): string
    {
        $format = $this->settings['number_format'] ?? self::DEFAULT_NUMBER_FORMAT;

        return $format !== '' ? (string) $format : self::DEFAULT_NUMBER_FORMAT;
    }

    protected function baseUrl(): string
    {
        $baseUrl = $this->settings['base_url'] ?? self::DEFAULT_BASE_URL;

        return $baseUrl !== '' ? (string) $baseUrl : self::DEFAULT_BASE_URL;
    }

    /**
     * @throws InvalidSettingException
     */
    protected function validate(): void
    {
        if (!array_key_exists('api_key', $this->settings) || $this->settings['api_key'] === null || $this->settings['api_key'] === '') {
            throw new InvalidSettingException('api_key key undefined in farazsms settings');
        }
    }

}
