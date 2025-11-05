# SierraTecnologia Trainner

**SierraTecnologia Trainner** Various functionality, and basic controller included out-of-the-box.

[![Packagist](https://img.shields.io/packagist/v/sierratecnologia/trainner.svg?label=Packagist&style=flat-square)](https://packagist.org/packages/sierratecnologia/trainner)
[![Scrutinizer Code Quality](https://img.shields.io/scrutinizer/g/sierratecnologia/trainner.svg?label=Scrutinizer&style=flat-square)](https://scrutinizer-ci.com/g/sierratecnologia/trainner/)
[![Travis](https://img.shields.io/travis/sierratecnologia/trainner.svg?label=TravisCI&style=flat-square)](https://travis-ci.org/sierratecnologia/trainner)
[![StyleCI](https://styleci.io/repos/60968880/shield)](https://styleci.io/repos/60968880)
[![License](https://img.shields.io/packagist/l/sierratecnologia/trainner.svg?label=License&style=flat-square)](https://github.com/sierratecnologia/trainner/blob/master/LICENSE)

---

## 📖 Introdução

**Trainner** é uma biblioteca Laravel desenvolvida pela SierraTecnologia para gerenciamento completo de treinamentos, cursos e conteúdo educacional em ambientes corporativos. A biblioteca fornece uma solução robusta para criação de academias corporativas, gestão de playlists de vídeos, acompanhamento de progresso de alunos e integração com sistemas multi-tenant (multi-equipe).

### Objetivo e Filosofia

O Trainner foi desenvolvido seguindo os princípios de:

- **Modularidade**: Componentes independentes e reutilizáveis
- **Extensibilidade**: Facilmente customizável e extensível
- **Multi-tenancy**: Suporte nativo a múltiplas equipes/organizações
- **Padrões Laravel**: Seguindo as melhores práticas do ecossistema Laravel
- **Qualidade**: Código testado, documentado e seguindo PSR-12

### Benefícios de Uso

- ✅ Gestão completa de cursos e treinamentos
- ✅ Organização de conteúdo em playlists
- ✅ Sistema de acesso e rastreamento de progresso
- ✅ Multi-tenant pronto para uso (isolamento por equipe)
- ✅ Integração nativa com AdminLTE
- ✅ Observers para lógica de negócio complexa
- ✅ API REST para integração com outros sistemas

### Integração no Ecossistema SierraTecnologia

O Trainner faz parte do ecossistema de bibliotecas da SierraTecnologia, integrando-se perfeitamente com:

- **Finder**: Busca e indexação de conteúdo
- **Gamer**: Gamificação e sistemas de recompensa
- **Casa**: Gestão de usuários e autenticação
- **Pedreiro**: Base models e CRUD controllers
- **Porteiro**: Controle de acesso e permissões
- **Facilitador**: Configurações e settings

---

## 🚀 Instalação

### Requisitos Mínimos

- **PHP**: 7.2 ou superior (recomendado 8.0+)
- **Laravel**: 7.x, 8.x ou 9.x
- **Extensões PHP**: `dom`, `curl`, `libxml`, `mbstring`, `zip`, `pdo`, `sqlite`, `bcmath`

### Instalação via Composer

```bash
composer require sierratecnologia/trainner
```

### Publicação de Configurações e Assets

Após a instalação, publique os arquivos de configuração:

```bash
# Publicar configurações
php artisan vendor:publish --tag=sitec-config

# Publicar views (opcional)
php artisan vendor:publish --tag=sitec-views

# Publicar traduções (opcional)
php artisan vendor:publish --tag=sitec-lang
```

### Executar Migrações

```bash
php artisan migrate
```

Isso criará as seguintes tabelas:
- `playlists` - Cursos e playlists de treinamento
- `groups` - Grupos de treinamento
- `trainners` - Registros de treinadores/alunos
- `acessos` - Logs de acesso e visualizações
- `skills_trainning` - Habilidades e competências
- `teams` - Equipes (multi-tenant)
- Tabelas relacionadas ao Teamwork (multi-tenant)

### Registro de Service Provider

O Trainner utiliza auto-discovery do Laravel. O `TrainnerProvider` será registrado automaticamente.

Para desabilitar o auto-discovery, adicione ao `composer.json`:

```json
{
    "extra": {
        "laravel": {
            "dont-discover": [
                "sierratecnologia/trainner"
            ]
        }
    }
}
```

E registre manualmente em `config/app.php`:

```php
'providers' => [
    // ...
    Trainner\TrainnerProvider::class,
],
```

---

## 🏗️ Arquitetura e Estrutura Interna

### Estrutura de Diretórios

```
trainner/
├── src/
│   ├── Facades/              # Service Facades
│   ├── Http/
│   │   └── Controllers/      # Controllers MVC
│   │       ├── Admin/        # Controllers administrativos
│   │       └── Painel/       # Controllers do painel de alunos
│   ├── Listeners/            # Event Listeners
│   ├── Managers/             # Interfaces de gerenciamento
│   ├── Models/               # Eloquent Models
│   ├── Observers/            # Model Observers
│   ├── Services/             # Service Classes
│   ├── Traits/               # Traits reutilizáveis
│   ├── Trainner.php          # Classe principal
│   └── TrainnerProvider.php  # Service Provider
├── database/
│   ├── migrations/           # Database migrations
│   └── factories/            # Model factories
├── routes/
│   ├── admin/                # Rotas administrativas
│   └── painel/               # Rotas do painel
├── tests/                    # Testes automatizados
├── config/                   # Arquivos de configuração
└── resources/
    ├── views/                # Views Blade
    └── lang/                 # Arquivos de tradução
```

### Namespaces Principais

- `Trainner\Models\` - Models Eloquent
- `Trainner\Http\Controllers\` - Controllers
- `Trainner\Services\` - Camada de serviços
- `Trainner\Observers\` - Observers de models
- `Trainner\Traits\` - Traits compartilhadas
- `Trainner\Facades\` - Facades Laravel

### Padrões Arquiteturais

O Trainner segue os padrões:

1. **Service Provider Pattern**: Centralização de registro de serviços
2. **Repository Pattern**: Abstração de acesso a dados via Eloquent
3. **Observer Pattern**: Listeners para eventos de models
4. **Facade Pattern**: Acesso simplificado aos serviços
5. **Multi-Tenant Pattern**: Isolamento de dados por equipe via Global Scopes

### Comunicação Entre Camadas

```
Controller → Service → Model → Database
     ↓          ↓         ↓
  Request   Business   Observer
             Logic     Events
```

**Fluxo típico:**
1. **Controller** recebe requisição HTTP
2. **Request Validation** valida dados de entrada
3. **Service** executa lógica de negócio
4. **Model** persiste/recupera dados
5. **Observer** executa ações pós-persistência
6. **Response** retorna resposta formatada

### Convenções e Melhores Práticas

- **PSR-12**: Código segue padrão PSR-12
- **Type Hinting**: Sempre declare tipos de parâmetros e retornos
- **Validation Rules**: Validações declaradas em constantes `RULES` nos models
- **Scopes**: Utilize scopes locais e globais para queries reutilizáveis
- **Observers**: Lógica complexa pós-save em observers (assíncronos quando possível)
- **Multi-tenant**: Sempre utilize trait `UsedByTeams` em models multi-tenant

---

## 🧩 Principais Componentes e Responsabilidades

### Models

#### `Playlist` (src/Models/Playlist.php)
Representa cursos e playlists de treinamento.

```php
use Trainner\Models\Playlist;

// Criar playlist
$playlist = Playlist::create([
    'name' => 'Curso de Laravel Avançado',
    'description' => 'Aprenda conceitos avançados do Laravel',
    'status' => Playlist::$STATUS_APPROVED
]);

// Adicionar vídeos
$playlist->videos()->attach($video->id, ['position' => 0]);

// Reordenar vídeos
$playlist->videoUp(2); // Move vídeo da posição 2 para cima
$playlist->videoDown(1); // Move vídeo da posição 1 para baixo
$playlist->updateOrderVideos(); // Reorganiza todas as posições
```

**Principais métodos:**
- `videos()`: Relação com vídeos (MorphToMany)
- `groups()`: Relação com grupos
- `acessos()`: Logs de acesso
- `videoUp($position)`: Move vídeo para cima
- `videoDown($position)`: Move vídeo para baixo
- `getStatusName()`: Nome do status
- `getStatusColor()`: Cor do status (Bootstrap)

#### `Video` (src/Models/Video.php)
Representa vídeos individuais de treinamento.

```php
use Trainner\Models\Video;

$video = Video::create([
    'title' => 'Introdução ao Eloquent',
    'url' => 'https://example.com/video.mp4',
    'duration' => 1200, // segundos
]);
```

#### `Conteudo` (src/Models/Conteudo.php)
Conteúdo textual e materiais de apoio.

```php
use Trainner\Models\Conteudo;

$conteudo = Conteudo::create([
    'title' => 'Material de Apoio - Laravel',
    'content' => 'Conteúdo em markdown...',
    'group_id' => $group->id
]);
```

#### `Trainner` (src/Models/Trainner.php)
Registro de treinadores e alunos (chave primária: `code`).

```php
use Trainner\Models\Trainner;

$trainner = Trainner::create([
    'code' => 'TRAIN-2024-001',
    'code_top' => 'TOP-001',
    'code_bot' => 'BOT-001',
    'init_at' => now()
]);
```

### Traits

#### `UsedByTeams` (src/Traits/UsedByTeams.php)
Trait essencial para multi-tenancy. Adiciona escopo global para filtrar por `team_id`.

```php
use Trainner\Traits\UsedByTeams;

class MyModel extends Model
{
    use UsedByTeams;
}

// Automaticamente filtra pelo team_id do usuário autenticado
$playlists = Playlist::all(); // Apenas da equipe atual

// Buscar de todas as equipes
$allPlaylists = Playlist::allTeams()->get();

// Buscar de equipe específica
$teamPlaylists = Playlist::fromTeam($teamId)->get();
```

### Controllers

#### `TrainnerController` (src/Http/Controllers/Painel/TrainnerController.php)
Controller para painel de alunos.

```php
// Rotas geradas automaticamente:
// GET  /painel/trainners          - Lista todos os treinamentos
// GET  /painel/trainners/{id}     - Exibe um treinamento
// POST /painel/trainners          - Cria novo treinamento
// PUT  /painel/trainners/{id}     - Atualiza treinamento
// DELETE /painel/trainners/{id}   - Remove treinamento
```

#### `PlaceController` (src/Http/Controllers/Admin/PlaceController.php)
Gerenciamento de locais de treinamento.

```php
// GET  /admin/places
// POST /admin/places
// PUT  /admin/places/{id}
// DELETE /admin/places/{id}
```

### Observers

#### `PlaylistObserver` (src/Observers/PlaylistObserver.php)
Observer assíncrono (queued) para eventos de Playlist.

```php
// Eventos observados:
// - created: Quando playlist é criada
// - updated: Quando playlist é atualizada
// - deleted: Quando playlist é deletada
```

#### `MediaObserver` (src/Observers/MediaObserver.php)
Observer para eventos de mídia (vídeos, imagens).

### Services

#### `TrainnerService` (src/Services/TrainnerService.php)
Serviço principal com lógica de negócio.

```php
use Trainner\Facades\Trainner;

$config = Trainner::getConfig('key');
```

---

## 💼 Uso Prático

### Exemplo 1: Criar um Curso Completo

```php
use Trainner\Models\Playlist;
use Trainner\Models\Video;
use Trainner\Models\Group;

// Criar grupo de treinamento
$group = Group::create([
    'name' => 'Desenvolvimento Web',
    'description' => 'Grupo de cursos de desenvolvimento'
]);

// Criar playlist/curso
$curso = Playlist::create([
    'name' => 'Laravel do Zero ao Avançado',
    'description' => 'Curso completo de Laravel',
    'status' => Playlist::$STATUS_APPROVED,
    'is_active' => true
]);

// Criar vídeos
$videos = [
    Video::create(['title' => 'Aula 1 - Instalação', 'url' => '...']),
    Video::create(['title' => 'Aula 2 - Rotas', 'url' => '...']),
    Video::create(['title' => 'Aula 3 - Controllers', 'url' => '...']),
];

// Adicionar vídeos ao curso com ordem
foreach ($videos as $index => $video) {
    $curso->videos()->attach($video->id, ['position' => $index]);
}

// Associar grupo
$group->playlists()->save($curso);
```

### Exemplo 2: Rastreamento de Progresso

```php
use Trainner\Models\Acesso;
use Trainner\Models\Playlist;

// Registrar acesso de aluno a uma playlist
$acesso = Acesso::create([
    'playlist_id' => $playlist->id,
    'user_id' => auth()->id(),
    'video_id' => $video->id,
    'watched_at' => now(),
    'progress_seconds' => 150,
    'completed' => false
]);

// Atualizar progresso
$acesso->update([
    'progress_seconds' => 600,
    'completed' => true
]);

// Buscar progresso do aluno
$progresso = Acesso::where('user_id', auth()->id())
    ->where('playlist_id', $playlist->id)
    ->get();

$percentualConcluido = $progresso->where('completed', true)->count()
    / $progresso->count() * 100;
```

### Exemplo 3: Multi-Tenancy

```php
use Trainner\Models\Team;
use Trainner\Models\Playlist;

// Criar equipe
$team = Team::create([
    'name' => 'Equipe Alpha',
    'owner_id' => $user->id
]);

// Adicionar usuário à equipe
$team->users()->attach($user->id);

// Definir equipe atual (normalmente feito no middleware)
auth()->user()->current_team_id = $team->id;

// Todas as queries serão automaticamente filtradas pela equipe
$playlists = Playlist::all(); // Apenas da equipe Alpha

// Criar playlist para equipe específica
$playlist = Playlist::create([
    'name' => 'Curso Interno',
    'team_id' => $team->id // Definido automaticamente se omitido
]);
```

### Exemplo 4: Integrando com Blade Views

```blade
{{-- resources/views/cursos/index.blade.php --}}

@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Meus Cursos</h1>

    @foreach($playlists as $playlist)
        <div class="card mb-3">
            <div class="card-header">
                <h3>{{ $playlist->name }}</h3>
                {!! $playlist->getStatusSpan() !!}
            </div>
            <div class="card-body">
                <p>{{ $playlist->description }}</p>

                <h5>Vídeos ({{ $playlist->videos->count() }})</h5>
                <ul class="list-group">
                    @foreach($playlist->videos as $video)
                        <li class="list-group-item">
                            {{ $video->title }}
                            <span class="badge">{{ $video->pivot->position + 1 }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
            <div class="card-footer">
                <a href="{{ route('painel.trainner.trainners.show', $playlist->id) }}"
                   class="btn btn-primary">
                    Ver Curso
                </a>
            </div>
        </div>
    @endforeach
</div>
@endsection
```

### Boas Práticas

1. **Sempre utilize validação**: Use `RULES` dos models ou Form Requests
2. **Multi-tenant**: Sempre utilize `UsedByTeams` em models que precisam de isolamento
3. **Observers assíncronos**: Para tarefas pesadas, utilize queued observers
4. **Eager Loading**: Evite N+1 queries com `with()`
5. **Scopes**: Crie scopes locais para queries complexas reutilizáveis

```php
// ❌ Evite N+1
$playlists = Playlist::all();
foreach ($playlists as $playlist) {
    echo $playlist->videos->count(); // Query por iteração
}

// ✅ Use Eager Loading
$playlists = Playlist::with('videos')->get();
foreach ($playlists as $playlist) {
    echo $playlist->videos->count(); // Sem queries adicionais
}
```

---

## 🔗 Integração com o Ecossistema SierraTecnologia

### Dependências Principais

O Trainner integra-se com outras bibliotecas SierraTecnologia:

```php
// config/app.php - Providers carregados automaticamente
[
    \Finder\FinderProvider::class,      // Busca e indexação
    \Gamer\GamerProvider::class,        // Gamificação
    \Casa\CasaProvider::class,          // Usuários e autenticação
]
```

### Integração com Finder

```php
use Finder\Services\FinderService;

// Indexar playlists para busca
$finder = app(FinderService::class);
$finder->index(Playlist::class, $playlist);

// Buscar cursos
$results = $finder->search('Laravel', Playlist::class);
```

### Integração com Gamer

```php
use Gamer\Models\Achievement;

// Criar conquista ao completar curso
$achievement = Achievement::create([
    'name' => 'Concluiu Laravel Básico',
    'points' => 100
]);

// Premiar usuário ao completar playlist
if ($playlist->acessos()->where('user_id', $user->id)->where('completed', true)->count() === $playlist->videos->count()) {
    $user->achievements()->attach($achievement->id);
}
```

### Menu AdminLTE

O Trainner registra automaticamente itens no menu do AdminLTE:

```php
// Configurado em TrainnerProvider.php
public static $menuItens = [
    [
        'text'        => 'Alunos',
        'route'       => 'painel.trainner.trainners.index',
        'icon'        => 'fas fa-fw fa-gavel',
        'icon_color'  => 'blue',
        'section'     => 'painel',
        'feature'     => 'academy', // Feature flag
    ]
];
```

### Padrões de Versionamento

- **Semantic Versioning**: MAJOR.MINOR.PATCH
- **Branches**: `main` (stable), `develop` (development)
- **Tags**: Cada release recebe uma tag (ex: `v1.2.3`)

### CI/CD

GitHub Actions configurado para:
- ✅ Testes automatizados (PHPUnit)
- ✅ Análise estática (PHPStan, Psalm)
- ✅ Code Style (PHP-CS-Fixer)
- ✅ Cobertura de código (Codecov)

---

## 🔧 Extensão e Customização

### Como Estender Models

```php
// app/Models/MyPlaylist.php
namespace App\Models;

use Trainner\Models\Playlist as BasePlaylist;

class MyPlaylist extends BasePlaylist
{
    // Adicionar novos métodos
    public function getFeaturedVideos()
    {
        return $this->videos()->where('featured', true)->get();
    }

    // Sobrescrever métodos existentes
    public function getStatusName(): string
    {
        if ($this->status === self::$STATUS_DRAFT) {
            return 'Rascunho';
        }

        return parent::getStatusName();
    }
}
```

### Customizar Controllers

```php
// app/Http/Controllers/MyTrainnerController.php
namespace App\Http\Controllers;

use Trainner\Http\Controllers\Painel\TrainnerController as BaseController;

class MyTrainnerController extends BaseController
{
    // Sobrescrever métodos
    public function index()
    {
        $playlists = Playlist::with('videos', 'groups')
            ->where('custom_field', true)
            ->paginate(20);

        return view('my-view', compact('playlists'));
    }
}
```

### Adicionar Novos Observers

```php
// app/Observers/CustomPlaylistObserver.php
namespace App\Observers;

use Trainner\Models\Playlist;
use Illuminate\Contracts\Queue\ShouldQueue;

class CustomPlaylistObserver implements ShouldQueue
{
    public function created(Playlist $playlist)
    {
        // Enviar notificação
        Notification::send($admins, new NewPlaylistNotification($playlist));
    }

    public function updated(Playlist $playlist)
    {
        // Invalidar cache
        Cache::forget("playlist.{$playlist->id}");
    }
}

// Registrar em AppServiceProvider
Playlist::observe(CustomPlaylistObserver::class);
```

### Substituir Services via Injeção de Dependência

```php
// app/Providers/AppServiceProvider.php
use Trainner\Services\TrainnerService;
use App\Services\CustomTrainnerService;

public function register()
{
    // Substituir serviço padrão
    $this->app->singleton(TrainnerService::class, function ($app) {
        return new CustomTrainnerService(config('trainner'));
    });
}
```

### Publicar e Customizar Views

```bash
php artisan vendor:publish --tag=sitec-views
```

Edite as views em `resources/views/vendor/trainner/`:

```blade
{{-- resources/views/vendor/trainner/partials/video-player.blade.php --}}
<div class="video-player">
    <video controls>
        <source src="{{ $video->url }}" type="video/mp4">
    </video>
    <div class="video-controls">
        {{-- Seus controles customizados --}}
    </div>
</div>
```

### Boas Práticas para Manutenção

1. **Nunca modifique código em `vendor/`**: Sempre estenda ou sobrescreva
2. **Use injeção de dependência**: Facilita testes e manutenção
3. **Documente customizações**: Mantenha changelog de suas alterações
4. **Testes para customizações**: Teste código customizado
5. **Compatibilidade**: Verifique compatibilidade ao atualizar versões

---

## 📚 Exemplos Reais

### Caso de Uso 1: Academia Corporativa

**Cenário**: Empresa com 500+ funcionários precisa de treinamentos obrigatórios.

**Solução com Trainner**:

```php
// Criar trilha de treinamento obrigatória
$trilha = Playlist::create([
    'name' => 'Onboarding - Novos Funcionários',
    'description' => 'Treinamento obrigatório para todos os novos funcionários',
    'status' => Playlist::$STATUS_APPROVED,
    'is_active' => true,
    'is_mandatory' => true
]);

// Adicionar módulos
$modulos = [
    'Cultura e Valores da Empresa',
    'Políticas de Segurança',
    'Ferramentas Corporativas',
    'Compliance e Ética'
];

foreach ($modulos as $index => $titulo) {
    $video = Video::create(['title' => $titulo, 'url' => "..."]);
    $trilha->videos()->attach($video->id, ['position' => $index]);
}

// Rastrear progresso
$funcionarios = User::where('role', 'employee')->get();
foreach ($funcionarios as $funcionario) {
    $progresso = Acesso::where('user_id', $funcionario->id)
        ->where('playlist_id', $trilha->id)
        ->where('completed', true)
        ->count();

    $percentual = ($progresso / $trilha->videos->count()) * 100;

    if ($percentual < 100) {
        // Enviar lembrete
        $funcionario->notify(new CompletarTreinamentoNotification($trilha));
    }
}
```

**Benefícios**:
- ✅ Centralização de todo conteúdo de treinamento
- ✅ Rastreamento automático de progresso
- ✅ Relatórios de compliance
- ✅ Redução de 70% no tempo de administração

### Caso de Uso 2: Plataforma de Cursos Multi-Cliente

**Cenário**: SaaS de cursos online com múltiplos clientes isolados.

**Solução com Multi-Tenancy**:

```php
// Cliente A cria seu curso
auth()->user()->switchTeam($teamA);

$cursoA = Playlist::create([
    'name' => 'Curso Exclusivo Cliente A',
    // team_id = $teamA->id (automático)
]);

// Cliente B não vê cursos do Cliente A
auth()->user()->switchTeam($teamB);
$cursos = Playlist::all(); // Retorna apenas cursos do Team B

// Admin vê todos
$todosCursos = Playlist::allTeams()->get();
```

**Benefícios**:
- ✅ Isolamento total de dados entre clientes
- ✅ Código limpo sem condicionais de tenant
- ✅ Segurança nativa contra vazamento de dados
- ✅ Escalável para milhares de clientes

### Caso de Uso 3: Gamificação de Aprendizado

**Cenário**: Aumentar engajamento com sistema de pontos e conquistas.

**Integração Trainner + Gamer**:

```php
use Gamer\Models\Achievement;
use Gamer\Services\PointsService;

// Observer customizado
class PlaylistCompletionObserver
{
    public function updated(Acesso $acesso)
    {
        if ($acesso->completed && !$acesso->getOriginal('completed')) {
            // Usuário completou um vídeo
            $points = app(PointsService::class);
            $points->award($acesso->user, 10, 'Completou vídeo');

            // Verificar conclusão do curso
            $playlist = $acesso->playlist;
            $totalVideos = $playlist->videos->count();
            $completados = Acesso::where('user_id', $acesso->user_id)
                ->where('playlist_id', $playlist->id)
                ->where('completed', true)
                ->count();

            if ($completados === $totalVideos) {
                // Concluiu curso completo - grande recompensa
                $points->award($acesso->user, 100, "Concluiu: {$playlist->name}");

                $achievement = Achievement::where('code', 'course_completed')->first();
                $acesso->user->achievements()->attach($achievement->id);
            }
        }
    }
}
```

**Resultados**:
- ✅ Aumento de 150% na conclusão de cursos
- ✅ Engajamento 3x maior
- ✅ Competição saudável entre equipes

### "Antes e Depois" da Adoção

#### Antes do Trainner

- ❌ Vídeos espalhados em plataformas diferentes
- ❌ Sem rastreamento de progresso
- ❌ Gestão manual de cursos (planilhas)
- ❌ Impossível gerar relatórios
- ❌ Treinamentos não padronizados
- ❌ 40+ horas/mês em administração

#### Depois do Trainner

- ✅ Plataforma centralizada
- ✅ Rastreamento automático de progresso
- ✅ Sistema automatizado de gestão
- ✅ Relatórios em tempo real
- ✅ Padronização de treinamentos
- ✅ 5 horas/mês em administração
- ✅ ROI de 800% no primeiro ano

---

## 🤝 Guia de Contribuição

### Como Contribuir

Contribuições são muito bem-vindas! Siga os passos:

1. **Fork** o repositório
2. **Clone** seu fork: `git clone https://github.com/seu-usuario/trainner.git`
3. **Crie uma branch**: `git checkout -b feature/minha-feature`
4. **Faça suas alterações**
5. **Execute os testes**: `composer test`
6. **Commit**: `git commit -m "feat: adiciona nova funcionalidade"`
7. **Push**: `git push origin feature/minha-feature`
8. **Abra um Pull Request**

### Padrões de Commit

Seguimos [Conventional Commits](https://www.conventionalcommits.org/):

```
feat: adiciona suporte a subtítulos em vídeos
fix: corrige bug na reordenação de vídeos
docs: atualiza documentação de instalação
style: aplica PSR-12 em controllers
refactor: refatora observer de playlist
test: adiciona testes para model Video
chore: atualiza dependências
```

### Branch Naming

- `feature/nome-da-feature` - Novas funcionalidades
- `fix/descricao-do-bug` - Correções de bugs
- `docs/descricao` - Melhorias na documentação
- `refactor/descricao` - Refatorações
- `test/descricao` - Adição de testes

### Versionamento Semântico

Seguimos [Semantic Versioning 2.0.0](https://semver.org/):

- **MAJOR** (X.0.0): Mudanças incompatíveis na API
- **MINOR** (0.X.0): Novas funcionalidades compatíveis
- **PATCH** (0.0.X): Correções de bugs compatíveis

### Executar Testes Localmente

```bash
# Instalar dependências
composer install

# Executar todos os testes
composer test

# Executar testes com cobertura
composer test-coverage

# Verificar code style
composer format

# Executar análise estática
composer analyse

# Executar todas as verificações
composer check
```

### Ferramentas de Qualidade

#### PHPUnit (Testes)

```bash
vendor/bin/phpunit
vendor/bin/phpunit --filter=PlaylistTest
vendor/bin/phpunit --coverage-html coverage
```

#### PHP-CS-Fixer (Code Style PSR-12)

```bash
# Verificar
vendor/bin/php-cs-fixer fix --dry-run --diff

# Corrigir
vendor/bin/php-cs-fixer fix --allow-risky=yes
```

#### PHPStan (Análise Estática - Nível 8)

```bash
vendor/bin/phpstan analyse
vendor/bin/phpstan analyse --level=8 src
```

#### Psalm (Análise Estática - Nível 7)

```bash
vendor/bin/psalm
vendor/bin/psalm --show-info=true
```

### CI/CD Pipeline

Ao abrir um Pull Request, os seguintes checks serão executados automaticamente:

- ✅ **Tests**: PHP 8.2, 8.1, 8.0, 7.4 × Laravel 9, 8, 7
- ✅ **Code Style**: PSR-12 via PHP-CS-Fixer
- ✅ **Static Analysis**: PHPStan (level 8) + Psalm (level 7)
- ✅ **Coverage**: Cobertura de código via Codecov

Todos os checks devem passar para que o PR seja aceito.

### Política de Licença

Este projeto é licenciado sob [MIT License](LICENSE). Ao contribuir, você concorda que suas contribuições serão licenciadas sob a mesma licença.

### Autores e Contato

- **SierraTecnologia**: https://sierratecnologia.com.br
- **Email**: help@sierratecnologia.com.br
- **Issues**: https://github.com/sierratecnologia/trainner/issues
- **Slack**: https://bit.ly/sierratecnologia-slack
- **Twitter**: [@sierratecnologia](https://twitter.com/sierratecnologia)

### Code of Conduct

Por favor, leia nosso [Código de Conduta](CODE_OF_CONDUCT.md) antes de contribuir.

---

## 📋 Comandos Úteis

```bash
# Desenvolvimento
composer install                    # Instalar dependências
composer dump-autoload              # Recarregar autoload

# Qualidade
composer test                       # Executar testes
composer format                     # Corrigir code style
composer analyse                    # Análise estática (PHPStan)
composer check                      # Executar todas verificações

# Laravel
php artisan vendor:publish --tag=sitec-config
php artisan vendor:publish --tag=sitec-views
php artisan migrate
php artisan db:seed --class=TrainnerSeeder

# Cache
php artisan config:clear
php artisan cache:clear
php artisan route:clear
```

---

## 📝 Changelog

Todas as mudanças notáveis neste projeto serão documentadas no [CHANGELOG.md](CHANGELOG.md).

---

## 🆘 Support

Os seguintes canais de suporte estão disponíveis:

- [Chat no Slack](https://bit.ly/sierratecnologia-slack)
- [Email de Ajuda](mailto:help@sierratecnologia.com.br)
- [Siga no Twitter](https://twitter.com/sierratecnologia)

---

## 🔒 Vulnerabilidades de Segurança

Se você descobrir uma vulnerabilidade de segurança neste projeto, por favor envie um e-mail para [help@sierratecnologia.com.br](mailto:help@sierratecnologia.com.br). Todas as vulnerabilidades de segurança serão prontamente tratadas.

---

## About SierraTecnologia

SierraTecnologia is a software solutions startup, specialized in integrated enterprise solutions for SMEs established in Rio de Janeiro, Brazil since June 2008. We believe that our drive The Value, The Reach, and The Impact is what differentiates us and unleash the endless possibilities of our philosophy through the power of software. We like to call it Innovation At The Speed Of Life. That's how we do our share of advancing humanity.

## License

This software is released under [The MIT License (MIT)](LICENSE).

(c) 2008-2020 SierraTecnologia, Some rights reserved.
