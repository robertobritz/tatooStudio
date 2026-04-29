<?php

namespace App\Filament\Pages;

use App\Models\CompanyConfig;
use Filament\Actions\Action;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class CompanyConfigPage extends Page implements HasForms
{
    use InteractsWithForms;

    protected string $view = 'filament.pages.company-config-page';

    protected static string|\UnitEnum|null $navigationGroup = 'Configurações';

    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    protected static ?string $navigationLabel = 'Configurações do Estúdio';

    protected static ?string $title = 'Configurações do Estúdio';

    public ?array $data = [];

    public function mount(): void
    {
        $config = CompanyConfig::singleton();
        $this->form->fill($config->toArray());
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('studio_name')
                    ->label('Nome do Estúdio')
                    ->maxLength(200)
                    ->nullable(),

                TextInput::make('estimated_monthly_revenue')
                    ->label('Faturamento Mensal Estimado (R$)')
                    ->required()
                    ->numeric()
                    ->minValue(0)
                    ->prefix('R$')
                    ->helperText('Base para o cálculo do percentual de rateio de despesas fixas.'),

                Actions::make([
                    Action::make('save')
                        ->label('Salvar Configurações')
                        ->action('save')
                        ->color('primary'),
                ]),
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        $config = CompanyConfig::singleton();
        $config->update($this->form->getState());

        Notification::make()
            ->title('Configurações salvas com sucesso!')
            ->success()
            ->send();
    }
}
