<?php

namespace Masoudi\SMS\Support\FarazSms;

use Masoudi\SMS\Exceptions\InvalidSettingException;

class Pattern
{
    public function __construct(protected array $settings)
    {
        //
    }

    /**
     * Send a pattern / OTP SMS through Faraz SMS.
     *
     * @throws InvalidSettingException|\Exception
     */
    public function send(string $recipient, string $code, array $attributes, ?string $lineNumber = null): array
    {
        $client = new Client($this->settings);
        $resolvedLineNumber = $client->lineNumber($lineNumber);
        $this->validate($resolvedLineNumber);

        $payload = [
            'code' => $code,
            'attributes' => $attributes,
            'recipient' => $recipient,
            'line_number' => $resolvedLineNumber,
            'number_format' => $client->numberFormat(),
        ];

        return $client->post('/ws/v1/sms/pattern', $payload);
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
