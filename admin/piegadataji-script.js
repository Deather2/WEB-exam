document.addEventListener('DOMContentLoaded', () => {
    const crudModalOverlay = document.getElementById('pieg-crud-modal-overlay');
    const crudForm = document.getElementById('pieg-crud-form');
    const modalTitle = document.getElementById('pieg-modal-title');
    const actionInput = document.getElementById('pieg-action');
    const idInput = document.getElementById('pieg-id');

    const nosaukumsInput = document.getElementById('pieg-nosaukums');
    const kontaktaPersonaInput = document.getElementById('pieg-kontakta_persona');
    const talrunisInput = document.getElementById('pieg-talrunis');
    const epastsInput = document.getElementById('pieg-epasts');
    const adreseInput = document.getElementById('pieg-adrese');

    const izveidotsLaiks = document.getElementById('pieg-izveidots-laiks');
    const redigetsLaiks = document.getElementById('pieg-redigets-laiks');

    let originalData = {};

    async function loadPiegadataji() {
        const tbody = document.getElementById('pieg-tbody');
        if (!tbody) return;
        tbody.innerHTML = '<tr><td colspan="7">Ielādē…</td></tr>';

        try {
            const res = await fetch('api/piegadataji-api.php?action=list');
            const data = await res.json();

            if (data.success && Array.isArray(data.data)) {
                tbody.innerHTML = '';
                if (data.data.length === 0) {
                    tbody.innerHTML = '<tr><td colspan="7">Nav ierakstu</td></tr>';
                    return;
                }

                data.data.forEach(item => {
                    const tr = document.createElement('tr');
                    tr.innerHTML = `
                        <td>${item.id}</td>
                        <td>${item.nosaukums}</td>
                        <td>${item.kontakta_persona || ''}</td>
                        <td>${item.talrunis || ''}</td>
                        <td>${item.epasts || ''}</td>
                        <td>${item.adrese || ''}</td>
                        <td>
                            <i class="fa-solid fa-edit darbibas-ikona pieg-labot-ikona" onclick="piegOpenModal('edit', ${item.id})"></i>
                            <i class="fa-solid fa-trash darbibas-ikona pieg-dzest-ikona" onclick="piegDeleteRecord(${item.id})"></i>
                        </td>
                    `;
                    tbody.appendChild(tr);
                });
            } else {
                tbody.innerHTML = '<tr><td colspan="7">Kļūda ielādējot datus</td></tr>';
            }
        } catch (err) {
            tbody.innerHTML = `<tr><td colspan="7">Kļūda: ${err}</td></tr>`;
        }
    }

    window.piegOpenModal = async (type, id = null) => {
        if (!crudModalOverlay) return;
        actionInput.value = type;
        modalTitle.textContent = type === 'add' ? 'Pievienot jaunu piegādātāju' : 'Rediģēt piegādātāju';
        piegResetForm();

        if (type === 'edit' && id) {
            try {
                const res = await fetch(`api/piegadataji-api.php?action=get&id=${id}`);
                const data = await res.json();
                if (data.success) {
                    idInput.value = data.data.id;
                    nosaukumsInput.value = data.data.nosaukums || '';
                    kontaktaPersonaInput.value = data.data.kontakta_persona || '';
                    talrunisInput.value = data.data.talrunis || '';
                    epastsInput.value = data.data.epasts || '';
                    adreseInput.value = data.data.adrese || '';

                    izveidotsLaiks.textContent = data.data.izveidots || '';
                    redigetsLaiks.textContent = data.data.redigets || '';
                    izveidotsLaiks.parentElement.classList.remove('hidden');
                    redigetsLaiks.parentElement.classList.remove('hidden');

                    originalData = {
                        nosaukums: nosaukumsInput.value,
                        kontakta_persona: kontaktaPersonaInput.value,
                        talrunis: talrunisInput.value,
                        epasts: epastsInput.value,
                        adrese: adreseInput.value
                    };
                } else {
                    piegShowNotification(data.message || 'Kļūda ielādējot datus', false);
                }
            } catch (err) {
                piegShowNotification('Kļūda: ' + err, false);
            }
        } else {
            izveidotsLaiks.textContent = '';
            redigetsLaiks.textContent = '';
            izveidotsLaiks.parentElement.classList.add('hidden');
            redigetsLaiks.parentElement.classList.add('hidden');
            originalData = {};
        }

        crudModalOverlay.classList.add('active');
    };

    window.piegCloseModal = () => {
        if (!crudModalOverlay) return;
        crudModalOverlay.classList.remove('active');
        piegResetForm();
    };

    window.piegDeleteRecord = async (id) => {
        if (!confirm('Vai tiešām vēlaties dzēst šo ierakstu?')) return;
        const formData = new FormData();
        formData.append('action', 'delete');
        formData.append('id', id);

        try {
            const res = await fetch('api/piegadataji-api.php', { method: 'POST', body: formData });
            const data = await res.json();
            piegShowNotification(data.message, data.success);
            if (data.success) await loadPiegadataji();
        } catch (err) {
            piegShowNotification('Kļūda: ' + err, false);
        }
    };

    if (crudForm) {
        crudForm.addEventListener('submit', async (e) => {
            e.preventDefault();

            if (actionInput.value === 'edit') {
                const isChanged = 
                    nosaukumsInput.value !== originalData.nosaukums ||
                    kontaktaPersonaInput.value !== originalData.kontakta_persona ||
                    talrunisInput.value !== originalData.talrunis ||
                    epastsInput.value !== originalData.epasts ||
                    adreseInput.value !== originalData.adrese;

                if (!isChanged) {
                    piegShowNotification('Nav izmaiņu, lai saglabātu', false);
                    return;
                }
            }

            const formData = new FormData(crudForm);

            try {
                const res = await fetch('api/piegadataji-api.php', { method: 'POST', body: formData });
                const data = await res.json();
                piegShowNotification(data.message, data.success);
                if (data.success) {
                    piegCloseModal();
                    await loadPiegadataji();
                }
            } catch (err) {
                piegShowNotification('Kļūda: ' + err, false);
            }
        });
    }

    function piegResetForm() {
        if (idInput) idInput.value = '';
        if (nosaukumsInput) nosaukumsInput.value = '';
        if (kontaktaPersonaInput) kontaktaPersonaInput.value = '';
        if (talrunisInput) talrunisInput.value = '';
        if (epastsInput) epastsInput.value = '';
        if (adreseInput) adreseInput.value = '';
    }

    function piegShowNotification(message, success = true) {
    const el = document.getElementById('pieg-notification');
    if (!el) return;

    el.textContent = message;
    el.classList.remove('veiksme', 'kluda');
    el.classList.add(success ? 'veiksme' : 'kluda', 'active');

    setTimeout(() => {
        el.classList.remove('active');

        setTimeout(() => {
            el.textContent = '';
        }, 500); 
    }, 3000);
}

    loadPiegadataji();
});
