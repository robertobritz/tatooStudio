# Actions

Source: https://filamentphp.com/docs/5.x/actions/overview

## Built-in Actions

Filament ships many pre-built actions. Import from `Filament\Actions\`:

| Action | Usage |
|--------|-------|
| `CreateAction` | Open create modal or navigate to Create page |
| `EditAction` | Open edit modal or navigate to Edit page |
| `ViewAction` | Navigate to View page |
| `DeleteAction` / `DeleteBulkAction` | Delete record(s) with confirmation |
| `ReplicateAction` | Clone a record |
| `RestoreAction` / `RestoreBulkAction` | Restore soft-deleted records |
| `ForceDeleteAction` / `ForceDeleteBulkAction` | Permanently delete soft-deleted records |
| `ExportAction` | Export records to CSV/XLSX |
| `ImportAction` | Import records from CSV/XLSX |

## Custom Action Classes

Extract custom actions into dedicated classes for reusability:

```php
// app/Filament/Resources/Customers/Actions/EmailCustomerAction.php
namespace App\Filament\Resources\Customers\Actions;

use App\Models\Customer;
use Filament\Actions\Action;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Support\Icons\Heroicon;

class EmailCustomerAction
{
    public static function make(): Action
    {
        return Action::make('email')
            ->label('Send Email')
            ->icon(Heroicon::Envelope)
            ->schema([
                TextInput::make('subject')
                    ->required()
                    ->maxLength(255),
                Textarea::make('body')
                    ->autosize()
                    ->required(),
            ])
            ->action(function (Customer $record, array $data): void {
                // Send email logic
            });
    }
}
```

Use in page header actions:

```php
protected function getHeaderActions(): array
{
    return [
        EmailCustomerAction::make(),
    ];
}
```

Use in table record actions:

```php
->recordActions([
    EmailCustomerAction::make(),
    EditAction::make(),
])
```

## Action Options

```php
Action::make('approve')
    ->label('Approve')
    ->icon('heroicon-o-check')
    ->color('success')                      // success, danger, warning, info, gray
    ->requiresConfirmation()                // show confirm modal
    ->modalHeading('Approve Customer?')
    ->modalDescription('This cannot be undone.')
    ->modalSubmitActionLabel('Yes, approve')

    // Authorization
    ->authorize(fn () => auth()->user()->can('approve', $record))
    // OR
    ->visible(fn (Model $record): bool => $record->status === 'pending')
    ->hidden(fn (Model $record): bool => $record->status !== 'pending')

    // Collect input before executing
    ->schema([
        TextInput::make('reason')->required(),
    ])
    ->action(function (Model $record, array $data): void {
        $record->approve($data['reason']);
    })

    // Success notification
    ->successNotificationTitle('Approved successfully')
    ->failureNotificationTitle('Approval failed')
```

## Grouping Actions

Group related actions to keep the UI clean:

```php
use Filament\Actions\ActionGroup;

->recordActions([
    ViewAction::make(),
    ActionGroup::make([
        EditAction::make(),
        DeleteAction::make(),
        ReplicateAction::make(),
    ]),
])
```

## Modal Actions

Actions can open modals with forms, then execute logic on submit:

```php
Action::make('updateStatus')
    ->schema([
        Select::make('status')
            ->options(['active' => 'Active', 'inactive' => 'Inactive'])
            ->required(),
    ])
    ->action(function (array $data, Model $record): void {
        $record->update(['status' => $data['status']]);
    })
    ->successNotificationTitle('Status updated')
```

## Bulk Actions

```php
use Filament\Actions\BulkAction;
use Illuminate\Database\Eloquent\Collection;

BulkAction::make('activate')
    ->label('Activate selected')
    ->requiresConfirmation()
    ->action(fn (Collection $records) => $records->each->update(['status' => 'active']))
    ->deselectRecordsAfterCompletion()
```

## Authorization Rules

- Custom actions do NOT auto-check policies — always add `->authorize()`, `->visible()`, or `->hidden()` for sensitive operations
- Inline editable columns (`ToggleColumn`, `SelectColumn`, etc.) do not check policies — disable them with `->disabled()`:

```php
ToggleColumn::make('is_active')
    ->disabled(fn (): bool => ! auth()->user()->can('update', $record)),
```
