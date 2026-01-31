<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />

<title>
    @if(!empty($title))
        {{ $title }} | {{ config('app.name') }}
    @else
        {{ config('app.name') }}
    @endif
</title>

<link rel="preconnect" href="https://fonts.bunny.net">
<link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

@vite(['resources/css/app.css', 'resources/js/app.js'])

<script>
    // Enforce light mode as default for Flux UI
    function applyTheme() {
        let appearance = localStorage.getItem('flux.appearance');
        if (!appearance || appearance === 'system') {
            appearance = 'light';
            localStorage.setItem('flux.appearance', 'light');
        }
        
        if (appearance === 'dark') {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    }

    // Run immediately
    applyTheme();

    // Re-apply after every Livewire navigation with a small delay to override other scripts
    document.addEventListener('livewire:navigated', () => {
        applyTheme();
        setTimeout(applyTheme, 50);
    });

    // Clear legacy theme key
    localStorage.removeItem('theme');
</script>

@fluxAppearance

<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<x-livewire-alert::scripts />
