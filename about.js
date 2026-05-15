 <script>
        const modal = document.getElementById('loginModal'), openBtn = document.getElementById('openLoginModalBtn'), closeBtn = document.querySelector('.close-modal');
        openBtn?.addEventListener('click', (e) => { e.preventDefault(); modal.style.display = 'flex'; });
        closeBtn?.addEventListener('click', () => { modal.style.display = 'none'; });
        window.addEventListener('click', (e) => { if(e.target === modal) modal.style.display = 'none'; });
        document.getElementById('loginFormModal')?.addEventListener('submit', (e) => { e.preventDefault(); alert('Login demo'); modal.style.display = 'none'; });
    </script>