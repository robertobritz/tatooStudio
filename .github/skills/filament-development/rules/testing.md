# Testing Filament Components

Source: https://filamentphp.com/docs/5.x/testing/overview
Source: https://filamentphp.com/docs/5.x/testing/testing-resources
Source: https://filamentphp.com/docs/5.x/testing/testing-tables
Source: https://filamentphp.com/docs/5.x/testing/testing-schemas
Source: https://filamentphp.com/docs/5.x/testing/testing-actions
Source: https://filamentphp.com/docs/5.x/testing/testing-notifications

## Which classes are Livewire components?

| IS Livewire component | NOT a Livewire component |
|-----------------------|-------------------------|
| Panel page classes (e.g. `ListCustomers`, `EditCustomer`) | Resource classes |
| Relation managers | Schema/Form components |
| Widgets | Action classes |

Always pass Livewire component classes to `livewire()` in Pest.

## Setup

Always authenticate before testing panel pages:

```php
use App\Models\User;

beforeEach(function (): void {
    $this->actingAs(User::factory()->create());
});
```

## Testing Resources

```php
use App\Filament\Resources\CustomerResource\Pages\ListCustomers;
use App\Filament\Resources\CustomerResource\Pages\CreateCustomer;
use App\Filament\Resources\CustomerResource\Pages\EditCustomer;
use App\Models\Customer;

it('can render the list page', function (): void {
    livewire(ListCustomers::class)->assertSuccessful();
});

it('can list customers', function (): void {
    $customers = Customer::factory()->count(5)->create();

    livewire(ListCustomers::class)
        ->assertCanSeeTableRecords($customers);
});

it('can create a customer', function (): void {
    livewire(CreateCustomer::class)
        ->fillForm([
            'name' => 'Jane Doe',
            'email' => 'jane@example.com',
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    assertDatabaseHas('customers', ['email' => 'jane@example.com']);
});

it('validates required fields on create', function (): void {
    livewire(CreateCustomer::class)
        ->fillForm(['name' => ''])
        ->call('create')
        ->assertHasFormErrors(['name' => 'required']);
});

it('can edit a customer', function (): void {
    $customer = Customer::factory()->create();

    livewire(EditCustomer::class, ['record' => $customer->getRouteKey()])
        ->fillForm(['name' => 'Updated Name'])
        ->call('save')
        ->assertHasNoFormErrors();

    expect($customer->refresh()->name)->toBe('Updated Name');
});
```

## Testing Tables

```php
use App\Filament\Resources\CustomerResource\Pages\ListCustomers;

it('can search customers by name', function (): void {
    $customer = Customer::factory()->create(['name' => 'Alice']);
    Customer::factory()->create(['name' => 'Bob']);

    livewire(ListCustomers::class)
        ->searchTable('Alice')
        ->assertCanSeeTableRecords([$customer])
        ->assertCanNotSeeTableRecords([/* Bob record */]);
});

it('can sort customers by name', function (): void {
    $customers = Customer::factory()->count(3)->create();

    livewire(ListCustomers::class)
        ->sortTable('name')
        ->assertCanSeeTableRecords($customers->sortBy('name'), inOrder: true);
});

it('can filter by status', function (): void {
    $active = Customer::factory()->create(['status' => 'active']);
    $inactive = Customer::factory()->create(['status' => 'inactive']);

    livewire(ListCustomers::class)
        ->filterTable('status', 'active')
        ->assertCanSeeTableRecords([$active])
        ->assertCanNotSeeTableRecords([$inactive]);
});

it('can delete a customer from table', function (): void {
    $customer = Customer::factory()->create();

    livewire(ListCustomers::class)
        ->callTableAction(DeleteAction::class, $customer)
        ->assertHasNoTableActionErrors();

    assertModelMissing($customer);
});

it('can bulk delete customers', function (): void {
    $customers = Customer::factory()->count(3)->create();

    livewire(ListCustomers::class)
        ->callTableBulkAction(DeleteBulkAction::class, $customers);

    foreach ($customers as $customer) {
        assertModelMissing($customer);
    }
});
```

## Testing Actions

```php
it('can see the activate action', function (): void {
    $customer = Customer::factory()->create(['status' => 'inactive']);

    livewire(ListCustomers::class)
        ->assertTableActionExists('activate', record: $customer)
        ->assertTableActionEnabled('activate', record: $customer);
});

it('can call a custom action', function (): void {
    $customer = Customer::factory()->create(['status' => 'inactive']);

    livewire(ListCustomers::class)
        ->callTableAction('activate', $customer)
        ->assertHasNoTableActionErrors();

    expect($customer->refresh()->status)->toBe('active');
});

it('cannot activate an already active customer', function (): void {
    $customer = Customer::factory()->create(['status' => 'active']);

    livewire(ListCustomers::class)
        ->assertTableActionHidden('activate', record: $customer);
});
```

## Testing Notifications

```php
use Filament\Notifications\Notification;

it('sends success notification after creating', function (): void {
    livewire(CreateCustomer::class)
        ->fillForm(['name' => 'Jane', 'email' => 'jane@example.com'])
        ->call('create');

    Notification::assertNotified('Customer created');

    // OR test specific properties
    Notification::assertNotified(
        Notification::make()
            ->title('Customer created')
            ->success()
    );
});
```

## Testing Authorization

```php
it('cannot access panel as non-admin', function (): void {
    $this->actingAs(User::factory()->create(['role' => 'user']));

    livewire(ListCustomers::class)
        ->assertForbidden();
});

it('cannot delete without permission', function (): void {
    $customer = Customer::factory()->create();

    $this->actingAs(User::factory()->create(['role' => 'viewer']));

    livewire(ListCustomers::class)
        ->assertTableActionHidden(DeleteAction::class, record: $customer);
});
```

## Common Pitfalls

- Forgetting `actingAs()` before testing — panel pages return 403/redirect
- Passing Resource class to `livewire()` — must use Page classes (`ListCustomers`, not `CustomerResource`)
- Using `assertStatus(200)` — prefer `assertSuccessful()` / `assertForbidden()` / `assertNotFound()`
- Not using `assertHasNoFormErrors()` after `call('create')` or `call('save')` to ensure form submission worked
