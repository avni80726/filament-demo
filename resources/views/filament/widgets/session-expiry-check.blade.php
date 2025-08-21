<x-filament-widgets::widget>
    <x-filament::section>
        {{-- Widget content --}}
        <script>
// Check every 30 seconds
setInterval(() => {
    fetch('{{ route('filament.admin.session.check') }}', {
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json'
        }
    })
    .then(response => {
        if (response.status === 401) {
            window.location.href = '{{ route('filament.admin.login') }}?expired=1';
        }
    })
    .catch(console.error);
}, 30000);

// Force redirect after session lifetime (fallback)
setTimeout(() => {
    window.location.href = '{{ route('filament.admin.login') }}?expired=1';
}, {{ $this->sessionLifetime * 1000 }});
</script>
    </x-filament::section>
</x-filament-widgets::widget>
