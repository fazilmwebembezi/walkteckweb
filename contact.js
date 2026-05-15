  <script>
        document.getElementById('contactForm')?.addEventListener('submit', (e) => {
            e.preventDefault();
            const feedback = document.getElementById('formFeedback');
            feedback.style.color = "#2c7a47";
            feedback.innerHTML = "✅ Message sent! A technician will contact you shortly.";
            e.target.reset();
            setTimeout(() => feedback.innerHTML = "", 4000);
        });
        const modal = document.getElementById('loginModal'), openBtn = document.getElementById('openLoginModalBtn'), closeBtn = document.querySelector('.close-modal');
        openBtn?.addEventListener('click', (e) => { e.preventDefault(); modal.style.display = 'flex'; });
        closeBtn?.addEventListener('click', () => { modal.style.display = 'none'; });
        window.addEventListener('click', (e) => { if(e.target === modal) modal.style.display = 'none'; });
        document.getElementById('loginFormModal')?.addEventListener('submit', (e) => { e.preventDefault(); alert('Demo login'); modal.style.display = 'none'; });
    </script>