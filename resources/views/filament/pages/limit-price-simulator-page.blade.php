<x-filament-panels::page>
    <x-filament::section>
        <p class="mb-4 text-sm text-gray-500">
            Informe o preço-limite que deseja cobrar e veja o que precisaria mudar para atingi-lo
            (nova margem resultante, economia em despesas fixas, ou redução em taxas variáveis).
        </p>

        {{ $this->form }}

        <div class="mt-4">
            <x-filament::button wire:click="simulate" color="primary">
                Simular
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
        <x-filament::section heading="Resultado da Simulação">
            @if (!$result['is_achievable'])
                <div class="mb-4 flex items-center gap-2 rounded-lg bg-danger-50 p-3 text-danger-700 dark:bg-danger-950 dark:text-danger-400">
                    <x-heroicon-o-x-circle class="h-5 w-5 shrink-0" />
                    <p class="text-sm">O preço-limite é menor que o custo direto. Inviável sem redução de custos.</p>
                </div>
            @endif

            <dl class="divide-y divide-gray-200 dark:divide-white/10">
                <div class="flex justify-between py-2">
                    <dt class="text-sm text-gray-500">Preço-Limite Desejado</dt>
                    <dd class="text-sm font-medium text-gray-900 dark:text-white">R$ {{ $result['limit_price'] }}</dd>
                </div>
                <div class="flex justify-between py-2">
                    <dt class="text-sm text-gray-500">Custo Direto (materiais + mão de obra)</dt>
                    <dd class="text-sm font-medium text-gray-900 dark:text-white">R$ {{ $result['direct_cost'] }}</dd>
                </div>
                <div class="flex justify-between py-3">
                    <dt class="text-sm font-semibold text-gray-700 dark:text-gray-300">Nova Margem Resultante (mantendo demais fatores)</dt>
                    <dd class="text-sm font-bold {{ $result['is_achievable'] ? 'text-success-600' : 'text-danger-600' }}">
                        {{ $result['required_margin_pct'] }}%
                    </dd>
                </div>
                @if ((float) str_replace(['.', ','], ['', '.'], $result['savings_in_fixed_expenses']) > 0)
                    <div class="flex justify-between py-2">
                        <dt class="text-sm text-gray-500">Economia necessária em Despesas Fixas</dt>
                        <dd class="text-sm font-medium text-warning-600">R$ {{ $result['savings_in_fixed_expenses'] }}/mês</dd>
                    </div>
                @endif
                @if ((float) str_replace(['.', ','], ['', '.'], $result['reduction_in_variable_taxes_pct']) > 0)
                    <div class="flex justify-between py-2">
                        <dt class="text-sm text-gray-500">Redução necessária em Taxas Variáveis</dt>
                        <dd class="text-sm font-medium text-warning-600">{{ $result['reduction_in_variable_taxes_pct'] }}%</dd>
                    </div>
                @endif
            </dl>
        </x-filament::section>
    @endif
</x-filament-panels::page>
