<?php

namespace Masoudi\SMS\Support\FarazSms;

use Masoudi\SMS\Exceptions\InvalidSettingException;

class Simple
{
    public function __construct(protected array $settings)
    {
        //
    }

    /**
     * Send a simple SMS through Faraz SMS.
     *
     * @param string|array<int, string> $recipients
     * @throws InvalidSettingException|\Exception
     */
    public function send(string|array $recipients, string $text, ?string $lineNumber = null): array
    {
        $client = new Client($this->settings);
        $resolvedLineNumber = $client->lineNumber($lineNumber);
        $this->validate($resolvedLineNumber);

        $payload = [
            'text' => $text,
            'recipients' => is_array($recipients) ? array_values($recipients) : [$recipients],
            'line_number' => $resolvedLineNumber,
            'number_format' => $client->numberFormat(),
        ];

        return $client->post('/ws/v1/sms/simple', $payload);
    }

    /**
     * @throws InvalidSettingException
     */
    protected function validate(string $lineNumber): void
    {
        if ($lineNumber === '') {
            throw new InvalidSettingException('line_number key undefined in farazsms settings');
        }
    }

}
