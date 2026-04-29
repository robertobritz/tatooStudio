<x-filament-panels::page>
    <x-filament::section>
        {{ $this->form }}
    </x-filament::section>

    @if (count($scenarios) > 0)
        <div class="grid gap-4 md:grid-cols-{{ count($scenarios) }}">
            @foreach ($scenarios as $scenario)
                <x-filament::section :heading="'Cenário ' . $scenario['scenario_number'] . ' — ' . $scenario['margin_name']">
                    <dl class="divide-y divide-gray-200 dark:divide-white/10">
                        <div class="flex justify-between py-2">
                            <dt class="text-sm text-gray-500">Materiais e Insumos</dt>
                            <dd class="text-sm font-medium text-gray-900 dark:text-white">R$ {{ $scenario['direct_material_cost'] }}</dd>
                        </div>
                        <div class="flex justify-between py-2">
                            <dt class="text-sm text-gray-500">Mão de Obra</dt>
                            <dd class="text-sm font-medium text-gray-900 dark:text-white">R$ {{ $scenario['direct_labor_cost'] }}</dd>
                        </div>
                        <div class="flex justify-between py-2">
                            <dt class="text-sm text-gray-500">Despesas Fixas ({{ $scenario['fixed_expense_pct'] }}%)</dt>
                            <dd class="text-sm font-medium text-gray-900 dark:text-white">R$ {{ $scenario['fixed_expense_value'] }}</dd>
                        </div>
                        <div class="flex justify-between py-2">
                            <dt class="text-sm text-gray-500">Taxas Variáveis ({{ $scenario['variable_taxes_pct'] }}%)</dt>
                            <dd class="text-sm font-medium text-gray-900 dark:text-white">R$ {{ $scenario['variable_taxes_value'] }}</dd>
                        </div>
                        <div class="flex justify-between py-2">
                            <dt class="text-sm text-gray-500">Lucro ({{ $scenario['profit_margin_pct'] }}%)</dt>
                            <dd class="text-sm font-medium text-gray-900 dark:text-white">R$ {{ $scenario['profit_margin_value'] }}</dd>
                        </div>
                        <div class="flex justify-between py-3 font-bold">
                            <dt class="text-base text-gray-900 dark:text-white">Preço de Venda</dt>
                            <dd class="text-base text-primary-600">R$ {{ $scenario['sale_price'] }}</dd>
                        </div>
                    </dl>
                    <p class="mt-2 text-xs text-gray-400">Calculado em: {{ $scenario['calculated_at'] }}</p>
                </x-filament::section>
            @endforeach
        </div>
    @elseif (!empty($data['service_id']))
        <x-filament::section>
            <p class="text-sm text-gray-500">Nenhum cenário calculado para este serviço. Edite o serviço e salve para recalcular.</p>
        </x-filament::section>
    @endif
</x-filament-panels::page>
