# Security

Source: https://filamentphp.com/docs/5.x/advanced/security

## Panel Access in Production

By default, ALL users can access Filament in local environments. In production, implement `FilamentUser`:

```php
class User extends Authenticatable implements FilamentUser
{
    public function canAccessPanel(Panel $panel): bool
    {
        return $this->hasRole('admin') && $this->hasVerifiedEmail();
    }
}
```

Never leave production panels without this guard.

## Resource Authorization (Automatic)

Filament auto-checks Model Policies for standard CRUD operations:

| Policy method | Checked when |
|---------------|-------------|
| `viewAny()` | Viewing the list page / navigation visibility |
| `view()` | Viewing a single record |
| `create()` | Accessing the Create page |
| `update()` | Accessing the Edit page |
| `delete()` / `deleteAny()` | Delete action |
| `restore()` / `restoreAny()` | Restore action |
| `forceDelete()` / `forceDeleteAny()` | Force delete action |

If no policy exists, Filament allows all operations.

## Custom Actions & Pages (Manual Authorization)

**Filament does NOT auto-authorize custom actions or custom pages.** You must explicitly authorize them:

```php
// Option 1: authorize() closure
Action::make('publish')
    ->authorize(fn (Model $record): bool => auth()->user()->can('publish', $record))
    ->action(fn (Model $record) => $record->publish()),

// Option 2: visible/hidden
Action::make('publish')
    ->visible(fn (Model $record): bool => auth()->user()->can('publish', $record)),
```

## Inline Editable Columns (No Policy Check)

`ToggleColumn`, `TextInputColumn`, `SelectColumn`, `CheckboxColumn` do NOT check policies before saving. Control access with `->disabled()`:

```php
ToggleColumn::make('is_active')
    ->disabled(fn (Model $record): bool => ! auth()->user()->can('update', $record)),

SelectColumn::make('status')
    ->options(['active' => 'Active', 'inactive' => 'Inactive'])
    ->disabled(fn (): bool => ! auth()->user()->hasRole('admin')),
```

## Input Sanitization

### URL fields — validate scheme before passing to `->url()`

```php
TextColumn::make('website')
    ->url(function (?string $state): ?string {
        if (! $state) {
            return null;
        }

        if (! str_starts_with($state, 'http://') && ! str_starts_with($state, 'https://')) {
            return null;
        }

        return $state;
    }),
```

### HTML output is auto-sanitized via Symfony HtmlSanitizer

When using `->html()` or `->markdown()` on `TextColumn` / `TextEntry`, output is automatically sanitized. The default config allows safe elements, relative links, `class`, `style`, and Filament-internal `data-*` attributes.

**Never use `->extraAttributes()` / `->extraInputAttributes()` with unsanitized user input** — these are not escaped:

```php
// DANGEROUS — never pass user input here
->extraAttributes(['data-value' => $userInput])

// SAFE — use only trusted/hardcoded values
->extraAttributes(['x-data' => 'myAlpineComponent'])
```

### In Blade views

```blade
{{-- Correct: sanitize before rendering HTML --}}
{!! str($record->content)->sanitizeHtml() !!}

{{-- Correct: render Markdown then sanitize --}}
{!! str($record->content)->markdown()->sanitizeHtml() !!}

{{-- NEVER do this with user content --}}
{!! $record->content !!}
```

### Customizing HtmlSanitizer

Extend in a service provider to add/remove allowed attributes:

```php
use Symfony\Component\HtmlSanitizer\HtmlSanitizerConfig;

public function register(): void
{
    // Add an attribute
    $this->app->extend(
        HtmlSanitizerConfig::class,
        fn (HtmlSanitizerConfig $config): HtmlSanitizerConfig => $config
            ->allowAttribute('data-custom', allowedElements: '*'),
    );

    // Remove 'style' attribute (disables some rich editor features)
    $this->app->extend(
        HtmlSanitizerConfig::class,
        fn (HtmlSanitizerConfig $config): HtmlSanitizerConfig => $config
            ->dropAttribute('style', '*'),
    );
}
```

> **Warning:** Removing `data-color`, `data-cols`, `data-id`, or `style` may break Filament's rich editor rendering.

## Multi-Factor Authentication

Filament supports MFA via TOTP apps and email codes. Enable in panel configuration:

```php
use Filament\Auth\MultiFactor\GoogleTwoFactor;
use Filament\Auth\MultiFactor\EmailCode;

->mfa([
    GoogleTwoFactor::make(),
    EmailCode::make(),
])
```

MFA is not enabled by default — enable it when your application requires higher security.

## Common Pitfalls

- Not implementing `FilamentUser` in production → all users can access panels
- Adding custom actions without `->authorize()` or `->visible()` → unauthorized access
- Using inline editable columns without `->disabled()` checks → unauthorized data changes
- Passing `$request->all()` or unvalidated user data to `->url()`, `->icon()`, `->extraAttributes()` → XSS
- Using `{!! $content !!}` without `->sanitizeHtml()` in Blade views → stored XSS
