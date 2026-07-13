<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Scali UI — Design System</title>
    <x-scali::assets />
</head>
<body style="margin: 0; background: #090d0f">
<div class="scali-ui scali-page">
    <x-scali::navbar :links="['Início' => '#inicio', 'Componentes' => '#componentes', 'Formulário' => '#formulario']">
        <x-slot:action><x-scali::button href="#componentes" size="sm">Explorar UI</x-scali::button></x-slot:action>
    </x-scali::navbar>

    <main>
        <section id="inicio" class="scali-section">
            <div class="scali-container scali-grid scali-grid-2" style="align-items: center">
                <div>
                    <span class="scali-kicker">Design system oficial</span>
                    <h1 class="scali-heading" style="margin-top: 1rem">Tecnologia para<br>o seu <span class="text-brand">negócio.</span></h1>
                    <p class="text-muted" style="max-width: 36rem; line-height: 1.8">Uma base visual consistente, acessível e reutilizável para produtos digitais Scali.dev.</p>
                    <div style="display:flex; gap:.75rem; flex-wrap:wrap; margin-top:1.5rem">
                        <x-scali::button>Começar agora</x-scali::button>
                        <x-scali::button variant="secondary">Documentação</x-scali::button>
                    </div>
                </div>
                <x-scali::card>
                    <x-slot:header><h2 class="scali-card-title">Tokens da marca</h2></x-slot:header>
                    <div class="scali-grid scali-grid-2">
                        @foreach(['#00F57A' => 'Verde', '#6D28D9' => 'Roxo', '#101507' => 'Preto', '#F5F5F5' => 'Branco'] as $color => $name)
                            <div><div style="height:4rem;border-radius:.5rem;background:{{ $color }};border:1px solid #29292f"></div><small class="text-muted">{{ $name }} · {{ $color }}</small></div>
                        @endforeach
                    </div>
                </x-scali::card>
            </div>
        </section>

        <section id="componentes" class="scali-section" style="background:#0c1113">
            <div class="scali-container">
                <span class="scali-kicker">Biblioteca Blade</span>
                <h2 class="scali-section-title">Componentes essenciais</h2>
                <div class="scali-grid scali-grid-3" style="margin-top:2rem">
                    @foreach(['sites' => 'Sites profissionais', 'systems' => 'Sistemas web', 'apps' => 'Aplicativos'] as $icon => $title)
                        <x-scali::card interactive>
                            <x-scali::icon :name="$icon" size="lg" class="text-brand" />
                            <h3>{{ $title }}</h3>
                            <p class="text-muted">Estrutura visual pronta para criar experiências digitais consistentes.</p>
                            <x-scali::badge>Disponível</x-scali::badge>
                        </x-scali::card>
                    @endforeach
                </div>
                <div style="margin-top:1rem"><x-scali::alert variant="success" title="Pacote instalado" dismissible>Os componentes Scali UI estão prontos para uso.</x-scali::alert></div>
            </div>
        </section>

        <section id="formulario" class="scali-section">
            <div class="scali-container scali-grid scali-grid-2">
                <div>
                    <span class="scali-kicker">Formulários</span>
                    <h2 class="scali-section-title">Entre em contato</h2>
                    <p class="text-muted">Campos, validações e estados com a identidade da marca.</p>
                </div>
                <x-scali::card>
                    <form>
                        <x-scali::input name="name" label="Nome" placeholder="Seu nome" />
                        <x-scali::input name="email" type="email" label="E-mail" placeholder="voce@empresa.com" />
                        <x-scali::select name="service" label="Serviço"><option>Selecione</option><option>Site</option><option>Sistema</option></x-scali::select>
                        <x-scali::textarea name="message" label="Mensagem" placeholder="Conte sobre o projeto" />
                        <x-scali::button type="submit" style="width:100%">Enviar mensagem</x-scali::button>
                    </form>
                </x-scali::card>
            </div>
        </section>
    </main>
</div>
</body>
</html>
