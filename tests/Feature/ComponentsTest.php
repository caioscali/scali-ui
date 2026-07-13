<?php

use Illuminate\Support\Facades\Blade;

it('renders the primary button component', function () {
    $html = Blade::render('<div class="scali-ui"><x-scali::button>Salvar</x-scali::button></div>');

    expect($html)
        ->toContain('scali-btn-primary')
        ->toContain('Salvar');
});

it('renders accessible validation feedback', function () {
    $html = Blade::render('<x-scali::input name="email" label="E-mail" error="Campo obrigatório" />');

    expect($html)
        ->toContain('aria-invalid="true"')
        ->toContain('email-error')
        ->toContain('Campo obrigatório');
});

it('renders a symbol from the svg sprite', function () {
    $html = Blade::render('<x-scali::icon name="dashboard" label="Dashboard" class="text-brand" />');

    expect($html)
        ->toContain('scali-icons.svg#dashboard')
        ->toContain('class="scali-icon text-brand"')
        ->toContain('aria-label="Dashboard"');
});
