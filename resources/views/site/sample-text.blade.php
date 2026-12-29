{{-- Example wording with a copy button. Needs: $text. --}}
<div class="sample">
    <pre>{{ $text }}</pre>
    <button type="button" class="mini mini-free" data-salin>Salin teks</button>
</div>
@once
    @push('scripts')
        <script>
            document.addEventListener('click', async (event) => {
                const button = event.target.closest('[data-salin]');
                if (!button) return;
                const text = button.previousElementSibling;
                try {
                    await navigator.clipboard.writeText(text.textContent);
                    button.textContent = 'Tersalin';
                } catch {
                    getSelection().selectAllChildren(text);
                    button.textContent = 'Teks dipilih, tekan salin';
                }
                setTimeout(() => { button.textContent = 'Salin teks'; }, 2500);
            });
        </script>
    @endpush
@endonce
