<?php

declare(strict_types=1);

namespace IgniterLabs\VisitorTracker\Tests\Http\Middleware;

use Igniter\Main\Http\Middleware\CheckInitialSetup;
use IgniterLabs\VisitorTracker\Classes\Tracker;
use IgniterLabs\VisitorTracker\Models\PageVisit;
use IgniterLabs\VisitorTracker\Models\Settings;
use Illuminate\Support\Facades\Route;

beforeEach(fn() => Settings::flushEventListeners());

it('can track visitor', function(): void {
    PageVisit::query()->delete();
    Settings::set([
        'status' => true,
        'track_robots' => false,
    ]);

    $this->withoutMiddleware(CheckInitialSetup::class)
        ->get(route('igniter.theme.home'))
        ->assertOk();

    $pageVisitQuery = PageVisit::query()->where([
        ['access_type', 'GET'],
        ['request_uri', '/'],
    ]);
    expect($pageVisitQuery->exists())->toBeTrue();
});

it('does not track admin pages', function(): void {
    PageVisit::query()->delete();
    Settings::set([
        'status' => true,
        'track_robots' => false,
    ]);

    actingAsSuperUser()
        ->get(route('igniter.admin.dashboard'))
        ->assertOk();

    $pageVisitQuery = PageVisit::query()->where([
        ['access_type', 'GET'],
        ['request_uri', '/'],
    ]);
    expect($pageVisitQuery->exists())->toBeFalse();
});

it('does not track an excluded route', function(string $excluded): void {
    PageVisit::query()->delete();
    Settings::set(['status' => true, 'track_robots' => false, 'exclude_routes' => $excluded]);
    Route::get('tracked/items/{slug}', fn(): string => 'item')->name('tracked.items.show');
    Route::get('tracked/about', fn(): string => 'about')->name('tracked.about');

    $this->get('tracked/items/pizza')->assertOk();
    app()->forgetInstance(Tracker::class);
    $this->get('tracked/about')->assertOk();
    app()->forgetInstance(Tracker::class);
    $this->get('tracked/missing')->assertNotFound();
    app()->forgetInstance(Tracker::class);
    $this->get('tracked/items/pasta')->assertOk();

    expect(PageVisit::query()->pluck('request_uri')->all())->toBe(['tracked/about', 'tracked/missing']);
})->with([
    'by name' => 'tracked.items.*',
    'by address' => 'tracked/items/*',
    'one of several lines' => "api/*\ntracked.items.show",
]);
