<?php

namespace Masoudi\SMS\Drivers;

use Masoudi\SMS\Contracts\BaseSmsDriver;
use Masoudi\SMS\Exceptions\InvalidSettingException;
use Masoudi\SMS\Support\FarazSms\Pattern;
use Masoudi\SMS\Support\FarazSms\Simple;

class FarazSms extends BaseSmsDriver
{

    /**
     * Send a simple SMS.
     *
     * @param string|array<int, string> $recipients
     * @throws InvalidSettingException|\Exception
     */
    public function send(string|array $recipients, string $text, ?string $lineNumber = null): array
    {
        return (new Simple($this->settings))->send($recipients, $text, $lineNumber);
    }

    /**
     * Send a pattern / OTP SMS.
     *
     * @throws InvalidSettingException|\Exception
     */
    public function lookup(string $receiver, string $template, array $params, ?string $lineNumber = null): array
    {
        return (new Pattern($this->settings))->send($receiver, $template, $params, $lineNumber);
    }

    /**
     * Send a pattern / OTP SMS.
     *
     * @throws InvalidSettingException|\Exception
     */
    public function pattern(string $recipient, string $code, array $attributes, ?string $lineNumber = null): array
    {
        return $this->lookup($recipient, $code, $attributes, $lineNumber);
    }

}
