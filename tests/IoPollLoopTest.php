<?php

namespace React\Tests\EventLoop;

use React\EventLoop\IoPollLoop;

class IoPollLoopTest extends \React\Tests\EventLoop\AbstractLoopTest
{
    public function createLoop()
    {
        if (\PHP_VERSION_ID < 80600 && !\class_exists('Io\Poll\Context', false)) {
            $this->markTestSkipped('IOPollLoop tests skipped because IO Poll is not available.');
        }

        return new IoPollLoop();
    }
}
