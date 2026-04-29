# Tables

Source: https://filamentphp.com/docs/5.x/tables/overview

## Column Types

| Column | Use case |
|--------|----------|
| `TextColumn` | Text, numbers, dates |
| `IconColumn` | Booleans and status icons |
| `ImageColumn` | Thumbnails |
| `BadgeColumn` (via `->badge()` on TextColumn) | Enum status with color coding |
| `ToggleColumn` | Inline boolean edit (requires authorization check via `->disabled()`) |
| `TextInputColumn` | Inline text edit (requires authorization check via `->disabled()`) |
| `SelectColumn` | Inline select edit (requires authorization check via `->disabled()`) |
| `CheckboxColumn` | Inline checkbox edit (requires authorization check via `->disabled()`) |

### Text column common modifiers

```php
TextColumn::make('name')
    ->searchable()              // adds to global search box
    ->sortable()                // adds sort arrow to header
    ->label('Full Name')        // custom header label
    ->limit(50)                 // truncate at N chars
    ->wrap()                    // wrap long text
    ->copyable()                // copy-to-clipboard button
    ->dateTime()                // format as datetime
    ->since()                   // human-readable "X ago"
    ->money('USD')              // format as currency
    ->badge()                   // render as badge chip
    ->color('success')          // badge/text color
    ->toggleable(isToggledHiddenByDefault: true) // user can toggle visibility
```

### Icon column

```php
IconColumn::make('is_active')
    ->boolean()                     // green check / red cross
    ->trueIcon('heroicon-o-check-circle')
    ->falseIcon('heroicon-o-x-circle')
```

## Filters

```php
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Illuminate\Database\Eloquent\Builder;

->filters([
    // Boolean filter (checkbox)
    Filter::make('is_featured')
        ->query(fn (Builder $query): Builder => $query->where('is_featured', true))
        ->label('Featured only'),

    // Select filter (single or multiple)
    SelectFilter::make('status')
        ->options(['active' => 'Active', 'inactive' => 'Inactive'])
        ->multiple(),           // allows selecting multiple values

    // Relationship select filter
    SelectFilter::make('category')
        ->relationship('category', 'name'),

    // Ternary: null / true / false
    TernaryFilter::make('email_verified_at')
        ->nullable()
        ->label('Email verified'),
])
```

## Actions on tables

```php
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;

->recordActions([
    ViewAction::make(),
    EditAction::make(),
    DeleteAction::make(),

    // Custom action
    Action::make('activate')
        ->label('Activate')
        ->icon('heroicon-o-check')
        ->color('success')
        ->requiresConfirmation()
        ->action(fn (Model $record) => $record->update(['status' => 'active']))
        ->hidden(fn (Model $record): bool => $record->status === 'active'),
])
->toolbarActions([
    BulkActionGroup::make([
        DeleteBulkAction::make(),

        // Custom bulk action
        Action::make('export')
            ->action(fn (Collection $records) => /* ... */),
    ]),
])
```

## Sorting and default sort

```php
->defaultSort('created_at', 'desc')
```

## Pagination

```php
->paginated([10, 25, 50, 100])     // custom page size options
->paginationPageOptions([10, 25])
->defaultPaginationPageOption(25)
```

## Empty state

```php
->emptyStateHeading('No customers yet')
->emptyStateDescription('Once you add a customer, it will appear here.')
->emptyStateIcon('heroicon-o-users')
->emptyStateActions([
    CreateAction::make()
        ->label('Create customer'),
])
```

## Grouping rows

```php
use Filament\Tables\Grouping\Group;

->groups([
    Group::make('status')->label('Status'),
    Group::make('category.name')->label('Category'),
])
->defaultGroup('status')
```

## Column summaries

```php
use Filament\Tables\Columns\Summarizers\Sum;
use Filament\Tables\Columns\Summarizers\Average;
use Filament\Tables\Columns\Summarizers\Count;

TextColumn::make('price')
    ->money('USD')
    ->summarize([
        Sum::make()->label('Total'),
        Average::make()->label('Avg'),
    ]),
```

## Global table configuration

Apply shared settings across all tables in `AppServiceProvider::boot()`:

```php
use Filament\Tables\Table;

Table::configureUsing(function (Table $table): void {
    $table
        ->paginated([10, 25, 50])
        ->defaultPaginationPageOption(10)
        ->pushColumns([
            TextColumn::make('created_at')
                ->dateTime()
                ->sortable()
                ->toggleable(isToggledHiddenByDefault: true),
        ]);
});
```
