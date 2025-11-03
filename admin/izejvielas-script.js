document.addEventListener('DOMContentLoaded', () => {
    const crudModalOverlay = document.getElementById('crud-modal-overlay');
    const crudForm = document.getElementById('crud-form');
    const modalTitle = document.getElementById('modal-title');
    const actionInput = document.getElementById('action');
    const idInput = document.getElementById('id');
    const nosaukumsInput = document.getElementById('nosaukums');
    const aprakstsInput = document.getElementById('apraksts');
    const daudzumsInput = document.getElementById('daudzums');
    const piegadatajaIdInput = document.getElementById('piegadataja_id');
    const piegadatajaMeklesanaInput = document.getElementById('piegadataja_meklesana');
    const attelsInput = document.getElementById('attels');
    const previewAttels = document.getElementById('preview-attels');

    if (attelsInput) {
        attelsInput.addEventListener('change', (e) => {
            if (e.target.files && e.target.files[0]) {
                const reader = new FileReader();
                reader.onload = (event) => {
                    previewAttels.src = event.target.result;
                    previewAttels.style.display = 'block';
                };
                reader.readAsDataURL(e.target.files[0]);
            } else {
                previewAttels.style.display = 'none';
                previewAttels.src = '';
            }
        });
    }

    if (piegadatajaMeklesanaInput && piegadatajaIdInput) {
        piegadatajaMeklesanaInput.addEventListener('input', (e) => {
            const searchTerm = e.target.value.toLowerCase();
            const options = piegadatajaIdInput.options;

            if (searchTerm && options[piegadatajaIdInput.selectedIndex].value !== '') {
                piegadatajaIdInput.value = '';
            }

            for (let i = 1; i < options.length; i++) {
                options[i].style.display = options[i].getAttribute('data-nosaukums')
                    .toLowerCase().includes(searchTerm) ? 'block' : 'none';
            }

            let matchCount = 0;
            let matchOption = null;
            for (let i = 1; i < options.length; i++) {
                if (options[i].style.display !== 'none') {
                    matchCount++;
                    matchOption = options[i];
                }
            }
            if (matchCount === 1 && searchTerm) {
                piegadatajaIdInput.value = matchOption.value;
                piegadatajaMeklesanaInput.value = matchOption.text;
            }
        });

        piegadatajaIdInput.addEventListener('change', (e) => {
            const selectedOption = piegadatajaIdInput.options[e.target.selectedIndex];
            piegadatajaMeklesanaInput.value = selectedOption && selectedOption.value !== '' ? selectedOption.text : '';
        });
    }

   window.openModal = async (type, id = null) => {
    if (!crudModalOverlay) return;
    actionInput.value = type;
    modalTitle.textContent = type === 'add' ? 'Pievienot jaunu izejvielu' : 'Rediģēt izejvielu';
    resetForm();

    const izveidotsLaiks = document.getElementById('izveidots-laiks');
    const redigetsLaiks = document.getElementById('redigets-laiks');

    if (type === 'edit' && id) {
        try {
            const res = await fetch(`api/izejvielas-api.php?action=get&id=${id}`);
            const data = await res.json();
            if (data.success) {
                idInput.value = data.data.id;
                nosaukumsInput.value = data.data.nosaukums;
                aprakstsInput.value = data.data.apraksts || '';
                daudzumsInput.value = data.data.daudzums;

                if (data.data.piegadataja_id && piegadatajaIdInput) {
                    piegadatajaIdInput.value = data.data.piegadataja_id;
                    const selectedOption = piegadatajaIdInput.options[piegadatajaIdInput.selectedIndex];
                    if (selectedOption) piegadatajaMeklesanaInput.value = selectedOption.text;
                }

                if (data.data.attels && previewAttels) {
                    previewAttels.src = `../${data.data.attels}`;
                    previewAttels.style.display = 'block';
                } else {
                    previewAttels.src = '';
                    previewAttels.style.display = 'none';
                }

                izveidotsLaiks.textContent = `${data.data.izveidots}`;
                redigetsLaiks.textContent = `${data.data.redigets}`;
                izveidotsLaiks.parentElement.classList.remove('hidden'); 
            } else {
                showNotification(data.message || 'Kļūda ielādējot datus', false);
            }
        } catch (err) {
            showNotification('Kļūda: ' + err, false);
        }
    } else {
        izveidotsLaiks.textContent = '';
        redigetsLaiks.textContent = '';
        izveidotsLaiks.parentElement.classList.add('hidden'); 
    }

    crudModalOverlay.classList.add('active');
};


    window.closeModal = () => {
        if (!crudModalOverlay) return;
        crudModalOverlay.classList.remove('active');
        resetForm();
    };

    window.deleteRecord = async (id) => {
        if (!confirm('Vai tiešām vēlaties dzēst šo ierakstu?')) return;

        const formData = new FormData();
        formData.append('action', 'delete');
        formData.append('id', id);

        try {
            const res = await fetch('api/izejvielas-api.php', { method: 'POST', body: formData });
            const data = await res.json();
            showNotification(data.message, data.success);
            if (data.success) await loadIzejvielas();
        } catch (err) {
            showNotification('Kļūda: ' + err, false);
        }
    };

    if (crudForm) {
        crudForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const formData = new FormData(crudForm);

            try {
                const res = await fetch('api/izejvielas-api.php', { method: 'POST', body: formData });
                const data = await res.json();
                showNotification(data.message, data.success);
                if (data.success) {
                    closeModal();
                    await loadIzejvielas();
                }
            } catch (err) {
                showNotification('Kļūda: ' + err, false);
            }
        });
    }

    function resetForm() {
        if (idInput) idInput.value = '';
        if (nosaukumsInput) nosaukumsInput.value = '';
        if (aprakstsInput) aprakstsInput.value = '';
        if (daudzumsInput) daudzumsInput.value = '';
        if (piegadatajaIdInput) {
            piegadatajaIdInput.value = '';
            const options = piegadatajaIdInput.options;
            for (let i = 1; i < options.length; i++) options[i].style.display = 'block';
        }
        if (piegadatajaMeklesanaInput) piegadatajaMeklesanaInput.value = '';
        if (attelsInput) attelsInput.value = '';
        if (previewAttels) {
            previewAttels.style.display = 'none';
            previewAttels.src = '';
        }
    }

    function showNotification(message, success = true) {
    const el = document.getElementById('notification');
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

    async function loadIzejvielas() {
        const tbody = document.getElementById('izejvielas-tbody');
        if (!tbody) return;

        tbody.innerHTML = '<tr><td colspan="7">Ielādē…</td></tr>';
        try {
            const res = await fetch('api/izejvielas-api.php?action=list');
            const data = await res.json();

            if (data.success && Array.isArray(data.data)) {
                if (data.data.length === 0) {
                    tbody.innerHTML = '<tr><td colspan="7">Nav ierakstu</td></tr>';
                    return;
                }

                tbody.innerHTML = '';
                data.data.forEach(item => {
                    const tr = document.createElement('tr');
                    tr.innerHTML = `
                        <td>${item.id}</td>
                        <td>${item.nosaukums}</td>
                        <td>${item.apraksts || ''}</td>
                        <td>${item.daudzums}</td>
                        <td>${item.piegadataja_nosaukums || ''}</td>
                        <td>${item.attels ? `<img src="../${item.attels}" width="50">` : ''}</td>
                        <td>
                            <i class="fa-solid fa-edit darbibas-ikona labot-ikona" onclick="openModal('edit', ${item.id})"></i>
                            <i class="fa-solid fa-trash darbibas-ikona dzest-ikona" onclick="deleteRecord(${item.id})"></i>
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

    loadIzejvielas();
});
