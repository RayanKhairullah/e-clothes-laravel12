<div>
    <x-settings.layout>
        <x-slot name="heading">
            <x-page-heading>
                {{ __('Payment Settings') }}
            </x-page-heading>
        </x-slot>

        <flux:card class="space-y-6">
            <div>
                <flux:heading size="lg">Midtrans Payment Gateway</flux:heading>
                <flux:subheading>Configure your Midtrans payment gateway settings</flux:subheading>
            </div>

            <flux:separator />

            <form wire:submit="save" class="space-y-6">
                <!-- Environment -->
                <flux:field>
                    <flux:label>Environment</flux:label>
                    <flux:select wire:model="midtrans_environment" required>
                        <option value="sandbox">Sandbox (Testing)</option>
                        <option value="production">Production (Live)</option>
                    </flux:select>
                    <flux:error name="midtrans_environment" />
                    <flux:description>
                        Use Sandbox for testing and Production for live transactions
                    </flux:description>
                </flux:field>

                <!-- Merchant ID -->
                <flux:field>
                    <flux:label>Merchant ID</flux:label>
                    <flux:input wire:model="midtrans_merchant_id" type="text" required />
                    <flux:error name="midtrans_merchant_id" />
                    <flux:description>
                        Your Midtrans Merchant ID
                    </flux:description>
                </flux:field>

                <!-- Client Key -->
                <flux:field>
                    <flux:label>Client Key</flux:label>
                    <flux:input wire:model="midtrans_client_key" type="text" required />
                    <flux:error name="midtrans_client_key" />
                    <flux:description>
                        Your Midtrans Client Key (used for frontend)
                    </flux:description>
                </flux:field>

                <!-- Server Key -->
                <flux:field>
                    <flux:label>Server Key</flux:label>
                    <flux:input wire:model="midtrans_server_key" type="password" required />
                    <flux:error name="midtrans_server_key" />
                    <flux:description>
                        Your Midtrans Server Key (keep this secret!)
                    </flux:description>
                </flux:field>

                <flux:separator />

                <div class="flex gap-2">
                    <flux:button type="submit" variant="primary">
                        Save Settings
                    </flux:button>
                </div>
            </form>

            <flux:separator />

            <div class="rounded-lg bg-blue-50 p-4 dark:bg-blue-900/20">
                <h4 class="mb-2 font-semibold text-blue-900 dark:text-blue-100">How to get Midtrans credentials:</h4>
                <ol class="list-decimal space-y-1 pl-5 text-sm text-blue-800 dark:text-blue-200">
                    <li>Go to <a href="https://dashboard.midtrans.com" target="_blank" class="underline">Midtrans Dashboard</a></li>
                    <li>Login or create an account</li>
                    <li>Go to Settings → Access Keys</li>
                    <li>Copy your Merchant ID, Client Key, and Server Key</li>
                    <li>For testing, use Sandbox keys. For live transactions, use Production keys</li>
                </ol>
            </div>
        </flux:card>
    </x-settings.layout>
</div>
