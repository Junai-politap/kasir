<header class="pos-topbar">
    <a href="{{ url('kasir') }}" class="pos-brand" aria-label="Politap Mart Kasir">
        <span class="pos-brand-icon"><i class="icofont-shopping-cart"></i></span>
        <span class="pos-brand-copy">
            <strong>POLITAP MART</strong>
            <small>Sistem Kasir</small>
        </span>
    </a>

    <div class="pos-topbar-right">
        <div class="pos-clock-wrap">
            <span class="pos-open-indicator"></span>
            <span class="pos-clock-label">Waktu operasional</span>
            <time id="pos-clock">--:--:--</time>
        </div>
        <a href="{{ url('admin') }}" class="pos-admin-link">
            <i class="icofont-dashboard-web"></i>
            <span>Panel admin</span>
        </a>
    </div>
</header>

<script>
    (() => {
        const clock = document.getElementById('pos-clock');

        if (!clock) {
            return;
        }

        const updateClock = () => {
            clock.textContent = new Intl.DateTimeFormat('id-ID', {
                dateStyle: 'medium',
                timeStyle: 'medium'
            }).format(new Date());
        };

        updateClock();
        window.setInterval(updateClock, 1000);
    })();
</script>
