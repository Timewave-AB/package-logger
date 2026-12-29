<?php

namespace Timewave\Logger\Tests;

use Timewave\Logger\Classes\OtlpSender;

class OtlpHttpServerPortCollisionTest extends OtlpHttpServerTestCase
{
    /** @var resource|null */
    private $otherListener;

    protected function findFreePort(): int
    {
        if ($this->otherListener !== null) {
            return parent::findFreePort();
        }

        $this->otherListener = stream_socket_server('tcp://127.0.0.1:0');
        $name = (string) stream_socket_get_name($this->otherListener, false);

        return (int) substr($name, strrpos($name, ':') + 1);
    }

    protected function tearDown(): void
    {
        if (is_resource($this->otherListener)) {
            fclose($this->otherListener);
        }
        parent::tearDown();
    }

    public function testRequestsReachTheTestsOwnServerWhenTheFirstPortIsTaken(): void
    {
        $this->assertIsResource($this->otherListener);
        $sender = new OtlpSender($this->otlpHost());
        $sender->http('/v1/logs', []);
        $sender->flush();

        $this->assertSame(['/v1/logs'], array_column($this->waitForRequests(1), 'path'));
    }
}
