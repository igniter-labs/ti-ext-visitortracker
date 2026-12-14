<?php

declare(strict_types=1);

use Igniter\User\Models\User;
use IgniterLabs\VisitorTracker\Tests\TestCase;

uses(TestCase::class)->in(__DIR__);

function actingAsSuperUser()
{
    return test()->actingAs(User::factory()->superUser()->create(), 'igniter-admin');
}
