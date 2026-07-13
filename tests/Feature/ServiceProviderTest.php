<?php

it('registers package configuration', function () {
    expect(config('scali-ui.brand.name'))->toBe('Scali.dev')
        ->and(config('scali-ui.assets_url'))->toBe('/vendor/scali-ui');
});

it('registers the package view namespace', function () {
    expect(view()->exists('scali-ui::showcase'))->toBeTrue();
});

it('renders the complete visual showcase', function () {
    $html = view('scali-ui::showcase')->render();

    expect($html)
        ->toContain('Design system oficial')
        ->toContain('scali-ui.css')
        ->toContain('scali-card-interactive');
});
