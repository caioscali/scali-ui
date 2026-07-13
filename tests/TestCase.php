<?php

namespace Scali\Ui\Tests;

use Orchestra\Testbench\TestCase as Orchestra;
use Scali\Ui\ScaliUiServiceProvider;

abstract class TestCase extends Orchestra
{
    protected function getPackageProviders($app): array
    {
        return [ScaliUiServiceProvider::class];
    }
}
