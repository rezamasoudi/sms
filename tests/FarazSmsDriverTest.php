<?php

namespace Masoudi\SMS\Tests;

use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Masoudi\SMS\Drivers\FarazSms;
use Masoudi\SMS\Exceptions\InvalidSettingException;
use Masoudi\SMS\Facade\SMS;
use Masoudi\SMS\Support\FarazSms\Client;

class FarazSmsDriverTest extends TestCase
{
    public function test_farazsms_driver_is_registered(): void
    {
        $driver = SMS::driver();

        $this->assertInstanceOf(FarazSms::class, $driver);
    }

    public function test_simple_sms_posts_official_payload_and_headers(): void
    {
        Http::fake([
            'https://api.farazsms.com/*' => Http::response([
                'status' => 'success',
                'message' => '',
                'data' => [
                    'id' => 6976329,
                    'type' => 'simple',
                    'status' => 'in-queue',
                ],
            ], 200),
        ]);

        $result = SMS::driver()->send('09120000000', 'hello from faraz sms');

        $this->assertSame('success', $result['status']);
        $this->assertSame(6976329, $result['data']['id']);

        Http::assertSent(function (Request $request) {
            return $request->url() === 'https://api.farazsms.com/ws/v1/sms/simple'
                && $request->hasHeader('Api-Key', 'test-api-key')
                && $request->hasHeader('Content-Type', 'application/json')
                && $request->hasHeader('Accept', 'application/json')
                && $request['text'] === 'hello from faraz sms'
                && $request['recipients'] === ['09120000000']
                && $request['line_number'] === '90008361'
                && $request['number_format'] === 'english';
        });
    }

    public function test_simple_sms_accepts_multiple_recipients(): void
    {
        Http::fake([
            'https://api.farazsms.com/*' => Http::response(['status' => 'success'], 200),
        ]);

        SMS::driver()->send(['09120000000', '09120000002'], 'bulk');

        Http::assertSent(function (Request $request) {
            return $request['recipients'] === ['09120000000', '09120000002'];
        });
    }

    public function test_pattern_lookup_posts_official_payload(): void
    {
        Http::fake([
            'https://api.farazsms.com/*' => Http::response([
                'status' => 'success',
                'message' => '',
                'data' => [
                    'id' => 11,
                    'type' => 'pattern',
                    'status' => 'in-queue',
                ],
            ], 200),
        ]);

        $result = SMS::driver()->lookup('09120000000', 'SJ3FgPrE0C', ['var1' => '1234']);

        $this->assertSame('success', $result['status']);

        Http::assertSent(function (Request $request) {
            return $request->url() === 'https://api.farazsms.com/ws/v1/sms/pattern'
                && $request->hasHeader('Api-Key', 'test-api-key')
                && $request['code'] === 'SJ3FgPrE0C'
                && $request['attributes'] === ['var1' => '1234']
                && $request['recipient'] === '09120000000'
                && $request['line_number'] === '90008361'
                && $request['number_format'] === 'english';
        });
    }

    public function test_pattern_alias_uses_the_same_endpoint(): void
    {
        Http::fake([
            'https://api.farazsms.com/*' => Http::response(['status' => 'success'], 200),
        ]);

        SMS::driver()->pattern('09120000000', 'otp_code', ['code' => '9999'], '3000505');

        Http::assertSent(function (Request $request) {
            return $request->url() === 'https://api.farazsms.com/ws/v1/sms/pattern'
                && $request['code'] === 'otp_code'
                && $request['attributes'] === ['code' => '9999']
                && $request['line_number'] === '3000505';
        });
    }

    public function test_missing_api_key_throws_invalid_setting_exception(): void
    {
        config(['sms.farazsms.api_key' => null]);

        $this->expectException(InvalidSettingException::class);
        $this->expectExceptionMessage('api_key key undefined in farazsms settings');

        SMS::driver()->send('09120000000', 'hello');
    }

    public function test_missing_line_number_throws_invalid_setting_exception(): void
    {
        config(['sms.farazsms.line_number' => null]);

        $this->expectException(InvalidSettingException::class);
        $this->expectExceptionMessage('line_number key undefined in farazsms settings');

        SMS::driver()->lookup('09120000000', 'otp_code', ['var1' => '1']);
    }

    public function test_default_base_url_is_official_faraz_sms_api(): void
    {
        $this->assertSame('https://api.farazsms.com', Client::DEFAULT_BASE_URL);
        $this->assertSame('https://api.farazsms.com', config('sms.farazsms.base_url'));
    }
}
