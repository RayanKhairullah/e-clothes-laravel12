<?php

namespace App\Livewire\Settings;

use Illuminate\Contracts\View\View;
use Livewire\Component;

class Locale extends Component
{
    public string $locale = '';

    public function mount(): void
    {
        $this->locale = auth()->user()->locale;
    }

    public function updateLocale(): void
    {
        $this->validate([
            'locale' => 'required|string|in:en,id',
        ]);

        auth()->user()->update([
            'locale' => $this->locale,
        ]);

        $this->dispatch('locale-updated', name: auth()->user()->name);
    }

    public function render(): View
    {
        $layout = auth()->user()->can('access dashboard')
            ? 'components.layouts.admin'
            : 'components.layouts.app';

        return view('livewire.settings.locale', [
            'locales' => [
                'en' => 'English',
                'id' => 'Indonesia',
            ],
        ])->layout($layout);
    }
}
