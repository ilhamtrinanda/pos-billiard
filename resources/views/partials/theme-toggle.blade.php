{{-- resources/views/partials/theme-toggle.blade.php --}}
<button onclick="toggleTheme()" id="theme-toggle-btn" title="Toggle tema"
    style="
        width:36px; height:36px;
        border-radius:10px;
        border:1px solid var(--border-base);
        background:transparent;
        color:var(--text-secondary);
        cursor:pointer;
        display:flex;
        align-items:center;
        justify-content:center;
        transition:all .2s;
    "
    onmouseover="this.style.color='var(--text-primary)';this.style.borderColor='rgba(245,158,11,.4)'"
    onmouseout="this.style.color='var(--text-secondary)';this.style.borderColor='var(--border-base)'">
    {{-- Sun (light mode icon) --}}
    <svg id="icon-sun" style="width:16px;height:16px;display:none;" fill="none" stroke="currentColor"
        viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
            d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364-6.364l-.707.707M6.343 17.657l-.707.707M17.657 17.657l-.707-.707M6.343 6.343l-.707-.707M12 8a4 4 0 100 8 4 4 0 000-8z" />
    </svg>
    {{-- Moon (dark mode icon) --}}
    <svg id="icon-moon" style="width:16px;height:16px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
            d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
    </svg>
</button>

<script>
    // Init icon berdasarkan tema tersimpan
    (function() {
        const t = localStorage.getItem('pos-theme') || 'dark';
        if (t === 'light') {
            document.getElementById('icon-sun').style.display = 'block';
            document.getElementById('icon-moon').style.display = 'none';
        }
    })();

    function toggleTheme() {
        const isLight = document.documentElement.classList.toggle('light');
        localStorage.setItem('pos-theme', isLight ? 'light' : 'dark');
        document.getElementById('icon-sun').style.display = isLight ? 'block' : 'none';
        document.getElementById('icon-moon').style.display = isLight ? 'none' : 'block';
    }
</script>
