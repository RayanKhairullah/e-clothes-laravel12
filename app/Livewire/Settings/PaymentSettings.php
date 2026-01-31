<?php

namespace App\Livewire\Settings;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Artisan;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Attributes\Layout;
use Livewire\Component;

class PaymentSettings extends Component
{
    use LivewireAlert;

    public string $midtrans_environment = '';
    public string $midtrans_merchant_id = '';
    public string $midtrans_client_key = '';
    public string $midtrans_server_key = '';

    public function mount(): void
    {
        $this->midtrans_environment = config('midtrans.environment', 'sandbox');
        $this->midtrans_merchant_id = config('midtrans.merchant_id', '');
        $this->midtrans_client_key = config('midtrans.client_key', '');
        $this->midtrans_server_key = config('midtrans.server_key', '');
    }

    public function save(): void
    {
        $this->validate([
            'midtrans_environment' => 'required|in:sandbox,production',
            'midtrans_merchant_id' => 'required|string',
            'midtrans_client_key' => 'required|string',
            'midtrans_server_key' => 'required|string',
        ]);

        // Update .env file
        $this->updateEnvFile([
            'MIDTRANS_ENVIRONMENT' => $this->midtrans_environment,
            'MIDTRANS_MERCHANT_ID' => $this->midtrans_merchant_id,
            'MIDTRANS_CLIENT_KEY' => $this->midtrans_client_key,
            'MIDTRANS_SERVER_KEY' => $this->midtrans_server_key,
        ]);

        // Clear config cache
        Artisan::call('config:clear');

        $this->alert('success', 'Payment settings updated successfully!');
    }

    protected function updateEnvFile(array $data): void
    {
        $envFile = base_path('.env');
        $envContent = file_get_contents($envFile);

        foreach ($data as $key => $value) {
            $pattern = "/^{$key}=.*/m";
            $replacement = "{$key}={$value}";

            if (preg_match($pattern, $envContent)) {
                $envContent = preg_replace($pattern, $replacement, $envContent);
            } else {
                $envContent .= "\n{$replacement}";
            }
        }

        file_put_contents($envFile, $envContent);
    }

    #[Layout('components.layouts.app')]
    public function render(): View
    {
        return view('livewire.settings.payment-settings');
    }
}
