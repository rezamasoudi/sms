<?php

namespace Masoudi\SMS\Tests;

use Masoudi\SMS\SMSServiceProvider;
use Orchestra\Testbench\TestCase as Orchestra;

abstract class TestCase extends Orchestra
{
    protected function getPackageProviders($app): array
    {
        return [
            SMSServiceProvider::class,
        ];
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('sms.default', 'farazsms');
        $app['config']->set('sms.kavenegar', [
            'token' => 'kavenegar-token',
            'lookup_url' => 'https://api.kavenegar.com/v1/:token/verify/lookup.json',
        ]);
        $app['config']->set('sms.farazsms', [
            'api_key' => 'test-api-key',
            'line_number' => '90008361',
            'base_url' => 'https://api.farazsms.com',
            'number_format' => 'english',
        ]);
    }
}
