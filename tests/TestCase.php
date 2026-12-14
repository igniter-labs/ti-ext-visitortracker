<?php

declare(strict_types=1);

namespace IgniterLabs\VisitorTracker\Tests;

use Igniter\Main\Events\ThemeGetActiveEvent;
use Igniter\Orange\ServiceProvider as OrangeServiceProvider;
use Override;
use SamPoyigi\Testbench\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    #[Override]
    protected function getPackageProviders($app)
    {
        // Orange's provider registers the components its pages use. It is only listed for
        // package discovery, which the test application does not run.
        return array_merge(parent::getPackageProviders($app), [OrangeServiceProvider::class]);
    }

    #[Override]
    protected function defineEnvironment($app)
    {
        parent::defineEnvironment($app);

        // Visiting a page and listing pages need a storefront theme. The shared testbench database
        // can hold another package's default theme row, which would win over the config.
        $app['config']->set('igniter-system.defaultTheme', 'igniter-orange');
        $app['events']->listen(ThemeGetActiveEvent::eventName(), fn(): string => 'igniter-orange');
    }
}
