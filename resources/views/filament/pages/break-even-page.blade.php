<x-filament-panels::page>
    <x-filament::section>
        {{ $this->form }}

        <div class="mt-4">
            <x-filament::button wire:click="calculate" color="primary">
                Calcular Ponto de Equilíbrio
            </x-filament::button>
        </div>
    </x-filament::section>

    @if ($errorMessage)
        <x-filament::section>
            <div class="flex items-center gap-2 text-danger-600">
                <x-heroicon-o-exclamation-triangle class="h-5 w-5" />
                <p class="text-sm font-medium">{{ $errorMessage }}</p>
            </div>
        </x-filament::section>
    @endif

    @if ($result)
        <x-filament::section :heading="$result['service_name'] . ' — ' . $result['margin_name']">
            @if (!$result['is_viable'])
                <div class="mb-4 flex items-center gap-2 rounded-lg bg-warning-50 p-3 text-warning-700 dark:bg-warning-950 dark:text-warning-400">
                    <x-heroicon-o-exclamation-triangle class="h-5 w-5 shrink-0" />
                    <p class="text-sm">Atenção: o ponto de equilíbrio calculado pode ser inviável. Revise despesas fixas e preço de venda.</p>
                </div>
            @endif

            <dl class="divide-y divide-gray-200 dark:divide-white/10">
                <div class="flex justify-between py-2">
                    <dt class="text-sm text-gray-500">Preço de Venda</dt>
                    <dd class="text-sm font-medium text-gray-900 dark:text-white">R$ {{ $result['sale_price'] }}</dd>
                </div>
                <div class="flex justify-between py-2">
                    <dt class="text-sm text-gray-500">Custo Variável por Unidade</dt>
                    <dd class="text-sm font-medium text-gray-900 dark:text-white">R$ {{ $result['variable_cost_per_unit'] }}</dd>
                </div>
                <div class="flex justify-between py-2">
                    <dt class="text-sm text-gray-500">Margem de Contribuição</dt>
                    <dd class="text-sm font-medium text-gray-900 dark:text-white">R$ {{ $result['contribution_margin'] }}</dd>
                </div>
                <div class="flex justify-between py-2">
                    <dt class="text-sm text-gray-500">Total de Despesas Fixas</dt>
                    <dd class="text-sm font-medium text-gray-900 dark:text-white">R$ {{ $result['total_fixed'] }}</dd>
                </div>
                <div class="flex justify-between py-3 font-bold">
                    <dt class="text-base text-gray-900 dark:text-white">Ponto de Equilíbrio</dt>
                    <dd class="text-base {{ $result['is_viable'] ? 'text-success-600' : 'text-danger-600' }}">
                        {{ $result['break_even_units'] }} serviços/mês
                    </dd>
                </div>
            </dl>
        </x-filament::section>
    @endif
</x-filament-panels::page>
