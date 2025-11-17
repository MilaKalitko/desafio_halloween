const votarButtons = document.querySelectorAll(".votar");

votarButtons.forEach((button) => {
    button.addEventListener("click", async () => {
        const id = button.getAttribute('data-id');
        if (!id) return;
        button.disabled = true;
        try {
            const form = new FormData();
            form.append('disfraz_id', id);
            const res = await fetch('votar.php', {
                method: 'POST',
                body: form,
            });
            const data = await res.json();
            if (data.ok) {
                const span = document.getElementById('votos-' + id);
                if (span) span.textContent = data.votos;
                alert('Gracias por tu voto!');
            } else {
                alert(data.msg || 'Error al votar');
            }
        } catch (e) {
            alert('Error de conexión');
        } finally {
            button.disabled = false;
        }
    });
});

