<?php

namespace AxoloteSource\MessagesSdk\Tests\Unit;

use AxoloteSource\MessagesSdk\AxMessages;
use AxoloteSource\MessagesSdk\Clases\AxMessagesBase;
use AxoloteSource\MessagesSdk\Clases\SendSms;
use AxoloteSource\MessagesSdk\DTO\Message;
use AxoloteSource\MessagesSdk\Tests\TestCase;
use Illuminate\Http\Client\Factory as HttpFactory;
use Illuminate\Http\Client\Request;

class SendSmsTest extends TestCase
{
    public function test_sms_returns_send_sms_instance(): void
    {
        $this->assertInstanceOf(SendSms::class, AxMessages::sms());
    }

    public function test_send_returns_message_in_fake_mode(): void
    {
        AxMessages::fake(true);

        $message = AxMessages::sms()->send('5213121234567', 'Your verification code is 483921');

        $this->assertInstanceOf(Message::class, $message);
        $this->assertSame(1, $message->id);
    }

    public function test_send_posts_the_expected_payload(): void
    {
        AxMessages::fake(false);

        $factory = $this->fakeHttpResponse(
            'https://api.ejemplo.com/api/v1/messages/sms/send',
            $this->messageResponse(),
        );

        $message = AxMessages::sms()->send('+5213121234567', 'Your verification code is 483921');

        $this->assertInstanceOf(Message::class, $message);
        $this->assertSame(123, $message->id);

        $factory->assertSent(function (Request $request) {
            return $request->url() === 'https://api.ejemplo.com/api/v1/messages/sms/send'
                && $request->method() === 'POST'
                && $request->hasHeader('Authorization', 'Bearer fake-token')
                && $request['phone_number'] === '+5213121234567'
                && $request['message'] === 'Your verification code is 483921';
        });
    }

    public function test_send_returns_null_and_captures_the_error_when_the_service_fails(): void
    {
        AxMessages::fake(false);

        $this->fakeHttpResponse(
            'https://api.ejemplo.com/api/v1/messages/sms/send',
            ['status' => 'error', 'message' => 'Provider unavailable', 'data' => []],
            422,
        );

        $client = AxMessages::sms();
        $message = $client->send('+5213121234567', 'Your verification code is 483921');

        $this->assertNull($message);
        $this->assertTrue($client->hasError());
        $this->assertSame('Provider unavailable', $client->getError()['message']);
    }

    private function fakeHttpResponse(string $url, array $body, int $status = 200): HttpFactory
    {
        $factory = new HttpFactory;
        $factory->fake([
            $url => $factory->response($body, $status, ['Accept' => 'application/json']),
        ]);

        $reflection = new \ReflectionClass(AxMessagesBase::class);
        $property = $reflection->getProperty('httpClient');
        $property->setAccessible(true);
        $property->setValue(null, $factory);

        return $factory;
    }

    /**
     * @return array<string, mixed>
     */
    private function messageResponse(): array
    {
        return [
            'status' => 'OK',
            'message' => null,
            'data' => [
                'id' => 123,
                'channel_provider_id' => '9f1b2c34-5d6e-4f70-8a9b-0c1d2e3f4a5b',
                'message_status_id' => 1,
                'created_user_id' => '1',
                'attempts' => 1,
                'updated_at' => '2026-12-07 00:00:00',
                'created_at' => '2026-12-07 00:00:00',
                'message_histories' => [],
            ],
        ];
    }
}
