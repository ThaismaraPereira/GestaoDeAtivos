{{-- Aplica o tema antes de pintar a página (sem piscar branco). "sistema" segue o SO. --}}
<script>
    (function () {
        var escolha = localStorage.getItem('tema') || 'sistema';
        var escuro = escolha === 'escuro' || (escolha === 'sistema' && window.matchMedia('(prefers-color-scheme: dark)').matches);
        document.documentElement.classList.toggle('dark', escuro);
        window.alternarTema = function () {
            var agoraEscuro = !document.documentElement.classList.contains('dark');
            document.documentElement.classList.toggle('dark', agoraEscuro);
            localStorage.setItem('tema', agoraEscuro ? 'escuro' : 'claro');
        };
        // Navegação do Livewire (wire:navigate) troca o <html>: reaplica.
        document.addEventListener('livewire:navigated', function () {
            var e = localStorage.getItem('tema') || 'sistema';
            document.documentElement.classList.toggle('dark', e === 'escuro' || (e === 'sistema' && window.matchMedia('(prefers-color-scheme: dark)').matches));
        });
    })();
</script>
