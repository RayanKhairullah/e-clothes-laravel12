<div>
    <x-page-heading>
        <x-slot name="title">Sales Reports</x-slot>
        <x-slot name="subtitle">Analyze your store's turnover and profit performance</x-slot>
        <x-slot name="buttons">
            <div class="flex gap-2">
                <flux:button wire:click="exportExcel" icon="table-cells" variant="ghost">Export Excel</flux:button>
                <flux:button wire:click="exportPdf" icon="document-text" variant="ghost">Export PDF</flux:button>
            </div>
        </x-slot>
    </x-page-heading>

    <div class="space-y-6">
        <!-- Filters -->
        <div class="rounded-lg border border-gray-200 bg-white p-6 dark:border-gray-700 dark:bg-gray-800">
            <div class="grid grid-cols-1 gap-4 md:grid-cols-4">
                <flux:select wire:model.live="period" label="Reports Period">
                    <option value="daily">Daily Breakdown</option>
                    <option value="monthly">Monthly Breakdown</option>
                    <option value="yearly">Yearly Breakdown</option>
                </flux:select>
                <flux:input wire:model.live="startDate" type="date" label="Start Date" />
                <flux:input wire:model.live="endDate" type="date" label="End Date" />
                <div class="flex items-end">
                    <flux:button wire:click="$refresh" class="w-full">Update Report</flux:button>
                </div>
            </div>
        </div>

        <!-- Summary Cards -->
        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
            <div class="rounded-lg border border-gray-200 bg-white p-6 dark:border-gray-700 dark:bg-gray-800">
                <p class="text-sm text-gray-600 dark:text-gray-400">Total Turnover</p>
                <p class="mt-2 text-2xl font-bold text-gray-900 dark:text-white">Rp {{ number_format($totalTurnover, 0, ',', '.') }}</p>
            </div>
            <div class="rounded-lg border border-gray-200 bg-white p-6 dark:border-gray-700 dark:bg-gray-800">
                <p class="text-sm text-gray-600 dark:text-gray-400">Total Profit</p>
                <p class="mt-2 text-2xl font-bold text-green-600 dark:text-green-400">Rp {{ number_format($totalProfit, 0, ',', '.') }}</p>
            </div>
            <div class="rounded-lg border border-gray-200 bg-white p-6 dark:border-gray-700 dark:bg-gray-800">
                <p class="text-sm text-gray-600 dark:text-gray-400">Total Orders</p>
                <p class="mt-2 text-2xl font-bold text-gray-900 dark:text-white">{{ number_format($totalOrders) }}</p>
            </div>
            <div class="rounded-lg border border-gray-200 bg-white p-6 dark:border-gray-700 dark:bg-gray-800">
                <p class="text-sm text-gray-600 dark:text-gray-400">Avg. Profit Margin</p>
                <p class="mt-2 text-2xl font-bold text-blue-600 dark:text-blue-400">
                    {{ $totalTurnover > 0 ? number_format(($totalProfit / $totalTurnover) * 100, 1) : 0 }}%
                </p>
            </div>
        </div>

        <!-- Details Table -->
        <div class="overflow-hidden rounded-lg border border-gray-200 bg-white dark:border-gray-700 dark:bg-gray-800">
            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                <thead class="bg-gray-50 dark:bg-gray-900">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Period</th>
                        <th class="px-6 py-3 text-center text-xs font-medium uppercase tracking-wider text-gray-500">Orders</th>
                        <th class="px-6 py-3 text-right text-xs font-medium uppercase tracking-wider text-gray-500">Turnover</th>
                        <th class="px-6 py-3 text-right text-xs font-medium uppercase tracking-wider text-gray-500">Gross Profit</th>
                        <th class="px-6 py-3 text-right text-xs font-medium uppercase tracking-wider text-gray-500">Margin</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 bg-white dark:divide-gray-700 dark:bg-gray-800">
                    @forelse($reportData as $row)
                        <tr>
                            <td class="whitespace-nowrap px-6 py-4 text-sm font-medium text-gray-900 dark:text-white">
                                {{ $row['label'] }}
                            </td>
                            <td class="whitespace-nowrap px-6 py-4 text-center text-sm text-gray-500">
                                {{ number_format($row['order_count']) }}
                            </td>
                            <td class="whitespace-nowrap px-6 py-4 text-right text-sm text-gray-900 dark:text-white">
                                Rp {{ number_format($row['turnover'], 0, ',', '.') }}
                            </td>
                            <td class="whitespace-nowrap px-6 py-4 text-right text-sm font-medium text-green-600 dark:text-green-400">
                                Rp {{ number_format($row['profit'], 0, ',', '.') }}
                            </td>
                            <td class="whitespace-nowrap px-6 py-4 text-right text-sm text-gray-500">
                                {{ $row['turnover'] > 0 ? number_format(($row['profit'] / $row['turnover']) * 100, 1) : 0 }}%
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-4 text-center text-gray-500">No data available for the selected period.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
