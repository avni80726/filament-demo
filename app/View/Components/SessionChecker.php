<?php

namespace App\View\Components;

use Illuminate\View\Component;

class SessionChecker extends Component
{
    public function render()
    {
        return <<<'BLADE'
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                 Check every 30 seconds (adjust as needed)
                setInterval(function() {
                    fetch('/check-session')
                        .then(response => {
                            if (!response.ok) throw new Error('Network error');
                            return response.json();
                        })
                        .then(data => {
                            if (data.expired) {
                                window.location.href = "{{ route('filament.admin.login') }}";
                            }
                        })
                        .catch(error => console.error('Session check failed:', error));
                }, 30000); // 30 seconds
            });
        </script>
        BLADE;
    }
}