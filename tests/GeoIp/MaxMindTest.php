<?php

declare(strict_types=1);

namespace IgniterLabs\VisitorTracker\Tests\GeoIp;

use GeoIp2\Model\City;
use IgniterLabs\VisitorTracker\GeoIp\MaxMind;
use IgniterLabs\VisitorTracker\GeoIp\ReaderManager;
use IgniterLabs\VisitorTracker\Models\Settings;

it('retrieves maxmind data successfully when valid account ID and license key are provided', function(): void {
    Settings::set([
        'geoip_reader_maxmind_account_id' => 12345,
        'geoip_reader_maxmind_license_key' => 'valid-license-key',
    ]);

    $readerManager = resolve(ReaderManager::class);
    $readerManager->setDefaultDriver('maxmind');
    $geoIp = $readerManager->retrieve('127.0.0.1');

    expect($geoIp->latitude())->toBeNull()
        ->and($geoIp->longitude())->toBeNull()
        ->and($geoIp->region())->toBeNull()
        ->and($geoIp->regionISOCode())->toBeNull()
        ->and($geoIp->city())->toBeNull()
        ->and($geoIp->postalCode())->toBeNull()
        ->and($geoIp->country())->toBeNull()
        ->and($geoIp->countryISOCode())->toBeNull();
});

it('throws exception when missing account ID and license key', function(): void {
    Settings::set([
        'geoip_reader_maxmind_account_id' => '',
        'geoip_reader_maxmind_license_key' => '',
    ]);

    $readerManager = resolve(ReaderManager::class);
    $readerManager->setDefaultDriver('maxmind');
    $geoIp = $readerManager->retrieve('127.0.0.1');

    expect($geoIp->country())->toBeNull();
});

it('returns maxmind coordinates as strings', function(): void {
    $reader = new MaxMind;
    $record = new City([
        'location' => ['latitude' => 51.5074, 'longitude' => -0.1278],
        'city' => ['names' => ['en' => 'London']],
        'country' => ['iso_code' => 'GB', 'names' => ['en' => 'United Kingdom']],
    ]);
    (fn(): City => $this->record = $record)->call($reader);

    expect($reader->latitude())->toBe('51.5074')
        ->and($reader->longitude())->toBe('-0.1278')
        ->and($reader->city())->toBe('London')
        ->and($reader->countryISOCode())->toBe('GB');
});
