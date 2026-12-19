<?php

declare(strict_types=1);

namespace IgniterLabs\VisitorTracker\Tests;

use Igniter\Flame\Support\Facades\Igniter;
use IgniterLabs\VisitorTracker\Extension;
use IgniterLabs\VisitorTracker\Http\Middleware\TrackVisitor;
use IgniterLabs\VisitorTracker\Http\Requests\SettingsRequest;
use IgniterLabs\VisitorTracker\Models\PageVisit;
use IgniterLabs\VisitorTracker\Models\Settings;
use Illuminate\Contracts\Http\Kernel;

beforeEach(function(): void {
    $this->extension = new Extension(app());
});

it('registers settings', function(): void {
    $settings = $this->extension->registerSettings();

    expect($settings)->toHaveKey('settings')
        ->and($settings['settings']['model'])->toBe(Settings::class)
        ->and($settings['settings']['request'])->toBe(SettingsRequest::class)
        ->and($settings['settings']['permissions'])->toBe(['IgniterLabs.VisitorTracker.*']);
});

it('registers permissions', function(): void {
    $permissions = $this->extension->registerPermissions();

    expect($permissions)->toHaveKey('IgniterLabs.VisitorTracker.ManageSettings')
        ->and($permissions['IgniterLabs.VisitorTracker.ManageSettings']['group'])->toBe('igniter::system.permissions.name');
});

it('prunes page visits when an archive timeout is set', function(): void {
    Settings::set('archive_time_out', 2);

    $this->extension->boot();

    expect(Igniter::prunableModels())->toContain(PageVisit::class);
});

it('adds the track visitor middleware when booted in admin', function(): void {
    Igniter::partialMock()->shouldReceive('runningInAdmin')->andReturnTrue();
    $kernel = app(Kernel::class);
    $kernel->setGlobalMiddleware(array_values(array_diff($kernel->getGlobalMiddleware(), [TrackVisitor::class])));

    $this->extension->register();

    expect($kernel->hasMiddleware(TrackVisitor::class))->toBeTrue();
});
