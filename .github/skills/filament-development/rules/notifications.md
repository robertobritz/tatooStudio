# Notifications

Source: https://filamentphp.com/docs/5.x/notifications/overview

## Flash Notifications (Immediate)

Send a notification immediately to the current user after a request:

```php
use Filament\Notifications\Notification;

Notification::make()
    ->title('Saved successfully')
    ->success()
    ->send();

Notification::make()
    ->title('Something went wrong')
    ->body('Please try again later.')
    ->danger()
    ->send();

Notification::make()
    ->title('Warning')
    ->warning()
    ->send();

Notification::make()
    ->title('Info')
    ->info()
    ->send();
```

Available colors: `success`, `danger`, `warning`, `info`, `gray`.

### Notification with action button

```php
Notification::make()
    ->title('Order created')
    ->success()
    ->actions([
        \Filament\Notifications\Actions\Action::make('view')
            ->label('View Order')
            ->url(route('orders.show', $order))
            ->button(),
    ])
    ->send();
```

## Database Notifications (Persistent)

Store notifications in the database for retrieval later. Requires the `notifications` table:

```bash
php artisan make:notifications-table
php artisan migrate
```

Send to a specific user:

```php
Notification::make()
    ->title('New order received')
    ->body("Order #{$order->id} from {$order->customer->name}")
    ->actions([
        \Filament\Notifications\Actions\Action::make('view')
            ->url(OrderResource::getUrl('view', ['record' => $order])),
    ])
    ->sendToDatabase($user);
```

Send to multiple users:

```php
Notification::make()
    ->title('System maintenance')
    ->warning()
    ->sendToDatabase(User::all());
```

Enable the database notifications bell icon in the panel config:

```php
->databaseNotifications()
->databaseNotificationsPolling('30s')  // poll interval (default: 30s)
```

## Broadcast Notifications (Real-time)

Requires a WebSocket server (e.g. Laravel Echo + Pusher / Soketi):

```php
Notification::make()
    ->title('New message')
    ->body($message->body)
    ->broadcast($user);
```

Or combine database + broadcast:

```php
Notification::make()
    ->title('New message')
    ->sendToDatabase($user)
    ->broadcast($user);
```

## Using Notifications in Actions

Actions automatically send notifications via `->successNotificationTitle()` and `->failureNotificationTitle()`:

```php
Action::make('activate')
    ->action(fn (Model $record) => $record->activate())
    ->successNotificationTitle('Record activated')
    ->failureNotificationTitle('Activation failed');
```

For custom notification logic inside an action:

```php
Action::make('process')
    ->action(function (Model $record): void {
        try {
            $record->process();

            Notification::make()
                ->title('Processed successfully')
                ->success()
                ->send();
        } catch (\Exception $e) {
            Notification::make()
                ->title('Processing failed')
                ->body($e->getMessage())
                ->danger()
                ->send();
        }
    }),
```
