document.addEventListener("DOMContentLoaded", () => {
    const tbody = document.getElementById("pas-tbody");
    const form = document.getElementById("pas-crud-form");
    const modalOverlay = document.getElementById("pas-crud-modal-overlay");
    const modalTitle = document.getElementById("pas-modal-title");
    const notification = document.getElementById("pas-notification");

    const actionInput = document.getElementById("pas-action");
    const idInput = document.getElementById("pas-id");
    const izejvielaInput = document.getElementById("pas-raw-id");
    const izejvielaSearch = document.getElementById("pas-raw-search");
    const daudzumsInput = document.getElementById("pas-daudzums");
    const pasutitajsInput = document.getElementById("pas-pasutitajs");
    const statussInput = document.getElementById("pas-statuss");
    const izveidotsSpan = document.getElementById("pas-izveidots-laiks");
    const redigetsSpan = document.getElementById("pas-redigets-laiks");

    function showNotification(message, success = true) {
    const el = document.getElementById('pas-notification');
    if (!el) return;

    el.textContent = message;
    el.classList.remove('pas-veiksme', 'pas-kluda');
    el.classList.add(success ? 'pas-veiksme' : 'pas-kluda', 'pas-active');

    setTimeout(() => {
        el.classList.remove('pas-active');

        setTimeout(() => {
            el.textContent = '';
        }, 500); 
    }, 3000);
}

    window.openModal = async (mode, id = null) => {
        actionInput.value = mode;
        modalTitle.textContent = mode === 'add' ? "Pievienot jaunu pasūtījumu" : "Rediģēt pasūtījumu";
        idInput.value = '';
        izejvielaInput.value = '';
        daudzumsInput.value = '';
        pasutitajsInput.value = '';
        statussInput.value = 'jauns';
        izveidotsSpan.textContent = '';
        redigetsSpan.textContent = '';
        izveidotsSpan.parentElement.classList.add('hidden');

        if (mode === 'edit' && id) {
            try {
                const res = await fetch(`api/pasutijumi-api.php?action=get&id=${id}`);
                const data = await res.json();
                if (data.success) {
                    idInput.value = data.data.id;
                    izejvielaInput.value = data.data.izejviela_id;
                    daudzumsInput.value = data.data.daudzums;
                    pasutitajsInput.value = data.data.pasutitajs;
                    statussInput.value = data.data.statuss;
                    izveidotsSpan.textContent = data.data.izveidots;
                    redigetsSpan.textContent = data.data.redigets;
                    izveidotsSpan.parentElement.classList.remove('hidden');
                } else {
                    showNotification(data.message || 'Kļūda ielādējot datus', false);
                }
            } catch (err) {
                showNotification('Kļūda: ' + err, false);
            }
        }

        modalOverlay.style.display = 'flex';
    };

    window.closeModal = () => {
        modalOverlay.style.display = 'none';
    };

    async function fetchPasutijumi() {
        tbody.innerHTML = `<tr><td colspan="6">Ielādē…</td></tr>`;
        try {
            const res = await fetch('api/pasutijumi-api.php?action=list');
            const data = await res.json();
            if (data.success) {
                tbody.innerHTML = '';
                data.data.forEach(item => {
                    const tr = document.createElement('tr');
                    tr.innerHTML = `
                        <td>${item.id}</td>
                        <td>${item.izejviela_nosaukums || ''}</td>
                        <td>${item.daudzums}</td>
                        <td>${item.pasutitajs}</td>
                        <td>${item.statuss}</td>
                        <td>
                            <i class="fa-solid fa-edit darbibas-ikona pas-labot-ikona" onclick="openModal('edit', ${item.id})"></i>
                            <i class="fa-solid fa-trash darbibas-ikona pas-dzest-ikona" onclick="deleteRecord(${item.id})"></i>
                        </td>
                    `;
                    tbody.appendChild(tr);
                });
            } else {
                showNotification(data.message, false);
            }
        } catch (err) {
            showNotification('Kļūda: ' + err, false);
        }
    }

    window.deleteRecord = async (id) => {
        if (!confirm("Vai tiešām dzēst šo pasūtījumu?")) return;
        try {
            const formData = new FormData();
            formData.append('action', 'delete');
            formData.append('id', id);
            const res = await fetch('api/pasutijumi-api.php', { method: 'POST', body: formData });
            const data = await res.json();
            showNotification(data.message, data.success);
            if (data.success) fetchPasutijumi();
        } catch (err) {
            showNotification('Kļūda: ' + err, false);
        }
    };

    izejvielaSearch.addEventListener('input', () => {
        const filter = izejvielaSearch.value.toLowerCase();
        Array.from(izejvielaInput.options).forEach(opt => {
            opt.style.display = opt.text.toLowerCase().includes(filter) ? '' : 'none';
        });
    });

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        try {
            const formData = new FormData(form);
            const res = await fetch('api/pasutijumi-api.php', { method: 'POST', body: formData });
            const data = await res.json();
            showNotification(data.message, data.success);
            if (data.success) {
                closeModal();
                fetchPasutijumi();
            }
        } catch (err) {
            showNotification('Kļūda: ' + err, false);
        }
    });

    fetchPasutijumi();
});
