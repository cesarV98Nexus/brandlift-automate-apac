let editingStudy = null;

async function openEditQuestionsModal(studyId) {
    if (window.currentDetailStudy && Number(window.currentDetailStudy.id) === Number(studyId)) {
        editingStudy = window.currentDetailStudy;
    } else {
        try {
            const res = await fetch(`/api/brandlift/history/${studyId}`);
            const data = await res.json();
            editingStudy = data.study;
        } catch (e) {
            console.error('Error loading study for edit:', e);
            return;
        }
    }
    if (!editingStudy || !editingStudy.questions) return;

    // Set theme
    const theme = editingStudy.theme_colors || 'dark';
    document.querySelector(`input[name="edit-theme"][value="${theme}"]`).checked = true;

    // Render questions
    renderEditQuestions();

    const modal = document.getElementById('edit-questions-modal');
    modal.classList.remove('hidden');

    // Set initial preview
    updateModalPreview();

    modal.style.opacity = '1';
    modal.style.pointerEvents = 'auto';
}

function closeEditQuestionsModal() {
    const modal = document.getElementById('edit-questions-modal');
    modal.style.opacity = '0';
    modal.style.pointerEvents = 'none';
    setTimeout(() => modal.classList.add('hidden'), 300);
}

    function renderEditQuestions() {
        const container = document.getElementById('edit-questions-container');
        container.innerHTML = '';

        editingStudy.questions.forEach((q, idx) => {
            const qHtml = `
                <div class="question-block" data-idx="${idx}" style="background: rgba(255,255,255,0.02); border: 1px solid rgba(255,255,255,0.05); padding: 15px; border-radius: 8px;">
                    <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
                        <label style="color: var(--text-primary); font-weight: 600; font-size: 14px;">${t('Pregunta :n', { n: idx + 1 })}</label>
                        ${idx > 0 ? `<button type="button" onclick="removeEditQuestion(${idx})" style="background: transparent; border: none; color: #f87171; cursor: pointer; font-size: 12px;">${t('Eliminar')}</button>` : ''}
                    </div>
                    <input type="text" class="form-input edit-q-text" value="${escapeHtml(q.question_text || q.question || '')}" placeholder="${t('Escribe la pregunta')}" style="width: 100%; margin-bottom: 15px;" oninput="updateModalPreview()" required>

                    <label style="color: var(--text-secondary); font-size: 12px; margin-bottom: 8px; display: block;">${t('Respuestas')}</label>
                    <div class="edit-answers-container" style="display: flex; flex-direction: column; gap: 8px;">
                        ${q.answers.map((ans, aIdx) => `
                            <div style="display: flex; gap: 10px; align-items: center;">
                                <span style="color: var(--text-secondary); font-size: 12px;">${aIdx + 1}.</span>
                                <input type="text" class="form-input edit-a-text" value="${escapeHtml(ans)}" style="width: 100%;" oninput="updateModalPreview()" required>
                            </div>
                        `).join('')}
                    </div>
                </div>
            `;
            container.insertAdjacentHTML('beforeend', qHtml);
        });
    }

    function updateModalPreview() {
        if (!editingStudy) return;

        const blocks = document.querySelectorAll('.question-block');
        const newQuestions = [];

        for (const block of blocks) {
            const qText = block.querySelector('.edit-q-text').value;
            const aTexts = Array.from(block.querySelectorAll('.edit-a-text')).map(i => i.value);
            newQuestions.push({ question: qText, answers: aTexts });
        }

        const theme = document.querySelector('input[name="edit-theme"]:checked').value;

        const html = generateCreativeHTML(
            newQuestions,
            editingStudy.creative_width || 300,
            editingStudy.creative_height || 250,
            '',
            editingStudy.campaign_name,
            editingStudy.market,
            '',
            'Ad_Exposed',
            '',
            theme
        );

        const iframe = document.getElementById('edit-modal-preview-iframe');
        if (iframe) {
            iframe.srcdoc = html;
            iframe.width = editingStudy.creative_width || 300;
            iframe.height = editingStudy.creative_height || 250;
        }
    }

function addQuestionToEditModal() {
    if (editingStudy.questions.length >= 4) {
        alert(t('Máximo 4 preguntas permitidas.'));
        return;
    }
    editingStudy.questions.push({
        question_text: "",
        answers: ["", ""]
    });
    renderEditQuestions();
    updateModalPreview();
}

function removeEditQuestion(idx) {
    editingStudy.questions.splice(idx, 1);
    renderEditQuestions();
    updateModalPreview();
}


async function saveEditedQuestions() {
    // Validate and gather new data
    const theme = document.querySelector('input[name="edit-theme"]:checked').value;
    const blocks = document.querySelectorAll('.question-block');
    const newQuestions = [];

    for (const block of blocks) {
        const qText = block.querySelector('.edit-q-text').value.trim();
        const aTexts = Array.from(block.querySelectorAll('.edit-a-text')).map(i => i.value.trim()).filter(v => v);

        if (!qText || aTexts.length < 2) {
            alert(t('Asegúrate de llenar todas las preguntas y al menos 2 respuestas por pregunta.'));
            return;
        }
        newQuestions.push({ question: qText, answers: aTexts });
    }

    if (!editingStudy.creatives || editingStudy.creatives.length === 0) {
        alert(t('Esta campaña no tiene creativos guardados para editar.'));
        return;
    }

    const btn = document.querySelector('#edit-questions-modal .btn-primary');
    const oldBtnText = btn.innerText;
    btn.innerText = t('Actualizando...');
    btn.disabled = true;

    // Generate new HTML for each creative
    const updatedCreatives = [];
    editingStudy.creatives.forEach(c => {
        // Extract groupName and tagType from existing HTML or variant_key if possible
        const oldHtml = c.creative_html || '';
        const groupMatch = oldHtml.match(/surveyData\['group'\]\s*=\s*"([^"]*)"/);
        const tagTypeMatch = oldHtml.match(/surveyData\['tagType'\]\s*=\s*"([^"]*)"/);
        let groupName = groupMatch ? groupMatch[1] : '';
        let tagType = tagTypeMatch ? tagTypeMatch[1] : '';

        if (!tagType && c.variant_key) {
            if (/control$/i.test(c.variant_key)) tagType = 'Control';
            else if (/ad_?exposed$/i.test(c.variant_key)) tagType = 'Ad_Exposed';
        }
        if (!tagType) tagType = 'Ad_Exposed';

        if (!groupName && c.variant_key) {
            const parts = String(c.variant_key).replace(/_(Ad_Exposed|Control)$/i, '').split('_');
            if (parts.length > 1) {
                groupName = parts.slice(1).join('_');
            }
        }

        // Assuming question_number is always 1 for the whole creative bundle (as generated initially)
        const newHtml = generateCreativeHTML(
            newQuestions,
            editingStudy.creative_width || 300,
            editingStudy.creative_height || 250,
            editingStudy.sheet_id || '',
            editingStudy.campaign_name,
            editingStudy.market,
            groupName,
            tagType,
            '',
            theme
        );

        updatedCreatives.push({
            question_number: c.question_number,
            variant_key: c.variant_key,
            html: newHtml
        });
    });

    try {
        const res = await fetch('/api/brandlift/update-creatives', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
            },
            body: JSON.stringify({
                study_id: editingStudy.id,
                creatives: updatedCreatives,
                questions: newQuestions.map(q => ({ text: q.question, answers: q.answers }))
            })
        });

        const data = await res.json();
        if (data.success) {
            alert(t('¡Preguntas actualizadas exitosamente en CM360 sin afectar tus tags!'));
            window.location.reload();
        } else {
            alert(t('Error al actualizar: :error', { error: JSON.stringify(data) }));
            btn.innerText = oldBtnText;
            btn.disabled = false;
        }
    } catch (e) {
        console.error(e);
        alert(t('Error de conexión'));
        btn.innerText = oldBtnText;
        btn.disabled = false;
    }
}
