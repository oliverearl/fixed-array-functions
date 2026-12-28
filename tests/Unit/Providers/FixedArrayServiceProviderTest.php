<?php

declare(strict_types=1);

use Illuminate\Foundation\Application;
use Petrobolos\FixedArray\Providers\FixedArrayServiceProvider;
use Spatie\LaravelPackageTools\Package;

it('can configure the package', function (): void {
    /** @var Application $app */
    $app = mock(Application::class);

    $provider = new FixedArrayServiceProvider($app);
    expect($provider)->toBeInstanceOf(FixedArrayServiceProvider::class);

    $package = new Package();
    $provider->configurePackage($package);

    expect($package->name)->toEqual('fixed-array-functions');
});

it('registers existing classes for Laravel package discovery', function (): void {
    /** @var array{extra: array{laravel: array{providers: list<string>, aliases: array<string, string>}}} $composer */
    $composer = json_decode(
        (string) file_get_contents(__DIR__ . '/../../../composer.json'),
        associative: true,
        flags: JSON_THROW_ON_ERROR,
    );

    $laravel = $composer['extra']['laravel'];

    expect([...$laravel['providers'], ...array_values($laravel['aliases'])])->each->toBeClass();
});
