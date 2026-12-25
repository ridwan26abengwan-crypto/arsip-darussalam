<!-- Efek loading saat membuka menu -->
<style>
    #menu-loading {
        position: fixed;
        inset: 0;
        z-index: 100;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(251, 248, 241, 0.65);
        backdrop-filter: blur(3px);
        opacity: 0;
        visibility: hidden;
        transition: opacity 0.2s ease, visibility 0.2s;
    }

    #menu-loading.show {
        opacity: 1;
        visibility: visible;
    }

    #menu-loading .bar {
        position: absolute;
        top: 0;
        left: 0;
        height: 4px;
        width: 0;
        background: linear-gradient(90deg, #0B4D2B, #D4AF37, #F0D382);
    }

    #menu-loading.show .bar {
        animation: menuBar 8s cubic-bezier(0.1, 0.7, 0.1, 1) forwards;
    }

    #menu-loading .box {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 12px;
        padding: 22px 34px;
        border-radius: 18px;
        background: #fff;
        border: 1px solid rgba(212, 175, 55, 0.4);
        box-shadow: 0 12px 32px rgba(11, 77, 43, 0.16);
        color: #0B4D2B;
        font-size: 13px;
        font-weight: 700;
    }

    #menu-loading .spinner {
        width: 42px;
        height: 42px;
        border-radius: 50%;
        border: 4px solid rgba(11, 77, 43, 0.12);
        border-top-color: #0B4D2B;
        border-right-color: #D4AF37;
        animation: menuSpin 0.8s linear infinite;
    }

    @keyframes menuSpin { to { transform: rotate(360deg); } }
    @keyframes menuBar { from { width: 0; } to { width: 92%; } }

    @media print { #menu-loading { display: none; } }
</style>

<div id="menu-loading" role="status" aria-live="polite">
    <div class="bar"></div>
    <div class="box">
        <div class="spinner"></div>
        <span>Memuat...</span>
    </div>
</div>

<script>
    (function () {
        const loading = document.getElementById('menu-loading');

        document.addEventListener('click', function (e) {
            const link = e.target.closest('aside a[href]');
            // Lewati klik yang membuka tab baru
            if (!link || e.defaultPrevented || e.button !== 0 || e.ctrlKey || e.metaKey || e.shiftKey || e.altKey || link.target === '_blank') return;
            loading.classList.add('show');
        });

        // Sembunyikan lagi saat kembali lewat tombol Back browser
        window.addEventListener('pageshow', () => loading.classList.remove('show'));
    })();
</script>
