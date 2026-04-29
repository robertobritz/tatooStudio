# Code Quality

Source: https://filamentphp.com/docs/5.x/resources/code-quality-tips

## Use Schema & Table Classes (Default)

When generating resources, Filament creates dedicated schema and table classes. Always use these — do not inline everything into the resource class:

```
app/Filament/Resources/Customers/
├── CustomerResource.php
├── Pages/
├── Schemas/
│   ├── CustomerForm.php          ← form schema
│   └── CustomerInfolist.php      ← infolist schema (if View page exists)
└── Tables/
    └── CustomersTable.php        ← table definition
```

These classes have a static `configure()` method with no enforced interface, allowing you to pass custom parameters:

```php
class CustomerForm
{
    public static function configure(Schema $schema, bool $isAdmin = false): Schema
    {
        return $schema->components([
            TextInput::make('name')->required(),
            $isAdmin ? TextInput::make('internal_notes') : null,
        ])->filter());
    }
}
```

## Extract Complex Components into Dedicated Classes

When a component requires complex configuration, extract it to its own class:

### Schema components (`Schemas/Components/`)

```php
namespace App\Filament\Resources\Customers\Schemas\Components;

use Filament\Forms\Components\TextInput;

class CustomerNameInput
{
    public static function make(): TextInput
    {
        return TextInput::make('name')
            ->label('Full Name')
            ->required()
            ->maxLength(255)
            ->placeholder('John Doe')
            ->autocomplete('name');
    }
}
```

### Table columns (`Tables/Columns/`)

```php
namespace App\Filament\Resources\Customers\Tables\Columns;

use Filament\Tables\Columns\TextColumn;

class CustomerStatusColumn
{
    public static function make(): TextColumn
    {
        return TextColumn::make('status')
            ->badge()
            ->color(fn (string $state): string => match ($state) {
                'active' => 'success',
                'pending' => 'warning',
                'inactive' => 'danger',
                default => 'gray',
            });
    }
}
```

### Table filters (`Tables/Filters/`)

```php
namespace App\Filament\Resources\Customers\Tables\Filters;

use Filament\Tables\Filters\SelectFilter;

class CustomerStatusFilter
{
    public static function make(): SelectFilter
    {
        return SelectFilter::make('status')
            ->options(['active' => 'Active', 'pending' => 'Pending', 'inactive' => 'Inactive'])
            ->multiple()
            ->label('Status');
    }
}
```

### Actions (`Actions/`)

```php
namespace App\Filament\Resources\Customers\Actions;

use App\Models\Customer;
use Filament\Actions\Action;

class ActivateCustomerAction
{
    public static function make(): Action
    {
        return Action::make('activate')
            ->label('Activate')
            ->icon('heroicon-o-check-circle')
            ->color('success')
            ->requiresConfirmation()
            ->authorize(fn (Customer $record): bool => auth()->user()->can('update', $record))
            ->hidden(fn (Customer $record): bool => $record->isActive())
            ->action(fn (Customer $record) => $record->activate())
            ->successNotificationTitle('Customer activated');
    }
}
```

## Naming Conventions

| Type | Location | Suffix | Example |
|------|----------|--------|---------|
| Schema component | `Schemas/Components/` | (none or `Input`, `Select`) | `CustomerNameInput` |
| Table column | `Tables/Columns/` | `Column` | `CustomerStatusColumn` |
| Table filter | `Tables/Filters/` | `Filter` | `CustomerCountryFilter` |
| Action | `Actions/` | `Action` or `BulkAction` | `EmailCustomerAction`, `ExportCustomersBulkAction` |

## Resource Class Should Stay Lean

The resource class should mostly delegate. Keep it clean:

```php
class CustomerResource extends Resource
{
    protected static ?string $model = Customer::class;
    protected static ?string $recordTitleAttribute = 'name';
    protected static ?string $navigationIcon = 'heroicon-o-user-group';
    protected static ?string $navigationGroup = 'CRM';
    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return CustomerForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CustomersTable::configure($table);
    }

    public static function infolist(Schema $schema): Schema
    {
        return CustomerInfolist::configure($schema);
    }

    public static function getRelations(): array
    {
        return [OrdersRelationManager::class];
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListCustomers::route('/'),
            'create' => Pages\CreateCustomer::route('/create'),
            'view'   => Pages\ViewCustomer::route('/{record}'),
            'edit'   => Pages\EditCustomer::route('/{record}/edit'),
        ];
    }
}
```

## Shared Table Configuration

Avoid duplicating `created_at` / `updated_at` columns in every table. Push them globally:

```php
// AppServiceProvider::boot()
Table::configureUsing(function (Table $table): void {
    $table->pushColumns([
        TextColumn::make('created_at')->dateTime()->sortable()->toggleable(isToggledHiddenByDefault: true),
        TextColumn::make('updated_at')->dateTime()->sortable()->toggleable(isToggledHiddenByDefault: true),
    ]);
});
```
