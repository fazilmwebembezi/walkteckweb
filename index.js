 <script>
        const modal = document.getElementById('loginModal');
        const openBtn = document.getElementById('openLoginModalBtn');
        const closeBtn = document.querySelector('.close-modal');
        openBtn.addEventListener('click', (e) => { e.preventDefault(); modal.style.display = 'flex'; });
        closeBtn.addEventListener('click', () => { modal.style.display = 'none'; });
        window.addEventListener('click', (e) => { if(e.target === modal) modal.style.display = 'none'; });
        document.getElementById('loginFormModal').addEventListener('submit', (e) => {
            e.preventDefault();
            alert('Login successful (Demo Mode)');
            modal.style.display = 'none';
        });
    </script>