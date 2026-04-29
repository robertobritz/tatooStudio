# Resources, Forms & Schemas

Source: https://filamentphp.com/docs/5.x/resources/overview
Source: https://filamentphp.com/docs/5.x/forms/overview
Source: https://filamentphp.com/docs/5.x/schemas/overview

## Generating Resources

Always use Artisan to scaffold resources — never create files manually:

```bash
# Basic resource (List, Create, Edit pages)
php artisan make:filament-resource Customer

# With auto-generated form/table from DB schema
php artisan make:filament-resource Customer --generate

# Simple resource: single page with modals (good for simple models)
php artisan make:filament-resource Customer --simple

# With soft-delete support (restore, force-delete, trashed filter)
php artisan make:filament-resource Customer --soft-deletes

# With a View page
php artisan make:filament-resource Customer --view

# Generate model, migration and factory alongside the resource
php artisan make:filament-resource Customer --model --migration --factory
```

### Generated file structure

```
app/Filament/Resources/
└── Customers/
    ├── CustomerResource.php       ← resource class
    ├── Pages/
    │   ├── CreateCustomer.php
    │   ├── EditCustomer.php
    │   └── ListCustomers.php
    ├── Schemas/
    │   └── CustomerForm.php       ← form/infolist schema
    └── Tables/
        └── CustomersTable.php     ← table definition
```

## Record Title Attribute

Required for global search and some UI labels:

```php
protected static ?string $recordTitleAttribute = 'name';
```

Use an Eloquent accessor if a single column isn't enough to identify a record.

## Forms (Schemas)

The `form()` method in the resource delegates to a schema class by default:

```php
use App\Filament\Resources\Customers\Schemas\CustomerForm;
use Filament\Schemas\Schema;

public static function form(Schema $schema): Schema
{
    return CustomerForm::configure($schema);
}
```

Inside `CustomerForm`:

```php
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;

class CustomerForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required()
                    ->maxLength(255),
                TextInput::make('email')
                    ->email()
                    ->required()
                    ->unique(ignoreRecord: true),
                Select::make('status')
                    ->options(['active' => 'Active', 'inactive' => 'Inactive'])
                    ->required(),
            ]);
    }
}
```

### Hiding/showing fields per operation

```php
use Filament\Support\Enums\Operation;

// Only show on Create
TextInput::make('password')
    ->password()
    ->required()
    ->visibleOn(Operation::Create),

// Hide on Edit
TextInput::make('password')
    ->password()
    ->hiddenOn(Operation::Edit),
```

### Reactive fields

Use `->live()` to trigger re-renders when a field changes, and `$get`/`$set` closures to read or write other fields:

```php
Select::make('country')
    ->options(Country::pluck('name', 'id'))
    ->live(),

Select::make('state')
    ->options(fn (Get $get) => State::where('country_id', $get('country'))->pluck('name', 'id')),
```

### Layout components

Organize long forms with layout components from `filament/schemas`:

```php
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Tabs;

Section::make('Contact Details')
    ->schema([
        Grid::make(2)->schema([
            TextInput::make('first_name'),
            TextInput::make('last_name'),
        ]),
        TextInput::make('email')->email(),
    ]),
```

### Validation

Chain validation directly on field components — do not use separate Form Request classes for Filament forms:

```php
TextInput::make('email')
    ->email()
    ->required()
    ->unique(table: 'users', column: 'email', ignoreRecord: true)
    ->maxLength(255),

TextInput::make('website')
    ->url()
    ->maxLength(255),

TextInput::make('price')
    ->numeric()
    ->minValue(0)
    ->maxValue(99999),
```

## Tables

The `table()` method delegates to a table class by default:

```php
use App\Filament\Resources\Customers\Tables\CustomersTable;
use Filament\Tables\Table;

public static function table(Table $table): Table
{
    return CustomersTable::configure($table);
}
```

Inside `CustomersTable`:

```php
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class CustomersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->searchable()->sortable(),
                TextColumn::make('email')->searchable(),
                TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'active' => 'success',
                        'inactive' => 'danger',
                        default => 'gray',
                    }),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options(['active' => 'Active', 'inactive' => 'Inactive']),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
```

### Relationship columns

Use dot notation — Filament eager-loads automatically:

```php
TextColumn::make('author.name'),
TextColumn::make('category.parent.name'), // nested
```

### Global table columns via AppServiceProvider

To push shared columns (e.g. `created_at`, `updated_at`) to every table without modifying each class:

```php
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

// In AppServiceProvider::boot()
Table::configureUsing(function (Table $table): void {
    $table->pushColumns([
        TextColumn::make('created_at')
            ->sortable()
            ->toggleable(isToggledHiddenByDefault: true),
        TextColumn::make('updated_at')
            ->sortable()
            ->toggleable(isToggledHiddenByDefault: true),
    ]);
});
```

## Resource Navigation

```php
use BackedEnum;
use UnitEnum;

protected static ?string $navigationLabel = 'Customers';
protected static string | BackedEnum | null $navigationIcon = 'heroicon-o-user-group';
protected static ?int $navigationSort = 2;
protected static string | UnitEnum | null $navigationGroup = 'Shop';
```

Use `getModelLabel()` / `getPluralModelLabel()` for localized labels:

```php
public static function getModelLabel(): string
{
    return __('filament/resources/customer.label');
}
```

## Authorization

Filament automatically checks Model Policies for CRUD operations. Ensure policies exist and return the correct values:

```php
// Policy methods checked automatically:
// viewAny(), create(), update(), view(), delete(), restore(), forceDelete()

public function viewAny(User $user): bool
{
    return $user->hasPermissionTo('view customers');
}
```

If `viewAny()` returns `false`, the resource won't appear in the navigation. Custom actions on pages must be authorized manually — see `rules/security.md`.

## Infolists

Use an infolist on View pages to display read-only record data:

```php
use App\Filament\Resources\Customers\Schemas\CustomerInfolist;
use Filament\Schemas\Schema;

public static function infolist(Schema $schema): Schema
{
    return CustomerInfolist::configure($schema);
}
```

Inside the infolist schema, use `TextEntry`, `IconEntry`, `ImageEntry`, etc.:

```php
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\IconEntry;

TextEntry::make('name'),
TextEntry::make('email'),
IconEntry::make('is_active')->boolean(),
```
