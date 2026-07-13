# Scali UI

Design system privado e oficial da Scali.dev para aplicações Laravel. O pacote entrega identidade visual, tokens, logos, ícones SVG e componentes Blade reutilizáveis. Ele não inclui autenticação, banco de dados, regras de negócio ou módulos administrativos.

## Desenvolvimento dos assets com npm

```bash
npm install
npm run dev
```

Para gerar os arquivos finais em `resources/dist`:

```bash
npm run build
```

Os fontes ficam em `resources/src`; logos e ícones originais ficam em `resources/static`. O Vite limpa e recria o diretório de distribuição em cada build.

## Requisitos

- PHP 8.2 ou superior
- Laravel 11 ou 12
- Bootstrap 5.3 é opcional; os tokens do pacote são compatíveis com suas variáveis

## Instalação

Configure o repositório privado no projeto consumidor e instale o pacote:

```bash
composer config repositories.scali-ui vcs git@github.com:caioscali/scali-ui.git
composer require scalidev/scali-ui
php artisan vendor:publish --tag=scali-ui-assets
```

O provider é descoberto automaticamente pelo Laravel. Para personalizar caminhos ou textos da marca:

```bash
php artisan vendor:publish --tag=scali-ui-config
```

Inclua os assets no `<head>` do layout e envolva somente a interface que usará o tema:

```blade
<x-scali::assets />

<div class="scali-ui">
    {{-- interface Scali --}}
</div>
```

A classe `.scali-ui` é obrigatória: ela mantém os tokens e estilos encapsulados, evitando interferência no projeto hospedeiro.

## Uso rápido

```blade
<div class="scali-ui">
    <x-scali::navbar :links="['Início' => '/', 'Projetos' => '/projetos']">
        <x-slot:action>
            <x-scali::button href="/contato" size="sm">Fale conosco</x-scali::button>
        </x-slot:action>
    </x-scali::navbar>

    <x-scali::alert variant="success" title="Tudo certo" dismissible>
        As alterações foram salvas.
    </x-scali::alert>

    <x-scali::card interactive>
        <x-slot:header><h2 class="scali-card-title">Novo projeto</h2></x-slot:header>
        <x-scali::input name="name" label="Nome" :error="$errors->first('name')" />
        <x-scali::button type="submit">Salvar</x-scali::button>
    </x-scali::card>
</div>
```

## Componentes

| Componente | Principais opções |
|---|---|
| `assets` | `include-font`, `defer` |
| `logo` | `variant`: horizontal, vertical, symbol; `tone`: default, dark, white |
| `icon` | `name`, `size`, `label` |
| `button` | `variant`, `size`, `href`, `type`, `disabled` |
| `card` | slots `header` e `footer`; `interactive`, `padding` |
| `badge` | `variant` |
| `alert` | `variant`, `title`, `dismissible` |
| `input`, `textarea`, `select` | `label`, `name`, `help`, `error` |
| `modal` | `id`, `title`, slot `footer`; aberto por `data-scali-modal-open="id"` |
| `toast`, `toast-stack` | `variant`, `dismissible` |
| `table` | conteúdo semântico de tabela via slot |
| `empty-state` | `icon`, `title`, `description` |
| `skeleton` | `width`, `height` |
| `navbar` | `links`, slot `action` |

Variantes de estado: `success`, `warning`, `danger` e `info`. Botões também oferecem `primary`, `secondary` e `ghost`.

## Toasts via JavaScript

```js
window.ScaliUI.toast('Projeto salvo com sucesso.', 'success');
```

O JavaScript também gerencia fechamento de alertas/toasts e abertura de modais. Não depende de jQuery.

## Ícones

Ícones disponíveis: `dashboard`, `sites`, `systems`, `apps`, `seo`, `support`, `settings`, `users`, `reports`, `finance`, `calendar`, `bell`, `shield`, `help`, `check`, `x` e `info`.

```blade
<x-scali::icon name="shield" label="Segurança" size="lg" />
```

## Desenvolvimento

```bash
composer install
composer test
composer format
```

A view `scali-ui::showcase` funciona como catálogo visual. No projeto consumidor, uma rota temporária pode retorná-la:

```php
Route::view('/scali-ui', 'scali-ui::showcase');
```

## Publicação

Use versionamento semântico. Antes de criar uma tag, execute os testes, valide os SVGs e registre mudanças no changelog. Projetos consumidores devem preferir uma faixa estável, por exemplo `^1.0`.
