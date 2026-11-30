// ====================================================================
// BRANDLIFT WIZARD — Dynamic multi-step with auto-advance
// ====================================================================

const $ = (s) => document.querySelector(s);
const $$ = (s) => document.querySelectorAll(s);

function initAIStepper() {
    const footerActions = $('#ai-modal-footer-actions');
    if (footerActions) footerActions.style.display = 'none';

    setAIStep(1, 'active', t('Iniciando proceso de creación en la plataforma...'));
    setAIStep(2, 'pending');
    setAIStep(3, 'pending');
    setAIStep(4, 'pending');
    updateAIProgress(10);
    $('#full-loading-overlay').classList.add('active');
}

function updateAIProgress(percent) {
    const bar = $('#ai-stepper-bar-fill');
    const label = $('#ai-stepper-percent');
    if (bar) bar.style.width = Math.min(100, Math.max(0, percent)) + '%';
    if (label) label.innerText = Math.round(percent) + '%';
}

function setAIStep(stepNum, status, liveMsg = '') {
    const stepEl = $(`#ai-step-${stepNum}`);
    if (!stepEl) return;

    stepEl.classList.remove('pending', 'active', 'completed', 'error');
    stepEl.classList.add(status);

    const iconEl = stepEl.querySelector('.ai-step-icon');
    const badgeEl = stepEl.querySelector('.ai-step-status-badge');

    if (status === 'active') {
        if (iconEl) iconEl.innerHTML = `<div class="ai-spinner-sm"></div>`;
        if (badgeEl) { badgeEl.innerText = t('En curso'); badgeEl.className = 'ai-step-status-badge active'; }
    } else if (status === 'completed') {
        if (iconEl) iconEl.innerHTML = `<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"/></svg>`;
        if (badgeEl) { badgeEl.innerText = t('Completado'); badgeEl.className = 'ai-step-status-badge completed'; }
    } else if (status === 'error') {
        if (iconEl) iconEl.innerHTML = `<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>`;
        if (badgeEl) { badgeEl.innerText = t('Error'); badgeEl.className = 'ai-step-status-badge error'; }
    } else {
        if (iconEl) iconEl.innerHTML = `<span>${stepNum}</span>`;
        if (badgeEl) { badgeEl.innerText = t('Pendiente'); badgeEl.className = 'ai-step-status-badge pending'; }
    }

    if (liveMsg) {
        const msgEl = $('#ai-live-message');
        if (msgEl) {
            msgEl.style.opacity = '0';
            setTimeout(() => {
                msgEl.innerText = liveMsg;
                msgEl.style.opacity = '1';
            }, 150);
        }
    }
}

function addLoadingMessage(msg) {
    const msgEl = $('#ai-live-message');
    if (msgEl) {
        msgEl.innerText = msg;
    }
}



function openFormSendTagsModal() {
    const id = state.studyId;
    const campaignName = $('#bl-campaign-name-step1')?.value || 'BrandLift';
    $('#send-tags-campaign-title').textContent = campaignName;
    const cleanName = campaignName.replace(/[^A-Za-z0-9_\-]/g, '_');
    $('#send-tags-attachment-name').textContent = `Tags_BrandLift_${cleanName}.xls (${t('Formato Excel')})`;

    // Google Sheet box
    const sheetBox = $('#form-send-tags-sheet-box');
    const sheetLink = $('#form-send-tags-sheet-link');
    const sheetDesc = $('#form-send-tags-sheet-desc');
    const sheetId = state.sheetId || window.EDIT_STUDY_DATA?.sheet_id || ($('#bl-sheet-id')?.value?.trim() || '');
    const sheetUrl = window.EDIT_STUDY_DATA?.google_sheet_url || (sheetId ? `https://docs.google.com/spreadsheets/d/${sheetId}/edit` : '');

    if (sheetBox) {
        sheetBox.style.display = 'flex';
        if (sheetUrl) {
            sheetDesc.textContent = t('El enlace directo a la hoja de Google Sheets se incluirá automáticamente en el correo.');
            if (sheetLink) {
                sheetLink.href = sheetUrl;
                sheetLink.style.display = 'inline-block';
            }
        } else {
            sheetDesc.textContent = t('Nota: Este estudio aún no tiene vinculada una hoja de respuestas de Google Sheets.');
            if (sheetLink) {
                sheetLink.style.display = 'none';
            }
        }
    }

    // Reset views and controls
    const formView = $('#form-send-tags-form-view');
    const successView = $('#form-send-tags-success-view');
    const errorAlert = $('#form-send-tags-error-alert');

    if (formView) formView.style.display = 'block';
    if (successView) successView.style.display = 'none';
    if (errorAlert) errorAlert.style.display = 'none';

    const btn = $('#btn-submit-send-tags-form');
    if (btn) {
        btn.disabled = false;
        btn.style.opacity = '1';
        btn.style.cursor = 'pointer';
        btn.innerHTML = '<span translate="no" class="material-symbols-outlined notranslate" style="font-size: 16px;">send</span><span>' + t('Enviar tags') + '</span>';
    }

    const btnCancel = $('#btn-cancel-send-tags-form');
    if (btnCancel) {
        btnCancel.disabled = false;
        btnCancel.style.opacity = '1';
        btnCancel.style.cursor = 'pointer';
    }

    const emailsInput = $('#send-tags-emails');
    const msgInput = $('#send-tags-message');
    if (emailsInput) emailsInput.disabled = false;
    if (msgInput) msgInput.disabled = false;

    $('#send-tags-modal').style.display = 'flex';
}

function closeFormSendTagsModal() {
    $('#send-tags-modal').style.display = 'none';
}

async function submitFormSendTags() {
    const id = state.studyId;
    if (!id) {
        showToast(t('No se encontró el ID del estudio creado'), true);
        return;
    }

    const emails = $('#send-tags-emails').value.trim();
    const message = $('#send-tags-message').value.trim();

    const errorAlert = $('#form-send-tags-error-alert');
    const errorText = $('#form-send-tags-error-text');
    if (errorAlert) errorAlert.style.display = 'none';

    if (!emails) {
        if (errorText && errorAlert) {
            errorText.textContent = t('Por favor ingresa al menos un correo electrónico destinatario.');
            errorAlert.style.display = 'block';
        }
        showToast(t('Por favor ingresa al menos un correo destinatario'), true);
        $('#send-tags-emails').focus();
        return;
    }

    const btn = $('#btn-submit-send-tags-form');
    const btnCancel = $('#btn-cancel-send-tags-form');
    const emailsInput = $('#send-tags-emails');
    const messageInput = $('#send-tags-message');

    // Bloquear botón y controles durante el envío
    if (btn) {
        btn.disabled = true;
        btn.style.opacity = '0.6';
        btn.style.cursor = 'not-allowed';
        btn.innerHTML = '<span translate="no" class="material-symbols-outlined notranslate" style="font-size: 16px; animation: spin 1s linear infinite;">progress_activity</span><span>' + t('Enviando tags...') + '</span>';
    }
    if (btnCancel) {
        btnCancel.disabled = true;
        btnCancel.style.opacity = '0.5';
        btnCancel.style.cursor = 'not-allowed';
    }
    if (emailsInput) emailsInput.disabled = true;
    if (messageInput) messageInput.disabled = true;

    try {
        const res = await fetch(`/api/brandlift/${id}/send-tags`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
            },
            body: JSON.stringify({ emails, message })
        });

        const data = await res.json();
        if (data.success) {
            // Notificación de envío en la misma modal
            const formView = $('#form-send-tags-form-view');
            const successView = $('#form-send-tags-success-view');

            if (formView) formView.style.display = 'none';
            if (successView) successView.style.display = 'block';

            const recipients = data.recipients || emails.split(/[\s,;]+/).filter(Boolean);
            const recipientsHtml = recipients.map(e => `
                <span style="display: inline-block; background: #e0f2fe; color: #0369a1; padding: 4px 10px; border-radius: 4px; font-weight: 600; font-size: 12px; margin: 3px 4px 3px 0;">
                    ${escapeHtml(e)}
                </span>
            `).join('');

            const recipientsContainer = $('#form-send-tags-success-recipients');
            if (recipientsContainer) {
                recipientsContainer.innerHTML = recipientsHtml;
            }

            if (emailsInput) emailsInput.value = '';
            showToast(data.message || t('Tags enviados exitosamente'));
        } else {
            if (errorText && errorAlert) {
                errorText.textContent = data.message || t('Error al enviar los tags. Por favor intenta de nuevo.');
                errorAlert.style.display = 'block';
            }
            showToast(data.message || t('Error al enviar tags'), true);

            if (btn) {
                btn.disabled = false;
                btn.style.opacity = '1';
                btn.style.cursor = 'pointer';
                btn.innerHTML = '<span translate="no" class="material-symbols-outlined notranslate" style="font-size: 16px;">send</span><span>' + t('Reintentar envío') + '</span>';
            }
            if (btnCancel) {
                btnCancel.disabled = false;
                btnCancel.style.opacity = '1';
                btnCancel.style.cursor = 'pointer';
            }
            if (emailsInput) emailsInput.disabled = false;
            if (messageInput) messageInput.disabled = false;
        }
    } catch (e) {
        console.error(e);
        if (errorText && errorAlert) {
            errorText.textContent = t('Error de conexión al enviar el correo. Por favor verifica tu red e intenta de nuevo.');
            errorAlert.style.display = 'block';
        }
        showToast(t('Error de conexión al enviar el correo'), true);

        if (btn) {
            btn.disabled = false;
            btn.style.opacity = '1';
            btn.style.cursor = 'pointer';
            btn.innerHTML = '<span translate="no" class="material-symbols-outlined notranslate" style="font-size: 16px;">send</span><span>' + t('Reintentar envío') + '</span>';
        }
        if (btnCancel) {
            btnCancel.disabled = false;
            btnCancel.style.opacity = '1';
            btnCancel.style.cursor = 'pointer';
        }
        if (emailsInput) emailsInput.disabled = false;
        if (messageInput) messageInput.disabled = false;
    }
}

// ===== WIZARD STEPS & DELIVERY PLATFORMS =====
const STEP = { PLATFORM: 1, INFO: 2, QUESTIONS: 3 };

const STEP_NEXT_BUTTONS = {
    [STEP.PLATFORM]: '#btn-next-platform',
    [STEP.INFO]: '#btn-next-info',
    [STEP.QUESTIONS]: '#btn-create',
};

/**
 * Per-platform behaviour of the wizard. Adding a destination (e.g. DV360) means adding an
 * entry here, a `deliver` implementation and the `data-platform-only` blocks it needs in the view.
 */
const PLATFORM_FLOWS = {
    zip: {
        label: 'ZIPs',
        requiresAdServerFields: false,
        needsBackupImage: false,
        createLabel: t('Crear & Generar ZIP'),
        overlaySteps: {
            3: [t('Empaquetado ZIP'), t('Un ZIP HTML5 por variante, listo para cualquier ad server')],
            4: [t('Descarga'), t('Descarga del ZIP con todos los creativos')],
        },
        deliver: (ctx) => deliverAsZip(ctx),
    },
    cm360: {
        label: 'CM360',
        requiresAdServerFields: true,
        needsBackupImage: true,
        createLabel: t('Crear & Cargar'),
        overlaySteps: {
            3: [t('Despliegue en CM360'), t('Campaña, Placements, Creativos y Anuncios')],
            4: [t('Tags'), t('Generación de tags y exportación de excel')],
        },
        deliver: (ctx) => deliverToCm360(ctx),
    },
    dv360: {
        label: 'DV360',
        requiresAdServerFields: false,
        needsBackupImage: false,
        fixedDsps: ['DV360'],
        createLabel: t('Crear & Cargar'),
        overlaySteps: {
            3: [t('Despliegue en DV360'), t('Carga de creativos en Display & Video 360')],
            4: [t('Finalización'), t('Confirmación de creativos cargados')],
        },
        deliver: () => { throw new Error(t('La integración con DV360 aún no está disponible.')); },
    },
};

function currentFlow() {
    return PLATFORM_FLOWS[state.platform] || null;
}

// ===== STATE =====
const state = {
    currentStep: STEP.PLATFORM,
    totalSteps: 3,
    platform: null,
    questionCount: 1,
    selectedSize: { width: 300, height: 250 },
    generatedHTML: { 1: '', 2: '' },
    generatedCreatives: [], // [{key, groupName, tagType, html}]
    activePreview: 1,
    activeVariantIndex: 0,
    creativesGenerated: false,
    autoAdvanceTimers: {},
    studyId: null,
    creativesPushed: false,
    theme: 'dark',
    groups: [],
    tagTypes: ['Ad_Exposed', 'Control'],
    dpsSelections: [],
    totalVariants: 0,
    creationCompleted: false
};

// ===== WIZARD NAVIGATION =====
function goToStep(stepNum, animate = true, shouldScrollTop = true) {
    if (stepNum < 1 || stepNum > state.totalSteps) return;

    const prevStep = state.currentStep;
    state.currentStep = stepNum;

    // Update track position
    const track = $('#wizard-track');
    track.style.transform = `translateX(-${(stepNum - 1) * 100}%)`;

    // Update step visibility
    $$('.wizard-step').forEach((el, i) => {
        el.classList.toggle('active', i === stepNum - 1);
    });

    // Update stepper indicators
    $$('.ruixen-step-item, .step-item').forEach((item, i) => {
        const step = i + 1;
        item.classList.remove('active', 'completed', 'pending');
        if (step === stepNum) {
            item.classList.add('active');
        } else if (step < stepNum) {
            item.classList.add('completed');
        } else {
            item.classList.add('pending');
        }
    });

    // Update connecting lines
    for (let i = 1; i < state.totalSteps; i++) {
        const line = $(`#step-line-${i}`);
        if (line) {
            line.classList.toggle('filled', i < stepNum);
        }
        const ruixenConn = $(`#ruixen-connector-${i}`);
        if (ruixenConn) {
            ruixenConn.classList.toggle('filled', i < stepNum);
        }
    }

    // Focus first input on new step
    if (animate) {
        setTimeout(() => {
            const step = $(`#step-${stepNum}`);
            const firstInput = step.querySelector('textarea, input');
            if (firstInput) firstInput.focus();
        }, 500);
    }

    // Update summary based on current step
    populateSummary();
    updateViewportHeight();

    // Scroll form card to top if requested
    if (shouldScrollTop) {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }
}

function goToField(stepNum, target) {
    const isStepChange = state.currentStep !== stepNum;
    if (isStepChange) {
        goToStep(stepNum, false, false);
    }

    setTimeout(() => {
        let el = null;
        if (target === 'campaign') {
            el = $('#bl-campaign-name-step1');
        } else if (target === 'audiences' || target === 'dps') {
            const groupInput = $('.group-name-input');
            el = groupInput || $('#btn-add-group') || $('#dps-dv360');
        } else if (target === 'questions') {
            const qVal = validateQuestionsAndAnswers(false);
            el = (qVal && qVal.firstInvalidTarget) ? $(qVal.firstInvalidTarget) : $('#bl-question-1');
        } else if (target === 'creatives') {
            el = $('#preview-frame') || $('#step-2-actions');
        } else if (typeof target === 'string') {
            el = $(target);
            if (el && el.id === 'cm360-advertiser-id') {
                el = $('#cm360-advertiser-search') || el;
            }
        }

        if (el) {
            el.scrollIntoView({ behavior: 'smooth', block: 'center' });
            if (typeof el.focus === 'function') {
                try { el.focus(); } catch (e) {}
            }
            const highlightTarget = (el.tagName === 'INPUT' || el.tagName === 'TEXTAREA' || el.tagName === 'SELECT')
                ? el
                : (el.closest('.form-group') || el.closest('.groups-tag-wrapper') || el);
            highlightTarget.classList.remove('field-focus-highlight');
            void highlightTarget.offsetWidth;
            highlightTarget.classList.add('field-focus-highlight');
            setTimeout(() => highlightTarget.classList.remove('field-focus-highlight'), 1800);
        }
    }, isStepChange ? 350 : 50);
}

function updateViewportHeight() {
    setTimeout(() => {
        const step = $(`#step-${state.currentStep}`);
        const viewport = $('.wizard-viewport');
        if (step && viewport) {
            viewport.style.height = step.offsetHeight + 'px';
        }
    }, 50); // slight delay to allow DOM render
}

// ===== STEPPER CLICK NAVIGATION =====
$$('.ruixen-step-item, .step-item').forEach(item => {
    item.addEventListener('click', () => {
        const target = parseInt(item.dataset.step);
        if (state.currentStep === STEP.INFO && target > STEP.INFO) {
            const groupValidation = validateGroups(true);
            if (!groupValidation.isValid) {
                if (groupValidation.hasReserved) {
                    showToast(t('No es necesario agregar AdExposed o Control ya que funcionan por defecto'), true);
                } else if (groupValidation.hasEmpty) {
                    showToast(t('No se permiten grupos de audiencia con nombres vacíos'), true);
                } else {
                    showToast(t('No se pueden repetir los nombres de los grupos de audiencia'), true);
                }
                goToField(STEP.INFO, 'audiences');
                return;
            }
        }
        // Only allow clicking completed steps or the next available step
        if (target <= state.currentStep || (target === state.currentStep + 1 && isStepComplete(state.currentStep))) {
            goToStep(target);
        }
    });
});

// ===== BUTTON NAVIGATION =====
$('#btn-next-platform').addEventListener('click', () => {
    if (isStepComplete(STEP.PLATFORM)) goToStep(STEP.INFO);
});
$('#btn-back-info').addEventListener('click', (e) => { e.preventDefault(); e.stopPropagation(); goToStep(STEP.PLATFORM); });
$('#btn-next-info').addEventListener('click', () => {
    const groupValidation = validateGroups(true);
    if (!groupValidation.isValid) {
        if (groupValidation.hasReserved) {
            showToast(t('No es necesario agregar AdExposed o Control ya que funcionan por defecto'), true);
        } else if (groupValidation.hasEmpty && groupValidation.hasDuplicates) {
            showToast(t('No se permiten grupos de audiencia vacíos ni repetidos'), true);
        } else if (groupValidation.hasEmpty) {
            showToast(t('No se permiten grupos de audiencia con nombres vacíos'), true);
        } else {
            showToast(t('No se pueden repetir los nombres de los grupos de audiencia'), true);
        }
        goToField(STEP.INFO, 'audiences');
        return;
    }
    const endDate = $('#bl-end-date-step1').value;
    const today = new Date().toLocaleDateString('en-CA');
    if (endDate && endDate < today) {
        showToast(t('La fecha de finalización no puede ser una fecha pasada'), true);
        return;
    }
    goToStep(STEP.QUESTIONS);
});
$('#btn-back-questions').addEventListener('click', (e) => { e.preventDefault(); e.stopPropagation(); goToStep(STEP.INFO); });

// ===== VALIDATE QUESTIONS AND ANSWERS =====
function validateQuestionsAndAnswers(showErrors = false) {
    let isValid = true;
    let errorMessage = '';
    let firstInvalidTarget = null;
    const questionDetails = {};

    // 1. Detect duplicate questions across active questions
    const questionCounts = {};
    const duplicateQuestions = new Set();
    for (let i = 1; i <= state.questionCount; i++) {
        const qInput = $(`#bl-question-${i}`);
        const qText = qInput ? qInput.value.trim().toLowerCase() : '';
        if (qText) {
            questionCounts[qText] = (questionCounts[qText] || 0) + 1;
            if (questionCounts[qText] > 1) {
                duplicateQuestions.add(qText);
            }
        }
    }

    // 2. Validate each question & its options
    for (let i = 1; i <= state.questionCount; i++) {
        const qInput = $(`#bl-question-${i}`);
        const rawQText = qInput ? qInput.value.trim() : '';
        const lowerQText = rawQText.toLowerCase();
        const qWarning = $(`#q-duplicate-warning-${i}`);

        const hasDuplicateQ = Boolean(lowerQText && duplicateQuestions.has(lowerQText));
        const hasEmptyQ = !rawQText;

        if (qWarning) {
            qWarning.style.display = hasDuplicateQ ? 'flex' : 'none';
        }

        if (qInput) {
            if (hasDuplicateQ) {
                qInput.classList.add('input-error');
                qInput.classList.remove('valid');
                isValid = false;
                if (!errorMessage) {
                    errorMessage = t('No se pueden repetir las preguntas');
                    firstInvalidTarget = `#bl-question-${i}`;
                }
            } else if (hasEmptyQ) {
                isValid = false;
                qInput.classList.remove('valid');
                if (showErrors) {
                    qInput.classList.add('input-error');
                } else {
                    qInput.classList.remove('input-error');
                }
                if (!errorMessage) {
                    errorMessage = t('Completa el texto de la Pregunta :number', { number: i });
                    firstInvalidTarget = `#bl-question-${i}`;
                }
            } else {
                qInput.classList.remove('input-error');
                qInput.classList.add('valid');
            }
        }

        // Answers validation for Question i
        const answerInputs = [...$$(`#answers-container-${i} .answer-input`)];
        const aWarning = $(`#answers-warning-${i}`);

        const answerCounts = {};
        const duplicateAnswers = new Set();
        let hasEmptyA = false;

        answerInputs.forEach(input => {
            const val = input.value.trim().toLowerCase();
            if (val) {
                answerCounts[val] = (answerCounts[val] || 0) + 1;
                if (answerCounts[val] > 1) {
                    duplicateAnswers.add(val);
                }
            } else {
                hasEmptyA = true;
            }
        });

        const hasDuplicateA = duplicateAnswers.size > 0;
        const hasFewA = answerInputs.length < 2;

        answerInputs.forEach(input => {
            const rawVal = input.value.trim();
            const lowerVal = rawVal.toLowerCase();
            const isDup = Boolean(lowerVal && duplicateAnswers.has(lowerVal));
            const isEmp = !rawVal;

            if (isDup) {
                input.classList.add('input-error');
                input.classList.remove('valid');
            } else if (isEmp) {
                input.classList.remove('valid');
                if (showErrors) {
                    input.classList.add('input-error');
                } else {
                    input.classList.remove('input-error');
                }
            } else {
                input.classList.remove('input-error');
                input.classList.add('valid');
            }
        });

        if (aWarning) {
            const warnText = aWarning.querySelector('.warning-text');
            if (hasDuplicateA) {
                if (warnText) warnText.textContent = t('Las opciones de respuesta no pueden ser iguales en la Pregunta :number', { number: i });
                aWarning.style.display = 'flex';
            } else if (showErrors && hasEmptyA) {
                if (warnText) warnText.textContent = t('No se permiten opciones de respuesta vacías en la Pregunta :number', { number: i });
                aWarning.style.display = 'flex';
            } else if (showErrors && hasFewA) {
                if (warnText) warnText.textContent = t('La Pregunta :number debe tener al menos 2 opciones de respuesta', { number: i });
                aWarning.style.display = 'flex';
            } else {
                aWarning.style.display = 'none';
            }
        }

        if (hasFewA) {
            isValid = false;
            if (!errorMessage) {
                errorMessage = t('La Pregunta :number debe tener al menos 2 opciones de respuesta', { number: i });
                firstInvalidTarget = `#answers-container-${i}`;
            }
        }
        if (hasDuplicateA) {
            isValid = false;
            if (!errorMessage) {
                errorMessage = t('Las opciones de respuesta no pueden ser iguales en la Pregunta :number', { number: i });
                firstInvalidTarget = `#answers-container-${i}`;
            }
        }
        if (hasEmptyA) {
            isValid = false;
            if (!errorMessage && showErrors) {
                errorMessage = t('No se permiten respuestas vacías en la Pregunta :number', { number: i });
                firstInvalidTarget = `#answers-container-${i}`;
            }
        }

        questionDetails[i] = {
            text: rawQText,
            hasDuplicateQ,
            hasEmptyQ,
            hasDuplicateA,
            hasEmptyA,
            hasFewA,
            answersCount: answerInputs.length,
            validAnswersCount: answerInputs.filter(inp => inp.value.trim() && !duplicateAnswers.has(inp.value.trim().toLowerCase())).length,
            isValid: !hasDuplicateQ && !hasEmptyQ && !hasDuplicateA && !hasEmptyA && !hasFewA
        };
    }

    // Enable / disable Color del brandlift selector
    const themeContainer = $('#theme-selector-container');
    const themeHint = $('#theme-disabled-hint');
    if (themeContainer) {
        if (isValid) {
            themeContainer.classList.remove('disabled');
            themeContainer.style.opacity = '1';
            themeContainer.style.pointerEvents = 'auto';
            if (themeHint) themeHint.style.display = 'none';
        } else {
            themeContainer.classList.add('disabled');
            themeContainer.style.opacity = '0.45';
            themeContainer.style.pointerEvents = 'none';
            if (themeHint) themeHint.style.display = 'block';
        }
    }

    return { isValid, errorMessage, firstInvalidTarget, questionDetails };
}

// ===== DYNAMIC ANSWERS MANAGEMENT =====
function addAnswerInput(qNum, initialValue = '') {
    const container = $(`#answers-container-${qNum}`);
    if (!container) return;

    const currentAnswers = container.querySelectorAll('.answer-item');
    if (currentAnswers.length >= 6) {
        showToast(t('Máximo 6 opciones de respuesta por pregunta'), true);
        return;
    }

    const newIndex = currentAnswers.length + 1;
    const item = document.createElement('div');
    item.className = 'answer-item';
    item.dataset.index = newIndex;

    const removeBtnHtml = newIndex > 2 ? `
        <button type="button" class="btn-remove-answer" title="${t('Eliminar opción')}" onclick="removeAnswerInput(${qNum}, this)">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        </button>
    ` : '';

    item.innerHTML = `
        <span class="answer-number">${newIndex}</span>
        <input type="text" class="form-input answer-input"
            placeholder="${t('Respuesta :number', { number: newIndex })}"
            data-question="${qNum}" data-index="${newIndex}"
            value="${escapeHtml(initialValue)}" required />
        ${removeBtnHtml}
    `;

    container.appendChild(item);

    const input = item.querySelector('.answer-input');
    input.addEventListener('input', () => {
        validateQuestionsAndAnswers(false);
        checkStepCompletion(qNum);
    });

    input.addEventListener('keydown', (e) => {
        if (e.key === 'Enter') {
            e.preventDefault();
            const allInputs = [...container.querySelectorAll('.answer-input')];
            const currentIndex = allInputs.indexOf(input);
            if (currentIndex < allInputs.length - 1) {
                allInputs[currentIndex + 1].focus();
            } else if (allInputs.length < 6 && input.value.trim()) {
                addAnswerInput(qNum);
                const updatedInputs = [...container.querySelectorAll('.answer-input')];
                if (updatedInputs[currentIndex + 1]) {
                    updatedInputs[currentIndex + 1].focus();
                }
            }
        }
    });

    updateAddAnswerButtonState(qNum);
    validateQuestionsAndAnswers(false);
    checkStepCompletion(qNum);
    updateViewportHeight();
}

window.removeAnswerInput = function(qNum, btnEl) {
    const item = btnEl.closest('.answer-item');
    if (item) {
        const container = $(`#answers-container-${qNum}`);
        item.remove();
        const items = container.querySelectorAll('.answer-item');
        items.forEach((it, idx) => {
            const num = idx + 1;
            it.dataset.index = num;
            it.querySelector('.answer-number').textContent = num;
            const inp = it.querySelector('.answer-input');
            inp.placeholder = t('Respuesta :number', { number: num });
            inp.dataset.index = num;
            const rmBtn = it.querySelector('.btn-remove-answer');
            if (num <= 2 && rmBtn) {
                rmBtn.remove();
            }
        });
        updateAddAnswerButtonState(qNum);
        validateQuestionsAndAnswers(false);
        checkStepCompletion(qNum);
        updateViewportHeight();
    }
};

function updateAddAnswerButtonState(qNum) {
    const container = $(`#answers-container-${qNum}`);
    const btn = $(`#btn-add-answer-${qNum}`);
    if (container && btn) {
        const count = container.querySelectorAll('.answer-item').length;
        if (count >= 6) {
            btn.style.display = 'none';
        } else {
            btn.style.display = 'inline-flex';
        }
    }
}

function initQuestionAnswers(qNum) {
    const container = $(`#answers-container-${qNum}`);
    if (!container) return;
    container.innerHTML = '';
    addAnswerInput(qNum, '');
    addAnswerInput(qNum, '');
}

// Initialize all 4 questions with 2 answers each
for (let i = 1; i <= 4; i++) {
    initQuestionAnswers(i);
    const qInput = $(`#bl-question-${i}`);
    if (qInput) {
        qInput.addEventListener('input', () => {
            validateQuestionsAndAnswers(false);
            checkStepCompletion(i);
        });
    }
    const btnAdd = $(`#btn-add-answer-${i}`);
    if (btnAdd) {
        btnAdd.addEventListener('click', () => {
            addAnswerInput(i);
            const container = $(`#answers-container-${i}`);
            const inputs = container.querySelectorAll('.answer-input');
            const lastInput = inputs[inputs.length - 1];
            if (lastInput) lastInput.focus();
        });
    }
}

// ===== CHECK STEP COMPLETION =====
function isStepComplete(stepNum) {
    if (stepNum === STEP.PLATFORM) {
        return !!currentFlow();
    }
    if (stepNum === STEP.INFO) {
        const flow = currentFlow();
        if (!flow) return false;
        const market = $('#bl-market-step1').value || ($('#bl-market-hidden-val')?.value || '');
        const client = $('#bl-client-step1').value.trim();
        const endDate = $('#bl-end-date-step1').value;
        const campaign = $('#bl-campaign-name-step1').value.trim();
        const investment = $('#bl-investment-step1').value.trim();
        const today = new Date().toLocaleDateString('en-CA');
        const isDateValid = endDate && (endDate >= today || !!state.studyId);
        const commonComplete = market && state.dpsSelections.length > 0 && client && isDateValid && campaign && investment && !hasGroupErrors();
        if (!flow.requiresAdServerFields) {
            return !!commonComplete;
        }
        const profileId = $('#cm360-profile-id').value.trim();
        const advertiserId = $('#cm360-advertiser-id').value.trim();
        return !!(commonComplete && !window.cm360MatrixLoading && profileId && advertiserId);
    }
    if (stepNum === STEP.QUESTIONS) {
        return validateQuestionsAndAnswers(false).isValid;
    }
    return true;
}

function checkStepCompletion(questionNum) {
    if (state.creationCompleted) return;
    const complete = isStepComplete(STEP.QUESTIONS);
    const btnNext = $(`#btn-create`);

    if (btnNext) {
        btnNext.disabled = !complete;
    }

    // Update summaries live
    populateSummary();
    validateCurrentStep();
}

function validateCurrentStep() {
    if (state.creationCompleted && state.currentStep === STEP.QUESTIONS) return;
    const btnNext = $(STEP_NEXT_BUTTONS[state.currentStep] || '');
    if (btnNext) {
        btnNext.disabled = !isStepComplete(state.currentStep);
    }
}

// ===== AUTO-ADVANCE =====
function triggerAutoAdvance(questionNum) {
    // Don't re-trigger if already advancing
    if (state.autoAdvanceTimers[questionNum]) return;

    const bar = $(`#auto-advance-${questionNum}`);
    const text = $(`#auto-advance-text-${questionNum}`);

    bar.classList.add('active');
    text.classList.add('show');

    // Auto-advance after 1.5 seconds
    state.autoAdvanceTimers[questionNum] = setTimeout(() => {
        let nextStep = getNextStep(questionNum);

        if (nextStep <= state.totalSteps) {
            goToStep(nextStep);
        }
        // Reset
        bar.classList.remove('active');
        text.classList.remove('show');
        bar.querySelector('.progress').style.width = '0%';
        // Force reflow then re-animate for future use
        void bar.offsetWidth;
        state.autoAdvanceTimers[questionNum] = null;
    }, 1500);
}

function cancelAutoAdvance(questionNum) {
    if (state.autoAdvanceTimers[questionNum]) {
        clearTimeout(state.autoAdvanceTimers[questionNum]);
        state.autoAdvanceTimers[questionNum] = null;
    }

    const bar = $(`#auto-advance-${questionNum}`);
    const text = $(`#auto-advance-text-${questionNum}`);
    if (bar) {
        bar.classList.remove('active');
        bar.querySelector('.progress').style.width = '0%';
    }
    if (text) text.classList.remove('show');
}

// ===== ATTACH LISTENERS TO QUESTION INPUTS =====
['1', '2', '3', '4'].forEach(qNum => {
    $(`#bl-question-${qNum}`).addEventListener('input', () => checkStepCompletion(parseInt(qNum)));
});

$('#bl-market-step1').addEventListener('change', () => {
    populateSummary();
    if (state.platform === 'cm360') {
        syncCm360MatrixForMarket({ resetSelection: !window.isInitializingEditMode });
    }
});
$$('.dps-checkbox').forEach(cb => {
    cb.addEventListener('change', () => {
        updateVariantCount();
    });
});
$('#bl-campaign-name-step1').addEventListener('input', populateSummary);
$('#bl-campaign-objective-step1')?.addEventListener('input', populateSummary);
$('#bl-end-date-step1').addEventListener('input', populateSummary);
$('#bl-end-date-step1')?.addEventListener('click', function() {
    try { this.showPicker(); } catch (e) {}
});

// ===== INVESTMENT FORMATTING =====
const investmentInput = $('#bl-investment-step1');
investmentInput.addEventListener('input', function(e) {
    // Remove non-numeric characters except dots
    let value = this.value.replace(/[^0-9.]/g, '');

    // Handle multiple dots (keep only the first one)
    const parts = value.split('.');
    if (parts.length > 2) {
        value = parts[0] + '.' + parts.slice(1).join('');
    }

    // Check 1 million limit
    let numValue = parseFloat(value) || 0;
    if (numValue > 1000000) {
        value = '1000000';
    }

    // Format to US currency (with commas)
    if (value) {
        const splitValue = value.split('.');
        splitValue[0] = splitValue[0].replace(/\B(?=(\d{3})+(?!\d))/g, ",");
        // Allow up to 2 decimal places if dot is present
        if (splitValue.length > 1) {
            splitValue[1] = splitValue[1].substring(0, 2);
            this.value = splitValue.join('.');
        } else {
            this.value = splitValue[0];
        }
    } else {
        this.value = '';
    }

    populateSummary();
    checkStepCompletion(1);
});

// Handle blur to add .00 if needed
investmentInput.addEventListener('blur', function(e) {
    let value = this.value.replace(/,/g, '');
    let numValue = parseFloat(value);
    if (!isNaN(numValue)) {
        this.value = numValue.toLocaleString('en-US', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
    }
    populateSummary();
});

// ===== QUESTION COUNT TOGGLE =====
$('#bl-question-count').addEventListener('change', (e) => {
    const count = parseInt(e.target.value);
    state.questionCount = count;

    // Show/hide warning
    $('#q-count-warning').style.display = count >= 3 ? 'flex' : 'none';

    // Show/hide columns
    for(let i=2; i<=4; i++) {
        if (i <= count) {
            $(`#q-col-${i}`).style.display = 'block';
        } else {
            $(`#q-col-${i}`).style.display = 'none';
        }
    }
    checkStepCompletion(1);
    updateViewportHeight();
});

// ===== GROUPS & TAG TYPE MANAGEMENT =====
function validateGroups(showEmptyErrors = false) {
    const groupInputs = $$('.group-name-input');
    const counts = {};
    const duplicateNames = new Set();
    let hasEmpty = false;
    let hasReserved = false;

    groupInputs.forEach(input => {
        const rawVal = input.value.trim();
        const val = rawVal.toLowerCase();
        const normalized = val.replace(/[\s_\-]+/g, '');
        if (normalized === 'adexposed' || normalized === 'control') {
            hasReserved = true;
        }
        if (!val) {
            hasEmpty = true;
        } else {
            counts[val] = (counts[val] || 0) + 1;
            if (counts[val] > 1) {
                duplicateNames.add(val);
            }
        }
    });

    let hasDuplicates = false;
    groupInputs.forEach(input => {
        const rawVal = input.value.trim();
        const val = rawVal.toLowerCase();
        const normalized = val.replace(/[\s_\-]+/g, '');
        const groupItem = input.closest('.group-item');

        const isReserved = normalized === 'adexposed' || normalized === 'control';
        const isDup = val && duplicateNames.has(val);
        const isEmp = !rawVal;

        if (groupItem) {
            groupItem.classList.remove('duplicate-error', 'empty-error', 'reserved-error');
            if (isReserved) {
                groupItem.classList.add('reserved-error');
            } else if (isDup) {
                hasDuplicates = true;
                groupItem.classList.add('duplicate-error');
            } else if (isEmp && showEmptyErrors) {
                groupItem.classList.add('empty-error');
            }
        }
    });

    const reservedWarningEl = $('#groups-reserved-warning');
    if (reservedWarningEl) {
        reservedWarningEl.style.display = hasReserved ? 'flex' : 'none';
    }

    const warningEl = $('#groups-duplicate-warning');
    if (warningEl) {
        const span = warningEl.querySelector('span');
        if (hasDuplicates && (hasEmpty && showEmptyErrors)) {
            warningEl.style.display = 'flex';
            if (span) span.textContent = t('No se permiten grupos de audiencia vacíos ni con nombres repetidos.');
        } else if (hasDuplicates) {
            warningEl.style.display = 'flex';
            if (span) span.textContent = t('No se pueden repetir los nombres de los grupos de audiencia.');
        } else if (hasEmpty && showEmptyErrors) {
            warningEl.style.display = 'flex';
            if (span) span.textContent = t('No se permiten grupos de audiencia con nombres vacíos.');
        } else {
            warningEl.style.display = 'none';
        }
    }

    return { hasDuplicates, hasEmpty, hasReserved, isValid: !hasDuplicates && !hasEmpty && !hasReserved };
}

function hasGroupErrors() {
    const res = validateGroups(false);
    return !res.isValid;
}

function updateVariantCount(showEmptyErrors = false) {
    const tagTypes = ['Ad_Exposed', 'Control'];
    state.tagTypes = tagTypes;

    const dpsSelections = [];
    $$('.dps-checkbox').forEach(cb => {
        if (cb.checked) dpsSelections.push(cb.value);
    });
    state.dpsSelections = dpsSelections;

    const groupInputs = $$('.group-name-input');
    state.groups = [...groupInputs].map(input => ({ name: input.value.trim() }));

    validateGroups(showEmptyErrors);

    state.totalVariants = dpsSelections.length > 0 ? Math.max(1, state.groups.length) * tagTypes.length * dpsSelections.length : 0;
    populateSummary();
    updateViewportHeight();
}

function setupGroupItem(groupItem) {
    const input = groupItem.querySelector('.group-name-input');
    const removeBtn = groupItem.querySelector('.btn-remove-group');

    const updateWidth = () => {
        const len = Math.max(10, (input.value || input.placeholder || '').length + 2);
        input.size = len;
    };

    input.addEventListener('input', () => {
        updateWidth();
        updateVariantCount(false);
        validateCurrentStep();
    });
    updateWidth();

    if (removeBtn) {
        removeBtn.addEventListener('click', () => {
            groupItem.remove();
            $$('.group-item').forEach((item, i) => {
                item.dataset.groupIndex = i;
            });
            updateVariantCount(false);
            validateCurrentStep();
        });
    }
}

// Add group button
$('#btn-add-group').addEventListener('click', () => {
    const valRes = validateGroups(true);
    if (!valRes.isValid) {
        if (valRes.hasReserved) {
            showToast(t('No es necesario agregar AdExposed o Control ya que funcionan por defecto'), true);
        }
        const invalidInput = [...$$('.group-name-input')].find(i => {
            const norm = i.value.trim().toLowerCase().replace(/[\s_\-]+/g, '');
            return !i.value.trim() || norm === 'adexposed' || norm === 'control';
        });
        if (invalidInput) invalidInput.focus();
        return;
    }

    const container = $('#groups-container');
    const index = container.querySelectorAll('.group-item').length;
    const groupItem = document.createElement('div');
    groupItem.className = 'group-item';
    groupItem.dataset.groupIndex = index;
    groupItem.innerHTML = `
        <input type="text" class="group-name-input" placeholder="${t('Nombre de audiencia...')}" value="" size="14">
        <button type="button" class="btn-remove-group" title="${t('Eliminar audiencia')}"><span translate="no" class="material-symbols-outlined notranslate" style="font-size:16px;">close</span></button>
    `;
    container.appendChild(groupItem);
    setupGroupItem(groupItem);

    updateVariantCount(false);
    groupItem.querySelector('.group-name-input').focus();
});

// Initialize existing group items
$$('.group-item').forEach(setupGroupItem);

// Allow Enter key to automatically add a new group input or trigger warning if empty
$('#groups-container').addEventListener('keydown', (e) => {
    if (e.key === 'Enter') {
        e.preventDefault();
        const emptyInput = [...$$('.group-name-input')].find(i => !i.value.trim());
        if (emptyInput) {
            emptyInput.focus();
            validateGroups(true);
        } else {
            $('#btn-add-group').click();
        }
    }
});

// ===== POPULATE SUMMARY (Modern Tracking Stepper) =====
function populateSummary() {
    const widgetContainer = $('#summary-widget-content');
    const summaryWidget = $('#summary-widget');
    const stepperBadge = $('#summary-stepper-badge');

    if (!widgetContainer || !summaryWidget) return;

    summaryWidget.style.display = 'block';

    if (stepperBadge) {
        if (state.creativesGenerated) {
            stepperBadge.textContent = t('Completado');
            stepperBadge.style.background = 'rgba(176, 244, 103, 0.25)';
            stepperBadge.style.color = 'var(--wpp-navy)';
        } else {
            stepperBadge.textContent = t('Paso :current de :total', { current: state.currentStep, total: state.totalSteps });
            stepperBadge.style.background = 'rgba(0, 0, 80, 0.05)';
            stepperBadge.style.color = 'var(--wpp-navy)';
        }
    }

    // --- Step 1 Data ---
    const market = $('#bl-market-step1') ? $('#bl-market-step1').value : '';
    const dpsList = state.dpsSelections || [];
    const dps = dpsList.join(', ');
    const client = $('#bl-client-step1') ? $('#bl-client-step1').value.trim() : '';
    const endDate = $('#bl-end-date-step1') ? $('#bl-end-date-step1').value : '';
    const campaign = $('#bl-campaign-name-step1') ? $('#bl-campaign-name-step1').value.trim() : '';
    const campaignObjective = $('#bl-campaign-objective-step1') ? $('#bl-campaign-objective-step1').value.trim() : '';
    const investment = $('#bl-investment-step1') ? $('#bl-investment-step1').value.trim() : '';

    let clickEventSummary = 'Desactivado';
    const hasClickDPS = dpsList.some(d => ['TTD', 'Sonata', 'Amazon'].includes(d));
    if (hasClickDPS) {
        clickEventSummary = 'Activado';
    }

    // Formatted investment
    let formattedInvestment = '';
    if (investment) {
        const rawNum = parseFloat(investment.replace(/[^0-9.]/g, ''));
        if (!isNaN(rawNum) && rawNum > 0) {
            formattedInvestment = '$' + rawNum.toLocaleString('es-CO');
        } else {
            formattedInvestment = '$' + investment;
        }
    }

    // Formatted date (e.g. 2026-10-15 -> 15 Oct)
    let formattedDate = '';
    if (endDate) {
        try {
            const parts = endDate.split('-');
            if (parts.length === 3) {
                const months = ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'];
                const monthIdx = parseInt(parts[1], 10) - 1;
                if (monthIdx >= 0 && monthIdx < 12) {
                    formattedDate = `${parseInt(parts[2], 10)} ${months[monthIdx]}`;
                }
            }
        } catch (e) {
            formattedDate = endDate;
        }
    }

    // --- Questions Data & Validation ---
    const qVal = validateQuestionsAndAnswers(false);
    const qDetails = qVal.questionDetails || {};
    const hasQDuplicates = Object.values(qDetails).some(qd => qd.hasDuplicateA || qd.hasDuplicateQ);
    const hasQIncomplete = Object.values(qDetails).some(qd => qd.hasEmptyQ || qd.hasEmptyA || qd.hasFewA);
    const allQValid = Object.keys(qDetails).length === state.questionCount && Object.values(qDetails).every(qd => qd.isValid);

    // === NODE 1: Campaña y Anunciante ===
    const isStep1BasicDone = Boolean(campaign && client && market && endDate);
    let node1State = 'is-active';
    if (state.currentStep > STEP.INFO) {
        node1State = 'is-completed';
    } else if (isStep1BasicDone) {
        node1State = 'is-completed';
    }

    const node1Title = campaign ? escapeHtml(campaign) : t('Campaña y Anunciante');
    const node1SubParts = [];
    if (currentFlow()) node1SubParts.push(`<span class="platform-badge platform-badge--${state.platform}">${escapeHtml(currentFlow().label)}</span>`);
    node1SubParts.push(client ? escapeHtml(client) : t('Sin anunciante'));
    if (market) node1SubParts.push(escapeHtml(market));
    if (campaignObjective) node1SubParts.push(escapeHtml(campaignObjective));
    node1SubParts.push(formattedInvestment ? formattedInvestment : t('Sin inversión'));
    const node1Desc = node1SubParts.join(' · ');
    const node1Meta = formattedDate || t('Paso 1');

    // === NODE 2: DPS y Segmentación ===
    const hasDPS = dpsList.length > 0;
    const validGroups = (state.groups || []).filter(g => g.name && g.name.trim());
    let node2State = 'is-pending';
    if (state.currentStep > STEP.INFO) {
        node2State = 'is-completed';
    } else if (hasDPS) {
        node2State = 'is-completed';
    } else if (isStep1BasicDone) {
        node2State = 'is-active';
    }

    const node2Title = t('DSP y Segmentación');
    let node2Desc = '';
    if (hasDPS) {
        const dpsText = escapeHtml(dps);
        const audText = validGroups.length > 0
            ? t(':count audiencia(s): :names', { count: validGroups.length, names: validGroups.map(g => escapeHtml(g.name)).join(', ') })
            : t('Audiencia general');
        node2Desc = `${dpsText} · ${audText}`;
    } else {
        node2Desc = t('Plataformas (TTD, DV360, etc.) y grupos de audiencia');
    }
    const node2Meta = validGroups.length > 0 ? t(':count aud.', { count: validGroups.length }) : (hasDPS ? dpsList[0] : t('Audiencias'));

    // === NODE 3: Preguntas del Brandlift ===
    let node3State = 'is-pending';
    let node3Meta = t(':count preg.', { count: state.questionCount });

    if (state.creativesGenerated) {
        node3State = 'is-completed';
        node3Meta = t(':count preg.', { count: state.questionCount });
    } else if (hasQDuplicates) {
        node3State = 'is-error';
        node3Meta = `<span style="color:var(--danger-red, #ef4444); font-weight:700; display:inline-flex; align-items:center; gap:2px;"><span translate="no" class="material-symbols-outlined notranslate" style="font-size:14px;">warning</span> ${t('Respuestas repetidas')}</span>`;
    } else if (allQValid) {
        node3State = 'is-completed';
        node3Meta = t(':count preg. completas', { count: state.questionCount });
    } else if (state.currentStep === STEP.QUESTIONS) {
        node3State = 'is-active';
        node3Meta = t('Paso :step (:count preg.)', { step: STEP.QUESTIONS, count: state.questionCount });
    } else {
        node3State = 'is-pending';
        node3Meta = t(':count preg.', { count: state.questionCount });
    }

    const node3Title = t('Preguntas del Brandlift');
    let node3Desc = '';
    const qItems = [];

    for (let i = 1; i <= state.questionCount; i++) {
        const qd = qDetails[i];
        const text = qd && qd.text ? qd.text : '';
        const shortText = text.length > 35 ? text.substring(0, 35) + '…' : text;

        if (qd && qd.hasDuplicateA) {
            qItems.push(`
                <div class="timeline-subitem is-error" style="display:flex; justify-content:space-between; align-items:center; gap:6px;">
                    <span><strong>P${i}:</strong> ${escapeHtml(shortText || t('Sin texto'))}</span>
                    <span style="font-weight:700; font-size:10px; color:var(--danger-red, #ef4444); white-space:nowrap; display:inline-flex; align-items:center; gap:2px;"><span translate="no" class="material-symbols-outlined notranslate" style="font-size:12px;">warning</span> ${t('Opciones repetidas')}</span>
                </div>
            `);
        } else if (qd && qd.hasDuplicateQ) {
            qItems.push(`
                <div class="timeline-subitem is-error" style="display:flex; justify-content:space-between; align-items:center; gap:6px;">
                    <span><strong>P${i}:</strong> ${escapeHtml(shortText)}</span>
                    <span style="font-weight:700; font-size:10px; color:var(--danger-red, #ef4444); white-space:nowrap; display:inline-flex; align-items:center; gap:2px;"><span translate="no" class="material-symbols-outlined notranslate" style="font-size:12px;">warning</span> ${t('Pregunta repetida')}</span>
                </div>
            `);
        } else if (qd && (qd.hasEmptyQ || qd.hasEmptyA || qd.hasFewA)) {
            qItems.push(`
                <div class="timeline-subitem" style="color:var(--text-muted); border-style:dashed;">
                    <strong>P${i}:</strong> ${shortText ? escapeHtml(shortText) : `<em>${t('Pendiente de completar')}</em>`} <span style="font-size:10.5px;">(${t(':valid/:total opciones', { valid: qd.validAnswersCount, total: qd.answersCount })})</span>
                </div>
            `);
        } else if (qd) {
            qItems.push(`
                <div class="timeline-subitem">
                    <strong>P${i}:</strong> ${escapeHtml(shortText)} <span style="color:var(--text-muted); font-size:11px;">(${t(':count opciones', { count: qd.validAnswersCount })})</span>
                </div>
            `);
        }
    }

    if (qItems.length > 0) {
        node3Desc = `<div class="timeline-subitems">${qItems.join('')}</div>`;
    } else {
        node3Desc = t('Configura hasta :count pregunta(s) con sus opciones', { count: state.questionCount });
    }

    // === NODE 4: Total Creativos y Tags a generar ===
    let node4State = 'is-pending';
    if (state.creativesGenerated) {
        node4State = 'is-completed';
    } else if (state.currentStep === STEP.QUESTIONS && allQValid) {
        node4State = 'is-active';
    }

    const deliversTags = state.platform === 'cm360';
    const sizeParams = { count: state.totalVariants, width: state.selectedSize.width, height: state.selectedSize.height };
    const node4Title = deliversTags ? t('Total creativos y tags') : t('Total creativos');
    let node4Desc = '';
    if (state.creativesGenerated) {
        node4Desc = deliversTags
            ? t(':count creativos (:widthx:height px) y :count tags listos para descarga', sizeParams)
            : t(':count creativos (:widthx:height px) listos para descarga', sizeParams);
    } else if (state.totalVariants > 0) {
        node4Desc = deliversTags
            ? t(':count creativos (:widthx:height px) y :count tags CM360', sizeParams)
            : t(':count creativos (:widthx:height px) para :platform', { ...sizeParams, platform: currentFlow()?.label || '' });
    } else {
        node4Desc = t('Pendiente de configurar DSP y audiencias');
    }
    const node4Meta = state.totalVariants > 0
        ? (deliversTags ? t(':count creativos · :count tags', { count: state.totalVariants }) : t(':count creativos', { count: state.totalVariants }))
        : t('0 items');

    // Render Widget HTML
    widgetContainer.innerHTML = `
        <div class="summary-timeline">
            <!-- Node 1: Campaña -->
            <div class="timeline-step ${node1State}" onclick="goToField(${STEP.INFO}, 'campaign')">
                <div class="timeline-marker"></div>
                <div class="timeline-body">
                    <div class="timeline-header">
                        <h4 class="timeline-title">${node1Title}</h4>
                        <span class="timeline-meta">
                            <span>${node1Meta}</span>
                            <span class="meta-edit-hint">· ${t('Editar')}</span>
                        </span>
                    </div>
                    <div class="timeline-desc">${node1Desc}</div>
                </div>
            </div>

            <!-- Node 2: DPS y Audiencias -->
            <div class="timeline-step ${node2State}" onclick="goToField(${STEP.INFO}, 'audiences')">
                <div class="timeline-marker"></div>
                <div class="timeline-body">
                    <div class="timeline-header">
                        <h4 class="timeline-title">${node2Title}</h4>
                        <span class="timeline-meta">
                            <span>${node2Meta}</span>
                            <span class="meta-edit-hint">· ${t('Editar')}</span>
                        </span>
                    </div>
                    <div class="timeline-desc">${node2Desc}</div>
                </div>
            </div>

            <!-- Node 3: Preguntas -->
            <div class="timeline-step ${node3State}" onclick="goToField(${STEP.QUESTIONS}, 'questions')">
                <div class="timeline-marker"></div>
                <div class="timeline-body">
                    <div class="timeline-header">
                        <h4 class="timeline-title">${node3Title}</h4>
                        <span class="timeline-meta">
                            <span>${node3Meta}</span>
                            <span class="meta-edit-hint">· ${t('Editar')}</span>
                        </span>
                    </div>
                    <div class="timeline-desc">${node3Desc}</div>
                </div>
            </div>

            <!-- Node 4: Creativos -->
            <div class="timeline-step ${node4State}" onclick="goToField(${STEP.QUESTIONS}, 'creatives')">
                <div class="timeline-marker"></div>
                <div class="timeline-body">
                    <div class="timeline-header">
                        <h4 class="timeline-title">${node4Title}</h4>
                        <span class="timeline-meta">
                            <span>${node4Meta}</span>
                        </span>
                    </div>
                    <div class="timeline-desc">${node4Desc}</div>
                </div>
            </div>
        </div>
    `;
}

// Update summary and validate live as user types
let livePreviewTimer = null;
function triggerLivePreview() {
    if (state.currentStep !== STEP.QUESTIONS) return;
    clearTimeout(livePreviewTimer);
    livePreviewTimer = setTimeout(() => {
        if (state.currentStep !== STEP.QUESTIONS) return; // Re-check inside timeout in case user navigated away
        // Check if at least Q1 has text
        const q1 = $('#bl-question-1')?.value?.trim();
        if (q1) {
            generateAndShowPreviews('');
        }
    }, 500);
}

document.addEventListener('input', () => {
    populateSummary();
    validateCurrentStep();
    triggerLivePreview();
});
document.addEventListener('change', () => {
    populateSummary();
    validateCurrentStep();
    triggerLivePreview();
});

// Initial population and validation
populateSummary();
validateCurrentStep();


// ===== GET QUESTION DATA =====
function getQuestionData(i) {
    const qInput = $(`#bl-question-${i}`);
    const question = qInput ? qInput.value.trim() : '';
    const answers = [];
    const answerInputs = $$(`#answers-container-${i} .answer-input`);

    let allFilled = true;
    answerInputs.forEach(input => {
        const val = input.value.trim();
        if (!val) allFilled = false;
        answers.push(val);
    });
    return { question, answers, allFilled };
}

function generateAndShowPreviews(sheetId = '') {
    const questionsData = [];
    for (let i = 1; i <= state.questionCount; i++) {
        questionsData.push(getQuestionData(i));
    }

    const market = $('#bl-market-step1').value || 'TEST';
    const campaignNameStep1 = $('#bl-campaign-name-step1').value.trim() || 'TEST';

    updateVariantCount();

    // Use default tags/groups for early preview if empty
    const tagTypes = state.tagTypes.length > 0 ? state.tagTypes : ['Ad_Exposed'];
    const dpsSelections = state.dpsSelections.length > 0 ? state.dpsSelections : ['DPS_Test'];
    const groups = state.groups.length > 0 ? state.groups : [{name: ''}];

    state.generatedCreatives = [];

    for (const dps of dpsSelections) {
        const clickEnabled = (dps === 'TTD' || dps === 'Sonata' || dps === 'Amazon');
        const clickUrl = clickEnabled ? 'https://www.wppmedia.com' : '';

        for (const group of groups) {
            for (const tagType of tagTypes) {
                const key = group.name ? `${dps}_${group.name}_${tagType}` : `${dps}_${tagType}`;
                const html = generateCreativeHTML(questionsData, state.selectedSize.width, state.selectedSize.height, sheetId, campaignNameStep1, market, group.name, tagType, clickUrl, state.theme);
                state.generatedCreatives.push({ key, groupName: group.name, tagType, html, dps });
            }
        }
    }

    state.generatedHTML[1] = state.generatedCreatives[0]?.html || '';

    const previewTabs = $('#preview-tabs');
    previewTabs.innerHTML = '';
    previewTabs.style.display = 'none'; // Hidden per user request
    previewTabs.style.flexWrap = 'wrap';
    previewTabs.style.gap = '6px';

    state.generatedCreatives.forEach((variant, idx) => {
        const btn = document.createElement('button');
        btn.type = 'button';
        btn.className = `variant-btn ${idx === 0 ? 'active' : ''}`;
        btn.textContent = variant.key;
        btn.dataset.variantIndex = idx;
        btn.addEventListener('click', () => {
            switchVariant(idx);
        });
        previewTabs.appendChild(btn);
    });

    $('#preview-placeholder').style.display = 'none';
    switchVariant(0);
    $('#preview-frame').classList.add('active');
    state.creativesGenerated = true;
    populateSummary();
}

// ===== CREATE BRANDLIFT =====
$('#btn-create').addEventListener('click', async (e) => {
    if ($('#btn-create').disabled) {
        e.preventDefault();
        return;
    }
    const flow = currentFlow();
    if (!flow) { showToast(t('Selecciona la plataforma de destino del brandlift.'), true); goToStep(STEP.PLATFORM); return; }
    generateAndShowPreviews();
    const questionsData = [];
    for (let i = 1; i <= state.questionCount; i++) {
        questionsData.push(getQuestionData(i));
    }

    const market = $('#bl-market-step1').value || ($('#bl-market-hidden-val')?.value || '');
    const campaignNameStep1 = $('#bl-campaign-name-step1').value.trim();
    const endDateStep1 = $('#bl-end-date-step1').value;
    const investmentStep1 = $('#bl-investment-step1').value.trim();
    let profileId = '';
    let advertiserId = '';
    let siteId = '';
    if (flow.requiresAdServerFields) {
        const expectedProfileId = typeof resolveProfileIdForMarket === 'function' ? resolveProfileIdForMarket(market) : '';
        if (expectedProfileId && $('#cm360-profile-id').value.trim() !== String(expectedProfileId)) {
            if ([...$('#cm360-profile-id').options].some(o => String(o.value) === String(expectedProfileId))) {
                $('#cm360-profile-id').value = String(expectedProfileId);
            }
        }
        profileId = $('#cm360-profile-id').value.trim() || String(expectedProfileId || '');
        advertiserId = $('#cm360-advertiser-id').value.trim();
        if (!$('#cm360-site-id').value.trim() && window.cm360Sites && window.cm360Sites.length > 0) {
            filterSites();
        }
        siteId = $('#cm360-site-id').value.trim();
    }
    const clientName = $('#bl-client-step1').value.trim();

    if (!market) { showToast(t('Selecciona un mercado'), true); goToField(STEP.INFO, '#bl-market-step1'); return; }
    if (state.dpsSelections.length === 0) { showToast(t('Selecciona al menos un DPS'), true); goToField(STEP.INFO, '.tag-type-options'); return; }
    if (!campaignNameStep1) { showToast(t('Ingresa el nombre de la campaña'), true); goToField(STEP.INFO, '#bl-campaign-name-step1'); return; }
    if (!endDateStep1) { showToast(t('Ingresa la fecha fin de campaña'), true); goToField(STEP.INFO, '#bl-end-date-step1'); return; }
    const today = new Date().toLocaleDateString('en-CA');
    if (endDateStep1 < today) { showToast(t('La fecha de finalización no puede ser una fecha pasada'), true); goToField(STEP.INFO, '#bl-end-date-step1'); return; }
    if (!investmentStep1) { showToast(t('Ingresa la inversión / bonificado'), true); goToField(STEP.INFO, '#bl-investment-step1'); return; }
    if (!clientName) { showToast(t('Ingresa el nombre del cliente'), true); goToField(STEP.INFO, '#bl-client-step1'); return; }
    if (flow.requiresAdServerFields && (!profileId || !advertiserId || !siteId)) { showToast(t('Selecciona Profile, Advertiser y Site en la Configuración inicial'), true); goToField(STEP.INFO, '#bl-market-step1'); return; }
    const groupValidation = validateGroups(true);
    if (!groupValidation.isValid) {
        if (groupValidation.hasReserved) {
            showToast(t('No es necesario agregar AdExposed o Control ya que funcionan por defecto'), true);
        } else {
            showToast(groupValidation.hasEmpty ? t('No se permiten grupos de audiencia con nombres vacíos') : t('No se pueden repetir los nombres de los grupos de audiencia'), true);
        }
        goToField(STEP.INFO, 'audiences');
        return;
    }

    const qValidation = validateQuestionsAndAnswers(true);
    if (!qValidation.isValid) {
        showToast(qValidation.errorMessage || t('Completa y valida las preguntas y respuestas'), true);
        if (qValidation.firstInvalidTarget) {
            goToField(STEP.QUESTIONS, qValidation.firstInvalidTarget);
        } else {
            goToStep(STEP.QUESTIONS);
        }
        return;
    }

    const btn = $('#btn-create');
    btn.disabled = true;
    btn.innerHTML = `<div class="spinner"></div> ${t('Creando & Cargando...')}`;

    // 0. Iniciar Stepper Interactivo con IA en el Overlay
    initAIStepper();

    let isSuccess = false;
    let sheetId = null;

    try {
        // ==========================================
        // PASO 1: Creación en la Plataforma
        // ==========================================
        setAIStep(1, 'active', t('Configurando Workspace en Google Drive...'));
        updateAIProgress(12);

        try {
            const res = await fetch('/api/brandlift/automate-sheet', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
                },
                body: JSON.stringify({ market, campaign_name: campaignNameStep1, client_name: clientName })
            });
            const data = await res.json();
            if (!res.ok || !data.success) {
                throw new Error(data.message || t('Error desconocido al configurar Workspace'));
            }
            sheetId = data.sheet_id;
        } catch (sheetErr) {
            setAIStep(1, 'error', t('Error en Google Drive: :error', { error: sheetErr.message }));
            throw sheetErr;
        }

        setAIStep(1, 'active', t('Registrando estudio y preguntas en la base de datos...'));
        updateAIProgress(22);

        generateAndShowPreviews(sheetId);

        const questionsPayload = [];
        for (let i = 0; i < state.questionCount; i++) {
            const q = questionsData[i];
            questionsPayload.push({
                question_number: i + 1,
                question_text: q.question,
                answers: q.answers,
                creative_html: i === 0 ? (state.generatedCreatives[0]?.html || '') : null
            });
        }

        const storeRes = await fetch('/api/brandlift/store', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                platform: state.platform,
                market: market,
                campaign_name: campaignNameStep1,
                campaign_objective: $('#bl-campaign-objective-step1') ? $('#bl-campaign-objective-step1').value.trim() : null,
                question_count: state.questionCount,
                creative_width: state.selectedSize.width,
                creative_height: state.selectedSize.height,
                client_name: clientName,
                audiences: state.groups.map(g => g.name.trim()).filter(n => n.length > 0),
                dps_tags: state.dpsSelections,
                sheet_id: sheetId,
                end_date: endDateStep1,
                investment: investmentStep1,
                cm360_site_id: siteId || null,
                cm360_profile_id: profileId || null,
                cm360_advertiser_id: advertiserId || null,
                theme_colors: state.theme,
                questions: questionsPayload,
                creatives: state.generatedCreatives.map((variant, idx) => ({
                    question_number: idx + 1,
                    variant_key: variant.key,
                    html: variant.html
                }))
            })
        });
        const storeData = await storeRes.json();
        if (!storeRes.ok || !storeData.success) {
            setAIStep(1, 'error', storeData.message || t('Error al registrar en base de datos'));
            throw new Error(storeData.message || t('Error al registrar en base de datos'));
        }
        state.studyId = storeData.study_id;

        setAIStep(1, 'completed', t('Workspace y plataforma registrados correctamente.'));
        updateAIProgress(35);

        // ==========================================
        // PASO 2: Generación de Creativos & Backup
        // ==========================================
        setAIStep(2, 'active', t('Compilando creativos HTML5 interactivos...'));
        updateAIProgress(42);

        updateVariantCount();
        if (state.tagTypes.length === 0) {
            throw new Error(t('Selecciona al menos un tipo de tag (Ad_Exposed o Control)'));
        }

        generateAndShowPreviews(sheetId);

        let backupImageBase64 = null;
        if (flow.needsBackupImage) {
            setAIStep(2, 'active', t('Generando captura de pantalla de seguridad (Backup)...'));
            updateAIProgress(52);
            backupImageBase64 = await captureBackupImage();
        }

        setAIStep(2, 'completed', flow.needsBackupImage ? t('Creativos HTML5 y Backup compilados.') : t('Creativos HTML5 compilados.'));
        updateAIProgress(60);

        // ==========================================
        // PASOS 3-4: Entrega según la plataforma elegida
        // ==========================================
        await flow.deliver({ market, profileId, advertiserId, siteId, backupImageBase64 });

        showToast(t('¡Proceso completado exitosamente!'));
        isSuccess = true;
        state.creationCompleted = true;

        // Pausa breve para visualizar el 100% completado en el stepper
        await new Promise(r => setTimeout(r, 1200));

    } catch (error) {
        console.error(error);
        showToast('' + (error.message || t('Error en el proceso de creación')), true);
        await new Promise(r => setTimeout(r, 1800));
    } finally {
        if (isSuccess) {
            btn.style.display = 'none';

            // El modal permanece abierto al terminar el proceso con el botón para finalizar
            showFooterActionsForPlatform();
        } else {
            btn.disabled = false;
            btn.innerHTML = `<span class="ripple"></span><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 5v14M5 12h14"/></svg> <span id="btn-create-text">${escapeHtml(flow.createLabel)}</span>`;
            $('#full-loading-overlay').classList.remove('active');
        }
        updateViewportHeight();
    }
});

// ===== DELIVERY: CM360 (trafficking + tags) =====
async function deliverToCm360({ market, profileId, advertiserId, siteId, backupImageBase64 }) {
    setAIStep(3, 'active', t('Creando Campaña, Placements, Creativos y Anuncios en CM360...'));
    updateAIProgress(72);

    const statusBar = $('#cm360-status');
    statusBar.className = 'status-bar visible loading';
    statusBar.innerHTML = `<div style="display:flex; align-items:center; gap:10px;"><div class="spinner"></div> ${t('Sincronizando con Google Campaign Manager 360...')}</div>`;

    const response = await fetch('/api/brandlift/push-to-cm360', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '', 'Accept': 'application/json' },
        body: JSON.stringify({
            profile_id: profileId,
            advertiser_id: advertiserId,
            site_id: siteId,
            market: market,
            client_name: $('#bl-client-step1').value.trim(),
            campaign_name: $('#bl-campaign-name-step1').value.trim(),
            end_date: $('#bl-end-date-step1').value,
            creative_name: 'Brandlift Creative',
            study_id: state.studyId || null,
            backup_image: backupImageBase64,
            creatives: state.generatedCreatives.map((variant, idx) => ({
                question_number: idx + 1,
                html: variant.html,
                width: state.selectedSize.width,
                height: state.selectedSize.height,
                variant_key: variant.key
            }))
        })
    });

    const data = await response.json();

    if (!response.ok || !data.success) {
        setAIStep(3, 'error', data.message || t('Error en CM360'));
        statusBar.className = 'status-bar visible error';
        let errorHtml = `<div style="display:flex; align-items:center; gap:8px;"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg> <strong>${data.message || 'Error al subir a CM360'}</strong></div>`;
        if (data.results && data.results.length > 0) {
            const failedResults = data.results.filter(r => r.status === 'error');
            if (failedResults.length > 0) {
                errorHtml += '<div style="margin-top:8px; font-size:12px; opacity:0.85;">';
                failedResults.forEach(r => {
                    errorHtml += `<div style="margin-top:4px; display:flex; align-items:center; gap:4px;"><span translate="no" class="material-symbols-outlined notranslate" style="font-size:14px; color:#ef4444;">error</span> <strong>Q${r.question_number}</strong> (${r.creative_name}): ${r.error}</div>`;
                });
                errorHtml += '</div>';
            }
        }
        statusBar.innerHTML = errorHtml;
        throw new Error(data.message || t('Error al sincronizar con CM360'));
    }

    setAIStep(3, 'completed', t('Elementos creados y vinculados en CM360 exitosamente.'));
    updateAIProgress(85);

    // ==========================================
    // PASO 4: Generación & Exportación de Tags
    // ==========================================
    setAIStep(4, 'active', t('Almacenando tags de medición y generando Excel...'));
    updateAIProgress(92);

    window.cm360TagsData = data.results;

    try {
        await fetch('/api/brandlift/store-tags', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
            },
            body: JSON.stringify({
                study_id: state.studyId,
                tags: data.results
            })
        });
    } catch (tagErr) {
        console.error('Error guardando tags generados en DB:', tagErr);
    }

    setAIStep(4, 'completed', t('Tags generados y listos para descargar.'));
    updateAIProgress(100);

    // Link de Campaña en CM360
    const campaignId = (data.results && data.results.find(r => r.campaign_id)?.campaign_id) || null;
    let cm360Url = '';
    if (campaignId) {
        const accountId = resolveAccountIdForMarket(market, profileId);
        cm360Url = `https://campaignmanager.google.com/trafficking/#/accounts/${accountId}/campaigns/${campaignId}/explorer?statuses=0;2`;
    }

    let successHtml = `
        <div style="display: flex; align-items: center; gap: 10px; width: 100%;">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#16a34a" stroke-width="2.5" style="flex-shrink: 0;"><polyline points="20 6 9 17 4 12"/></svg>
            <span style="font-weight: 600; color: #166534; font-size: 14px;">${t('Creativos subidos y tags generados exitosamente')}</span>
        </div>
    `;

    if (cm360Url) {
        successHtml += `
            <div style="margin-top: 12px; padding-top: 12px; border-top: 1px solid rgba(22, 101, 52, 0.15); width: 100%; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px;">
                <div style="display: flex; align-items: center; gap: 6px; font-size: 13px; color: #166534;">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/></svg>
                    <span>${t('Campaña en Campaign Manager:')}</span>
                </div>
                <a href="${cm360Url}" target="_blank" rel="noopener noreferrer" style="display: inline-flex; align-items: center; gap: 6px; font-size: 13px; font-weight: 700; color: #000050; background: #b0f467; padding: 7px 16px; border-radius: 8px; text-decoration: none; transition: all 0.2s ease; box-shadow: 0 1px 3px rgba(0,0,80,0.1);">
                    <span>${t('Abrir campaña en CM360')}</span>
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
                </a>
            </div>
        `;
    }

    statusBar.className = 'status-bar visible success';
    statusBar.innerHTML = successHtml;
}

// ===== DELIVERY: ZIP (no ad server integration) =====
async function deliverAsZip() {
    setAIStep(3, 'active', t('Empaquetando creativos HTML5 en ZIP...'));
    updateAIProgress(75);

    const statusBar = $('#cm360-status');
    const response = await fetch(`/api/brandlift/${state.studyId}/finalize-zip`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '', 'Accept': 'application/json' },
    });
    const data = await response.json().catch(() => ({}));

    if (!response.ok || !data.success) {
        const message = data.message || t('Error al generar el ZIP');
        setAIStep(3, 'error', message);
        statusBar.className = 'status-bar visible error';
        statusBar.innerHTML = `<div style="display:flex; align-items:center; gap:8px;"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg> <strong>${escapeHtml(message)}</strong></div>`;
        throw new Error(message);
    }

    setAIStep(3, 'completed', t(':count creativos empaquetados en ZIP.', { count: state.generatedCreatives.length }));
    updateAIProgress(88);

    setAIStep(4, 'active', t('Preparando la descarga del ZIP...'));
    state.zipDownloadUrl = data.download_url;
    downloadZip(state.zipDownloadUrl);
    setAIStep(4, 'completed', t('ZIP listo para descargar.'));
    updateAIProgress(100);

    statusBar.className = 'status-bar visible success';
    statusBar.innerHTML = `
        <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px; width: 100%;">
            <div style="display: flex; align-items: center; gap: 10px;">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#16a34a" stroke-width="2.5" style="flex-shrink: 0;"><polyline points="20 6 9 17 4 12"/></svg>
                <span style="font-weight: 600; color: #166534; font-size: 14px;">${t('Creativos empaquetados en ZIP exitosamente')}</span>
            </div>
            <a href="${escapeHtml(state.zipDownloadUrl)}" style="display: inline-flex; align-items: center; gap: 6px; font-size: 13px; font-weight: 700; color: #000050; background: #b0f467; padding: 7px 16px; border-radius: 8px; text-decoration: none;">
                <span translate="no" class="material-symbols-outlined notranslate" style="font-size: 16px;">folder_zip</span>
                <span>${t('Descargar ZIP')}</span>
            </a>
        </div>
    `;
}

function downloadZip(url) {
    if (!url) return;
    const link = document.createElement('a');
    link.href = url;
    link.rel = 'noopener';
    document.body.appendChild(link);
    link.click();
    link.remove();
}

// ===== BACKUP IMAGE (CM360 default backup creative) =====
async function captureBackupImage() {
    if (state.generatedCreatives.length === 0) return null;
    let backupImageBase64 = null;
    try {
        const captureContainer = document.createElement('div');
        captureContainer.style.cssText = `
            position: fixed; left: -9999px; top: 0; z-index: -1;
            width: ${state.selectedSize.width}px;
            height: ${state.selectedSize.height}px;
            overflow: hidden;
        `;

        const shadowHost = document.createElement('div');
        captureContainer.appendChild(shadowHost);
        document.body.appendChild(captureContainer);

        const parser = new DOMParser();
        const doc = parser.parseFromString(state.generatedCreatives[0].html, 'text/html');

        const renderDiv = document.createElement('div');
        renderDiv.style.cssText = `
            width: ${state.selectedSize.width}px;
            height: ${state.selectedSize.height}px;
            position: relative; overflow: hidden;
        `;

        doc.querySelectorAll('style').forEach(s => {
            const style = document.createElement('style');
            style.textContent = s.textContent;
            renderDiv.appendChild(style);
        });

        const bodyEl = doc.querySelector('body');
        const bodyWrapper = document.createElement('div');
        bodyWrapper.style.cssText = (bodyEl?.getAttribute('style') || '') + `; width: ${state.selectedSize.width}px; height: ${state.selectedSize.height}px; position: relative; overflow: hidden; margin: 0; padding: 0;`;
        bodyWrapper.innerHTML = bodyEl?.innerHTML || '';

        const screens = bodyWrapper.querySelectorAll('.screen');
        screens.forEach(screen => {
            if (screen.id === 'screen-q1') {
                screen.style.opacity = '1';
                screen.style.transform = 'scale(1)';
                screen.style.pointerEvents = 'auto';
            } else {
                screen.style.opacity = '0';
                screen.style.display = 'none';
            }
        });

        renderDiv.appendChild(bodyWrapper);
        captureContainer.appendChild(renderDiv);

        await new Promise(r => setTimeout(r, 450));

        const canvas = await html2canvas(renderDiv, {
            useCORS: true,
            width: state.selectedSize.width,
            height: state.selectedSize.height,
            scale: 1,
            backgroundColor: null,
            logging: false
        });
        backupImageBase64 = canvas.toDataURL('image/jpeg', 0.9);
        document.body.removeChild(captureContainer);
    } catch (e) {
        console.error('Error capturing backup image:', e);
    }
    return backupImageBase64;
}

function showFooterActionsForPlatform() {
    const footerActions = $('#ai-modal-footer-actions');
    if (!footerActions) return;

    const isZip = state.platform === 'zip';
    const zipBtn = $('#ai-modal-download-zip-btn');
    if (zipBtn) {
        zipBtn.style.display = isZip && state.zipDownloadUrl ? 'inline-flex' : 'none';
        zipBtn.href = state.zipDownloadUrl || '#';
    }
    ['#ai-modal-download-tags-btn', '#ai-modal-send-tags-btn'].forEach(sel => {
        const el = $(sel);
        if (el) el.style.display = state.platform === 'cm360' ? 'inline-flex' : 'none';
    });
    footerActions.style.display = 'flex';
}

// ===== PLATFORM SELECTION (STEP 1) =====
function applyPlatform(platform) {
    const flow = PLATFORM_FLOWS[platform];
    if (!flow) return;
    state.platform = platform;

    $$('[data-platform-only]').forEach(el => {
        el.hidden = !el.dataset.platformOnly.split(' ').includes(platform);
    });

    if (flow.fixedDsps) {
        $$('.dps-checkbox').forEach(cb => { cb.checked = flow.fixedDsps.includes(cb.value); });
    }

    Object.entries(flow.overlaySteps).forEach(([stepNum, [title, desc]]) => {
        const row = $(`#ai-step-${stepNum}`);
        if (!row) return;
        const titleEl = row.querySelector('.ai-step-title-text');
        const descEl = row.querySelector('.ai-step-desc');
        if (titleEl) titleEl.textContent = title;
        if (descEl) descEl.textContent = desc;
    });

    const createText = $('#btn-create-text');
    if (createText) createText.textContent = flow.createLabel;

    if (platform === 'cm360') {
        ensureCm360CatalogLoaded();
    }

    updateVariantCount();
    validateCurrentStep();
    updateViewportHeight();
}

$$('.platform-radio').forEach(radio => {
    radio.addEventListener('change', () => {
        if (radio.checked) applyPlatform(radio.value);
    });
});

function initPlatformSelection() {
    const checked = document.querySelector('.platform-radio:checked');
    if (checked) applyPlatform(checked.value);
}

// ===== VARIANT SWITCHING =====
function switchVariant(index) {
    state.activeVariantIndex = index;
    const variant = state.generatedCreatives[index];
    if (!variant) return;

    // Update active button
    $$('.variant-btn').forEach(b => b.classList.remove('active'));
    const activeBtn = document.querySelector(`.variant-btn[data-variant-index="${index}"]`);
    if (activeBtn) activeBtn.classList.add('active');

    // Update iframe preview only if HTML changed
    const container = $('#preview-content-1');
    const existingIframe = container.querySelector('iframe');

    if (existingIframe && existingIframe.dataset.lastHtml === variant.html) {
        // HTML hasn't changed, do not recreate iframe to preserve state!
        return;
    }

    container.innerHTML = '';
    container.classList.add('visible');
    const iframe = document.createElement('iframe');
    iframe.srcdoc = variant.html;
    iframe.dataset.lastHtml = variant.html;
    iframe.style.cssText = `border:none;width:${state.selectedSize.width}px;height:${state.selectedSize.height}px;border-radius:8px;box-shadow:0 8px 32px rgba(0,0,0,0.4);`;
    container.appendChild(iframe);

    // Reset and show nav controls
    window.currentPreviewStep = 0;
    $('#preview-nav-text').innerText = t('Pág :number', { number: 1 });
    $('#preview-nav-controls').style.display = 'flex';
    $('.btn-restart-preview').style.display = 'inline-flex';
}

window.navigatePreview = function(dir) {
    const f = document.querySelector('#preview-content-1 iframe');
    if (!f || !f.contentWindow) return;

    const totalQ = parseInt($('#bl-question-count').value) || 1;
    const maxScreens = totalQ + 1;

    window.currentPreviewStep = (window.currentPreviewStep || 0) + dir;
    if (window.currentPreviewStep < 0) window.currentPreviewStep = 0;
    if (window.currentPreviewStep >= maxScreens) window.currentPreviewStep = maxScreens - 1;

    let targetId = 'screen-q' + (window.currentPreviewStep + 1);
    if (window.currentPreviewStep === maxScreens - 1) {
        targetId = 'screen-thanks';
    }

    $('#preview-nav-text').innerText = (window.currentPreviewStep === maxScreens - 1) ? t('Final') : t('Pág :number', { number: window.currentPreviewStep + 1 });

    if (typeof f.contentWindow.showScreen === 'function') {
        f.contentWindow.showScreen(targetId);
    }
};
// ===== CM360 MULTI-MATRIX CONFIG & AUTO-FETCH LOGIC =====

(function syncInitialSingleMarketField() {
    const hiddenMarketEl = $('#bl-market-hidden-val');
    const marketSelectEl = $('#bl-market-step1');
    if (hiddenMarketEl && hiddenMarketEl.value && marketSelectEl && !marketSelectEl.value) {
        marketSelectEl.value = hiddenMarketEl.value;
    }
})();

const CM360_MATRICES = {
    MEX: {
        accountId: '936782',
        profileId: '11281445',
        accountKeywords: ['xaxis mexico', 'xaxis méxico', 'mexico', 'méxico']
    },
    DEFAULT: {
        accountId: '732535',
        profileId: '11193230',
        accountKeywords: ['xaxis latam', 'latam']
    }
};

window.cm360Profiles = [];
window.cm360Advertisers = [];
window.cm360Sites = [];
window.loadedAdvertisersProfileId = null;
window.loadedSitesProfileId = null;
window.loadingProfileId = null;
window.cm360MatrixLoading = false;
window.cm360LoadSeq = 0;
window.activeMatrixPromise = null;

function getSelectedMarketCode() {
    const sel = $('#bl-market-step1');
    const hidden = $('#bl-market-hidden-val');
    return ((sel && sel.value) || (hidden && hidden.value) || '').trim().toUpperCase();
}

function isMexicoMarket(marketCode) {
    return String(marketCode || '').trim().toUpperCase() === 'MEX';
}

function resolveAccountIdForMarket(marketCode, profileId = null) {
    if (profileId && Array.isArray(window.cm360Profiles) && window.cm360Profiles.length > 0) {
        const found = window.cm360Profiles.find(p => String(p.id) === String(profileId));
        if (found && found.accountId) {
            return String(found.accountId);
        }
    }
    if (String(profileId) === CM360_MATRICES.MEX.profileId) return CM360_MATRICES.MEX.accountId;
    if (String(profileId) === CM360_MATRICES.DEFAULT.profileId) return CM360_MATRICES.DEFAULT.accountId;
    return isMexicoMarket(marketCode) ? CM360_MATRICES.MEX.accountId : CM360_MATRICES.DEFAULT.accountId;
}

function resolveProfileIdForMarket(marketCode) {
    const profiles = Array.isArray(window.cm360Profiles) ? window.cm360Profiles : [];
    const targetCfg = isMexicoMarket(marketCode) ? CM360_MATRICES.MEX : CM360_MATRICES.DEFAULT;

    if (profiles.length === 0) {
        return targetCfg.profileId;
    }

    // 1. Exact Profile ID match (11281445 for Xaxis Mexico, 11193230 for Xaxis Latam)
    let match = profiles.find(p => String(p.id) === targetCfg.profileId);
    if (match) return String(match.id);

    // 2. Exact CM360 Account ID match (936782 for Xaxis Mexico, 732535 for Xaxis Latam)
    match = profiles.find(p => String(p.accountId) === targetCfg.accountId);
    if (match) return String(match.id);

    // 3. Account Name keyword match
    match = profiles.find(p => {
        const accName = String(p.accountName || '').toLowerCase();
        return targetCfg.accountKeywords.some(kw => accName.includes(kw));
    });
    if (match) return String(match.id);

    // 4. Fallback for non-Mexico: wmcs-campaign-tracker profile outside Mexico account
    if (!isMexicoMarket(marketCode)) {
        match = profiles.find(p => {
            const pName = String(p.name || '').toLowerCase();
            return String(p.accountId) !== CM360_MATRICES.MEX.accountId &&
                (pName.includes('wmcs-campaign-tracker') || pName.includes('wmcs campaign tracker'));
        });
        if (match) return String(match.id);
    }

    return String(profiles[0].id);
}

async function syncCm360MatrixForMarket({ resetSelection = false } = {}) {
    const market = getSelectedMarketCode();
    const profileSelect = $('#cm360-profile-id');
    const advSelect = $('#cm360-advertiser-id');
    const siteSelect = $('#cm360-site-id');

    if (resetSelection) {
        if (advSelect) advSelect.value = '';
        if (siteSelect) siteSelect.value = '';
        const clientEl = $('#bl-client-step1');
        if (clientEl) clientEl.value = '';

        if (window.EDIT_STUDY_DATA && String(window.EDIT_STUDY_DATA.market || '').toUpperCase() !== market) {
            window.EDIT_STUDY_DATA.cm360_advertiser_id = null;
            window.EDIT_STUDY_DATA.cm360_site_id = null;
        }
        updateAdvComboboxUi();
    }

    const targetProfileId = resolveProfileIdForMarket(market);
    if (!targetProfileId) return;

    if (profileSelect) {
        if (![...profileSelect.options].some(o => String(o.value) === String(targetProfileId))) {
            const tempOpt = document.createElement('option');
            tempOpt.value = String(targetProfileId);
            tempOpt.textContent = t('Perfil (:id)', { id: targetProfileId });
            profileSelect.appendChild(tempOpt);
        }
        profileSelect.value = String(targetProfileId);
    }

    const alreadyLoaded =
        window.loadedAdvertisersProfileId === String(targetProfileId) &&
        window.loadedSitesProfileId === String(targetProfileId);

    if (alreadyLoaded) {
        filterAdvertisers();
        filterSites();
        populateSummary();
        if (typeof validateCurrentStep === 'function') validateCurrentStep();
        return;
    }

    if (window.loadingProfileId === String(targetProfileId) && window.activeMatrixPromise) {
        return window.activeMatrixPromise;
    }

    const seq = ++window.cm360LoadSeq;
    window.loadingProfileId = String(targetProfileId);
    window.cm360MatrixLoading = true;
    window.cm360Advertisers = [];
    window.cm360Sites = [];
    window.loadedAdvertisersProfileId = null;
    window.loadedSitesProfileId = null;

    if (advSelect) {
        advSelect.innerHTML = `<option value="">${market ? t('Cargando anunciantes...') : t('Selecciona un mercado primero...')}</option>`;
        advSelect.disabled = true;
    }
    if (siteSelect) {
        siteSelect.innerHTML = `<option value="">${market ? t('Cargando sites...') : t('Selecciona un mercado primero...')}</option>`;
        siteSelect.disabled = true;
    }
    if (typeof validateCurrentStep === 'function') validateCurrentStep();
    updateAdvComboboxUi();

    window.activeMatrixPromise = Promise.all([
        loadAdvertisers(targetProfileId, seq),
        loadSites(targetProfileId, seq)
    ]).finally(() => {
        if (seq === window.cm360LoadSeq) {
            window.loadingProfileId = null;
            window.cm360MatrixLoading = false;
            updateAdvComboboxUi();
            if (typeof validateCurrentStep === 'function') validateCurrentStep();
        }
    });

    return window.activeMatrixPromise;
}

async function loadProfiles() {
    const profileSelect = $('#cm360-profile-id');
    const loader = $('#profile-loader');

    loader.style.display = 'inline';

    try {
        const res = await fetch('/api/cm360/profiles');
        const profiles = await res.json();

        profileSelect.innerHTML = `<option value="">${t('Selecciona un perfil...')}</option>`;
        if (res.ok && Array.isArray(profiles) && profiles.length > 0) {
            window.cm360Profiles = profiles;
            profiles.forEach(p => {
                const opt = document.createElement('option');
                opt.value = p.id;
                const accLabel = p.accountName ? `${p.accountName} — ` : '';
                opt.textContent = `${accLabel}${p.name} (${p.id})`;
                profileSelect.appendChild(opt);
            });

            await syncCm360MatrixForMarket({ resetSelection: false });
        } else {
            profileSelect.innerHTML = `<option value="">${t('No hay perfiles disponibles')}</option>`;
        }
    } catch (e) {
        console.error('Error fetching profiles', e);
        profileSelect.innerHTML = `<option value="">${t('Error cargando perfiles')}</option>`;
    } finally {
        loader.style.display = 'none';
    }
}

async function loadAdvertisers(profileId, seq) {
    const advSelect = $('#cm360-advertiser-id');
    const loader = $('#advertiser-loader');

    if (!profileId) return;

    loader.style.display = 'inline';

    try {
        const res = await fetch(`/api/cm360/advertisers/${profileId}`);
        const advertisers = await res.json();

        if (seq !== undefined && seq !== window.cm360LoadSeq) return;

        if (!res.ok || !Array.isArray(advertisers)) {
            throw new Error(advertisers?.error || t('Respuesta inválida de anunciantes'));
        }

        window.loadedAdvertisersProfileId = String(profileId);

        if (advertisers.length > 0) {
            window.cm360Advertisers = advertisers.sort((a, b) => (a.name || '').localeCompare(b.name || ''));
            filterAdvertisers(); // Filter based on current market selection
            if (window.cm360Sites && window.cm360Sites.length > 0) {
                filterSites();
            }
        } else {
            window.cm360Advertisers = [];
            window.eligibleAdvertisers = [];
            advSelect.innerHTML = `<option value="">${t('No hay anunciantes')}</option>`;
            updateAdvComboboxUi();
        }
    } catch (e) {
        if (seq !== undefined && seq !== window.cm360LoadSeq) return;
        console.error('Error fetching advertisers', e);
        window.eligibleAdvertisers = [];
        advSelect.innerHTML = `<option value="">${t('Error cargando anunciantes')}</option>`;
        updateAdvComboboxUi();
    } finally {
        if (seq === undefined || seq === window.cm360LoadSeq) {
            loader.style.display = 'none';
        }
    }
}

function parseClientName(advertiserName) {
    if (!advertiserName) return '';
    if (advertiserName.includes('|')) {
        const parts = advertiserName.split('|');
        return parts[parts.length - 1].trim();
    }
    const parts = advertiserName.split(/[_]/);
    if (parts.length > 1) {
        return parts[parts.length - 1].replace(/^\[TEST\]\s*/i, '').trim();
    }
    return advertiserName.trim();
}

function filterAdvertisers() {
    const advSelect = $('#cm360-advertiser-id');
    const market = getSelectedMarketCode();

    if (!market) {
        window.eligibleAdvertisers = [];
        advSelect.innerHTML = `<option value="">${t('Selecciona un mercado primero...')}</option>`;
        advSelect.disabled = true;
        updateAdvComboboxUi();
        return;
    }

    if (!window.cm360Advertisers || window.cm360Advertisers.length === 0) {
        window.eligibleAdvertisers = [];
        if (!window.cm360MatrixLoading) {
            advSelect.innerHTML = `<option value="">${t('No se encontraron anunciantes para :market', { market })}</option>`;
            advSelect.disabled = false;
            updateAdvComboboxUi();
        }
        return;
    }

    const previousAdvId = advSelect.value ? String(advSelect.value) : '';
    advSelect.innerHTML = `<option value="">${t('Selecciona un anunciante...')}</option>`;

    let filteredCount = 0;

    window.eligibleAdvertisers = [];

    if (isMexicoMarket(market)) {
        // Matriz Xaxis Mexico (936782): extraer TODOS los clientes sin filtrar por prefijo de país
        window.cm360Advertisers.forEach(a => {
            const opt = document.createElement('option');
            opt.value = a.id;
            opt.textContent = `${a.name} (${a.id})`;
            advSelect.appendChild(opt);
            filteredCount++;
            window.eligibleAdvertisers.push({
                id: String(a.id),
                name: a.name || '',
                subaccountId: a.subaccountId || null,
                text: `${a.name} (${a.id})`
            });
        });
    } else {
        const marketAliases = {
            'PE': ['PE', 'PER', 'XAXPE', 'PERU', 'PERÚ'],
            'PRI': ['PRI', 'PR', 'XAXPR', 'PUERTO RICO'],
            'ARG': ['ARG', 'AR', 'XAXAR', 'ARGENTINA'],
            'MIA': ['MIA', 'MSMIA', 'MIAMI'],
            'MEX': ['MEX', 'MX', 'XAXMEX', 'MEXICO', 'MÉXICO'],
            'CHL': ['CHL', 'CL', 'XAXCL', 'CHILE'],
            'COL': ['COL', 'CO', 'XAXCO', 'COLOMBIA'],
            'ECU': ['ECU', 'EC', 'XAXEC', 'ECUADOR']
        };

        const aliases = marketAliases[market] || [market];

        window.cm360Advertisers.forEach(a => {
            const nameUpper = (a.name || '').toUpperCase();
            const matches = aliases.some(alias => {
                if (nameUpper.startsWith(alias)) return true;
                const regex = new RegExp(`(^|[\\s_\\|\\-\\[\\(])${alias}([\\s_\\|\\-\\]\\)]|$)`, 'i');
                return regex.test(nameUpper);
            });

            if (matches) {
                const opt = document.createElement('option');
                opt.value = a.id;
                opt.textContent = `${a.name} (${a.id})`;
                advSelect.appendChild(opt);
                filteredCount++;
                window.eligibleAdvertisers.push({
                    id: String(a.id),
                    name: a.name || '',
                    subaccountId: a.subaccountId || null,
                    text: `${a.name} (${a.id})`
                });
            }
        });
    }

    // Restore previously selected advertiser if still valid in this matrix/market
    if (previousAdvId && [...advSelect.options].some(o => String(o.value) === previousAdvId)) {
        advSelect.value = previousAdvId;
    }

    // In edit mode or existing study data, ensure the pre-saved advertiser is available and selected
    if (!advSelect.value && window.EDIT_STUDY_DATA && (!window.EDIT_STUDY_DATA.market || String(window.EDIT_STUDY_DATA.market).toUpperCase() === market)) {
        const editAdvId = window.EDIT_STUDY_DATA.cm360_advertiser_id ? String(window.EDIT_STUDY_DATA.cm360_advertiser_id) : null;
        const editClient = (window.EDIT_STUDY_DATA.client_name || '').trim().toLowerCase();

        let matchedOpt = null;

        if (editAdvId) {
            matchedOpt = [...advSelect.options].find(o => o.value === editAdvId);
            // If not in the filtered list but exists in all advertisers, add it
            if (!matchedOpt) {
                const fullAdv = window.cm360Advertisers.find(a => String(a.id) === editAdvId);
                if (fullAdv) {
                    matchedOpt = document.createElement('option');
                    matchedOpt.value = fullAdv.id;
                    matchedOpt.textContent = `${fullAdv.name} (${fullAdv.id})`;
                    advSelect.appendChild(matchedOpt);
                    filteredCount++;
                }
            }
        }

        // Fallback: match by client_name
        if (!matchedOpt && editClient) {
            matchedOpt = [...advSelect.options].find(o => o.textContent.toLowerCase().includes(editClient));
            if (!matchedOpt) {
                const fullAdv = window.cm360Advertisers.find(a => (a.name || '').toLowerCase().includes(editClient));
                if (fullAdv) {
                    matchedOpt = document.createElement('option');
                    matchedOpt.value = fullAdv.id;
                    matchedOpt.textContent = `${fullAdv.name} (${fullAdv.id})`;
                    advSelect.appendChild(matchedOpt);
                    filteredCount++;
                }
            }
        }

        if (matchedOpt) {
            advSelect.value = matchedOpt.value;
            const selectedAdv = window.cm360Advertisers.find(a => String(a.id) === matchedOpt.value);
            if (selectedAdv) {
                const parsedName = parseClientName(selectedAdv.name);
                if (parsedName) $('#bl-client-step1').value = parsedName;
            }
        }
    }

    if (filteredCount === 0) {
        advSelect.innerHTML = `<option value="">${t('No se encontraron anunciantes para :market', { market })}</option>`;
    }
    advSelect.disabled = false;
    updateAdvComboboxUi();
    if (typeof validateCurrentStep === 'function') validateCurrentStep();
}

async function loadSites(profileId, seq) {
    const siteSelect = $('#cm360-site-id');
    const loader = $('#site-loader');

    if (!profileId) return;

    loader.style.display = 'inline';

    try {
        const res = await fetch(`/api/cm360/sites/${profileId}`);
        const sites = await res.json();

        if (seq !== undefined && seq !== window.cm360LoadSeq) return;

        if (!res.ok || !Array.isArray(sites)) {
            throw new Error(sites?.error || t('Respuesta inválida de sites'));
        }

        window.loadedSitesProfileId = String(profileId);

        if (sites.length > 0) {
            window.cm360Sites = sites.sort((a, b) => (a.name || '').localeCompare(b.name || ''));
            filterSites();
        } else {
            window.cm360Sites = [];
            siteSelect.innerHTML = `<option value="">${t('No hay sites disponibles')}</option>`;
        }
    } catch (e) {
        if (seq !== undefined && seq !== window.cm360LoadSeq) return;
        console.error('Error fetching sites', e);
        siteSelect.innerHTML = `<option value="">${t('Error cargando sites')}</option>`;
    } finally {
        if (seq === undefined || seq === window.cm360LoadSeq) {
            loader.style.display = 'none';
        }
    }
}

function filterSites() {
    const siteSelect = $('#cm360-site-id');
    const marketSelect = $('#bl-market-step1');
    const marketVal = getSelectedMarketCode();
    const advSelect = $('#cm360-advertiser-id');
    const advId = advSelect ? advSelect.value : null;

    if (!marketVal) {
        siteSelect.innerHTML = `<option value="">${t('Selecciona un mercado primero...')}</option>`;
        siteSelect.disabled = true;
        return;
    }

    if (!window.cm360Sites || window.cm360Sites.length === 0) return;

    const selectedOption = marketSelect ? marketSelect.options[marketSelect.selectedIndex] : null;
    const countryName = selectedOption ? (selectedOption.getAttribute('data-country') || '') : (isMexicoMarket(marketVal) ? 'Mexico' : '');

    let targetSiteName = `Xaxis ${countryName}`.toLowerCase();
    if (marketVal === 'PE') {
        targetSiteName = 'adwords';
    } else if (marketVal === 'ARG') {
        targetSiteName = 'xaxis_argentina';
    }

    const selectedAdv = advId && window.cm360Advertisers ? window.cm360Advertisers.find(a => String(a.id) === String(advId)) : null;
    const hasSubaccount = selectedAdv && selectedAdv.subaccountId;

    siteSelect.innerHTML = `<option value="">${t('Selecciona un site...')}</option>`;

    let foundMatchId = null;

    // Respect CM360 subaccount vs root-account site compatibility
    let eligibleSites = window.cm360Sites;
    if (hasSubaccount) {
        const subaccountSites = window.cm360Sites.filter(s => String(s.subaccountId) === String(selectedAdv.subaccountId));
        if (subaccountSites.length > 0) {
            eligibleSites = subaccountSites;
        }
    } else {
        const rootSites = window.cm360Sites.filter(s => !s.subaccountId);
        if (rootSites.length > 0) {
            eligibleSites = rootSites;
        }
    }

    eligibleSites.forEach(s => {
        const opt = document.createElement('option');
        opt.value = s.id;
        opt.textContent = `${s.name} (${s.id})`;
        siteSelect.appendChild(opt);

        // Matching logic:
        if (!foundMatchId) {
            const sNameLower = (s.name || '').toLowerCase();
            if (targetSiteName && sNameLower.includes(targetSiteName)) {
                foundMatchId = s.id;
            } else if (isMexicoMarket(marketVal) && (sNameLower.includes('xaxis_mexico') || sNameLower.includes('xaxis mx') || sNameLower.includes('xaxis méxico'))) {
                foundMatchId = s.id;
            } else if (hasSubaccount && sNameLower.includes('xaxis')) {
                foundMatchId = s.id;
            }
        }
    });

    // Secondary preference: any Xaxis site in the eligible list, then first available site in the matrix
    if (!foundMatchId && eligibleSites.length > 0) {
        const xaxisSite = eligibleSites.find(s => (s.name || '').toLowerCase().includes('xaxis'));
        foundMatchId = xaxisSite ? xaxisSite.id : eligibleSites[0].id;
    }

    if (window.EDIT_STUDY_DATA && window.EDIT_STUDY_DATA.cm360_site_id && (!window.EDIT_STUDY_DATA.market || String(window.EDIT_STUDY_DATA.market).toUpperCase() === marketVal)) {
        const editSiteId = String(window.EDIT_STUDY_DATA.cm360_site_id);
        if ([...siteSelect.options].some(o => o.value === editSiteId)) {
            foundMatchId = editSiteId;
        }
    }

    if (foundMatchId) {
        siteSelect.value = foundMatchId;
    }

    siteSelect.disabled = false;
    if (typeof validateCurrentStep === 'function') validateCurrentStep();
}

$('#cm360-advertiser-id').addEventListener('change', (e) => {
    const advId = e.target.value;
    if (!advId) {
        $('#bl-client-step1').value = '';
        updateAdvComboboxUi();
        filterSites();
        populateSummary();
        validateCurrentStep();
        return;
    }

    const adv = window.cm360Advertisers.find(a => String(a.id) === String(advId));
    if (adv) {
        const clientName = parseClientName(adv.name);
        if (clientName) {
            $('#bl-client-step1').value = clientName;
        }
        updateAdvComboboxUi();
        filterSites();
        populateSummary();
        validateCurrentStep();
    }
});

// ===== FILTERABLE ADVERTISER DROPDOWN LOGIC =====
let highlightedAdvIndex = -1;

function getAdvSearchInput() {
    return $('#cm360-advertiser-search');
}
function getAdvDropdown() {
    return $('#cm360-adv-dropdown');
}

function updateAdvComboboxUi() {
    const searchInput = getAdvSearchInput();
    const advSelect = $('#cm360-advertiser-id');
    const market = getSelectedMarketCode();

    if (!searchInput) return;

    if (!market) {
        searchInput.disabled = true;
        searchInput.value = '';
        searchInput.placeholder = t('Selecciona un mercado primero...');
        closeAdvDropdown();
        return;
    }

    if (window.cm360MatrixLoading) {
        searchInput.disabled = true;
        searchInput.value = '';
        searchInput.placeholder = t('Cargando anunciantes...');
        closeAdvDropdown();
        return;
    }

    if (!window.eligibleAdvertisers || window.eligibleAdvertisers.length === 0) {
        searchInput.disabled = false;
        searchInput.value = '';
        searchInput.placeholder = t('No se encontraron anunciantes para :market', { market });
        closeAdvDropdown();
        return;
    }

    searchInput.disabled = false;
    searchInput.placeholder = t('Selecciona un anunciante...');

    const currentVal = advSelect ? advSelect.value : '';
    if (currentVal) {
        const found = window.eligibleAdvertisers.find(a => String(a.id) === String(currentVal)) ||
                      (window.cm360Advertisers || []).find(a => String(a.id) === String(currentVal));
        searchInput.value = found ? `${found.name} (${found.id})` : '';
    } else {
        searchInput.value = '';
    }

    const dropdown = getAdvDropdown();
    if (dropdown && dropdown.style.display === 'block') {
        renderAdvDropdown('');
    }
}

function renderAdvDropdown(filterTerm = '') {
    const dropdown = getAdvDropdown();
    if (!dropdown) return;

    const advSelect = $('#cm360-advertiser-id');
    const currentAdvId = advSelect ? String(advSelect.value || '') : '';
    const query = String(filterTerm || '').toLowerCase().trim();

    let filtered = window.eligibleAdvertisers || [];
    if (query) {
        filtered = filtered.filter(a => {
            const label = `${a.name || ''} (${a.id})`.toLowerCase();
            return label.includes(query);
        });
    }

    dropdown.innerHTML = '';

    // Default placeholder option at the top when no filter text is typed
    if (!query) {
        const defaultOpt = document.createElement('div');
        defaultOpt.className = 'adv-dropdown-item' + (!currentAdvId ? ' selected' : '');
        defaultOpt.dataset.advId = '';
        defaultOpt.textContent = t('Selecciona un anunciante...');
        defaultOpt.addEventListener('mousedown', (e) => {
            e.preventDefault();
            selectAdvFromCombobox('');
        });
        dropdown.appendChild(defaultOpt);
    }

    if (filtered.length === 0) {
        const emptyEl = document.createElement('div');
        emptyEl.className = 'adv-dropdown-empty';
        emptyEl.textContent = t('No se encontraron anunciantes para ":term"', { term: filterTerm });
        dropdown.appendChild(emptyEl);
        return;
    }

    filtered.forEach((a, idx) => {
        const item = document.createElement('div');
        const isSelected = String(a.id) === currentAdvId;
        let cls = 'adv-dropdown-item';
        if (isSelected) cls += ' selected';
        if (idx === highlightedAdvIndex) cls += ' highlighted';
        item.className = cls;
        item.dataset.advId = String(a.id);
        item.textContent = `${a.name} (${a.id})`;

        item.addEventListener('mousedown', (e) => {
            e.preventDefault();
            selectAdvFromCombobox(String(a.id));
        });

        dropdown.appendChild(item);
    });

    const targetItem = dropdown.querySelector('.adv-dropdown-item.highlighted') || dropdown.querySelector('.adv-dropdown-item.selected');
    if (targetItem) {
        targetItem.scrollIntoView({ block: 'nearest' });
    }
}

function openAdvDropdown(filterTerm = '') {
    const searchInput = getAdvSearchInput();
    if (!searchInput || searchInput.disabled) return;
    const dropdown = getAdvDropdown();
    if (!dropdown) return;

    highlightedAdvIndex = -1;
    renderAdvDropdown(filterTerm);
    dropdown.style.display = 'block';
}

function closeAdvDropdown() {
    const dropdown = getAdvDropdown();
    if (dropdown) dropdown.style.display = 'none';
    highlightedAdvIndex = -1;
}

function selectAdvFromCombobox(advId) {
    const advSelect = $('#cm360-advertiser-id');
    const searchInput = getAdvSearchInput();

    const adv = advId ? (window.cm360Advertisers || []).find(a => String(a.id) === String(advId)) : null;
    if (adv) {
        if (advSelect) advSelect.value = String(adv.id);
        if (searchInput) searchInput.value = `${adv.name} (${adv.id})`;
    } else {
        if (advSelect) advSelect.value = '';
        if (searchInput) searchInput.value = '';
    }

    closeAdvDropdown();
    if (advSelect) {
        advSelect.dispatchEvent(new Event('change'));
    }
}

(function initAdvComboboxListeners() {
    const searchInput = $('#cm360-advertiser-search');
    const comboboxWrapper = $('#adv-combobox-wrapper');

    if (!searchInput) return;

    // Clicking or focusing opens the full dropdown list of all advertisers immediately
    searchInput.addEventListener('focus', () => {
        searchInput.select();
        openAdvDropdown('');
    });

    searchInput.addEventListener('click', () => {
        const dropdown = getAdvDropdown();
        if (dropdown && dropdown.style.display !== 'block') {
            searchInput.select();
            openAdvDropdown('');
        }
    });

    // Typing filters the options in the open dropdown list live
    searchInput.addEventListener('input', (e) => {
        openAdvDropdown(e.target.value);
    });

    searchInput.addEventListener('keydown', (e) => {
        const dropdown = getAdvDropdown();
        const isOpen = dropdown && dropdown.style.display === 'block';

        if (e.key === 'ArrowDown') {
            e.preventDefault();
            if (!isOpen) {
                openAdvDropdown('');
                return;
            }
            const items = dropdown.querySelectorAll('.adv-dropdown-item');
            if (items.length > 0) {
                highlightedAdvIndex = (highlightedAdvIndex + 1) % items.length;
                items.forEach((item, idx) => item.classList.toggle('highlighted', idx === highlightedAdvIndex));
                items[highlightedAdvIndex]?.scrollIntoView({ block: 'nearest' });
            }
        } else if (e.key === 'ArrowUp') {
            e.preventDefault();
            if (!isOpen) {
                openAdvDropdown('');
                return;
            }
            const items = dropdown.querySelectorAll('.adv-dropdown-item');
            if (items.length > 0) {
                highlightedAdvIndex = (highlightedAdvIndex - 1 + items.length) % items.length;
                items.forEach((item, idx) => item.classList.toggle('highlighted', idx === highlightedAdvIndex));
                items[highlightedAdvIndex]?.scrollIntoView({ block: 'nearest' });
            }
        } else if (e.key === 'Enter') {
            if (isOpen) {
                e.preventDefault();
                const items = dropdown.querySelectorAll('.adv-dropdown-item[data-adv-id]');
                if (highlightedAdvIndex >= 0 && items[highlightedAdvIndex]) {
                    selectAdvFromCombobox(items[highlightedAdvIndex].dataset.advId);
                } else {
                    const nonEmptyItems = [...items].filter(el => el.dataset.advId !== '');
                    if (nonEmptyItems.length === 1) {
                        selectAdvFromCombobox(nonEmptyItems[0].dataset.advId);
                    }
                }
            }
        } else if (e.key === 'Escape') {
            closeAdvDropdown();
        }
    });

    searchInput.addEventListener('blur', () => {
        setTimeout(() => {
            const advSelect = $('#cm360-advertiser-id');
            const currentVal = advSelect ? advSelect.value : '';
            const typed = searchInput.value.trim();

            if (!typed) {
                if (currentVal) {
                    selectAdvFromCombobox('');
                }
                closeAdvDropdown();
                return;
            }

            if (currentVal) {
                const found = (window.cm360Advertisers || []).find(a => String(a.id) === String(currentVal));
                if (found) {
                    searchInput.value = `${found.name} (${found.id})`;
                }
            } else {
                const exactMatch = (window.eligibleAdvertisers || []).find(a =>
                    (a.name || '').toLowerCase() === typed.toLowerCase() ||
                    String(a.id) === typed ||
                    `${a.name} (${a.id})`.toLowerCase() === typed.toLowerCase()
                );
                if (exactMatch) {
                    selectAdvFromCombobox(exactMatch.id);
                    return;
                }
                searchInput.value = '';
            }
            closeAdvDropdown();
        }, 150);
    });

    document.addEventListener('click', (e) => {
        if (comboboxWrapper && !comboboxWrapper.contains(e.target)) {
            closeAdvDropdown();
        }
    });
})();

$('#cm360-profile-id').addEventListener('change', (e) => {
    const manualProfileId = e.target.value;
    const seq = ++window.cm360LoadSeq;
    loadAdvertisers(manualProfileId, seq);
    loadSites(manualProfileId, seq);
});

// The CM360 catalog is only fetched once the user picks CM360 as destination.
let cm360CatalogRequested = false;
function ensureCm360CatalogLoaded() {
    if (cm360CatalogRequested) return;
    cm360CatalogRequested = true;
    loadProfiles();
}



// ===== DOWNLOAD CM360 TAGS AS EXCEL (CSV) =====
function downloadExcelTags(tagsData, market, client, campaignName) {
    if (!tagsData || tagsData.length === 0) return;

    const dataForExcel = [];
    dataForExcel.push(["Placement", "Placement ID", "Ad", "Ad ID", "Creative", "Creative ID", "Creative Type", "Tag Format", "Tag"]);

    tagsData.forEach(r => {
        if (r.ad_tags && r.ad_tags.length > 0) {
            r.ad_tags.forEach(tag => {
                const tagString = tag.impression_tag || tag.click_tag || '';
                const placementName = r.creative_name || '';
                const adName = r.creative_name || '';
                const creativeName = r.creative_name || '';
                const creativeId = r.creative_id || '';
                const placementId = r.placement_id || '';
                const adId = r.ad_id || '';
                const creativeType = 'HTML5_BANNER';
                const tagFormat = tag.format || 'PLACEMENT_TAG_IFRAME_JAVASCRIPT';

                dataForExcel.push([
                    placementName, placementId, adName, adId, creativeName, creativeId, creativeType, tagFormat, tagString
                ]);
            });
        }
    });

    const ws = XLSX.utils.aoa_to_sheet(dataForExcel);

    // Add styles for headers and wrapping
    const range = XLSX.utils.decode_range(ws['!ref']);
    for (let R = range.s.r; R <= range.e.r; ++R) {
        for (let C = range.s.c; C <= range.e.c; ++C) {
            const cellRef = XLSX.utils.encode_cell({r: R, c: C});
            if (!ws[cellRef]) continue;

            const cellStyle = {
                font: { sz: 11, name: 'Calibri' },
                alignment: { vertical: 'top' },
                border: {
                    top: { style: 'thin', color: { rgb: "E0E0E0" } },
                    bottom: { style: 'thin', color: { rgb: "E0E0E0" } },
                    left: { style: 'thin', color: { rgb: "E0E0E0" } },
                    right: { style: 'thin', color: { rgb: "E0E0E0" } }
                }
            };

            if (R === 0) {
                cellStyle.font.bold = true;
                cellStyle.fill = { fgColor: { rgb: "F0F0F0" } };
            }

            if (C === 8) { // Tag column
                cellStyle.alignment.wrapText = true;
            }

            ws[cellRef].s = cellStyle;
        }
    }

    // Define column widths
    ws['!cols'] = [
        { wch: 35 }, // Placement
        { wch: 15 }, // Placement ID
        { wch: 35 }, // Ad
        { wch: 15 }, // Ad ID
        { wch: 35 }, // Creative
        { wch: 15 }, // Creative ID
        { wch: 18 }, // Creative Type
        { wch: 35 }, // Tag Format
        { wch: 90 }  // Tag
    ];

    const wb = XLSX.utils.book_new();
    XLSX.utils.book_append_sheet(wb, ws, "Tags");

    market = market || '';
    client = client ? client.trim() : '';
    campaignName = campaignName ? campaignName.trim() : 'Brandlift';
    const year = new Date().getFullYear();
    const month = String(new Date().getMonth() + 1).padStart(2, '0');
    const fileName = `${year}_${month}_WMSCSLATAM_${market}_${client.replace(/\s+/g,'_')}_${campaignName}_Tags_brandlift_b`;

    XLSX.writeFile(wb, `${fileName}.xlsx`);
}

$('#btn-download-excel-tags')?.addEventListener('click', () => {
    downloadExcelTags(
        window.cm360TagsData,
        $('#bl-market-step1').value,
        $('#bl-client-step1').value,
        $('#bl-campaign-name-step1').value
    );
});

// ===== THEME TOGGLE =====
function regenerateThemeFast() {
    if (!state.creativesGenerated) return;

    const questionsData = [];
    for (let i = 1; i <= state.questionCount; i++) {
        questionsData.push(getQuestionData(i));
    }
    const market = $('#bl-market-step1').value;
    const campaignNameStep1 = $('#bl-campaign-name-step1').value.trim();
    const sheetOption = document.querySelector('input[name="sheet-option"]:checked')?.value || 'manual';
    const sheetId = sheetOption === 'manual' ? ($('#bl-sheet-id')?.value?.trim() || '') : (window.EDIT_STUDY_DATA?.sheet_id || '');

    state.generatedCreatives.forEach(variant => {
        const isClickEvent = ['TTD', 'Sonata', 'Amazon'].includes(variant.dps);
        const clickUrl = isClickEvent ? 'https://www.wppmedia.com/es' : '';
        variant.html = generateCreativeHTML(
            questionsData,
            state.selectedSize.width,
            state.selectedSize.height,
            sheetId,
            campaignNameStep1,
            market,
            variant.groupName,
            variant.tagType,
            clickUrl,
            state.theme
        );
    });

    // Update the iframe directly
    switchVariant(state.activeVariantIndex);
}

$('#theme-dark').addEventListener('click', () => {
    state.theme = 'dark';
    $('#theme-dark').style.background = 'var(--wpp-navy)';
    $('#theme-dark').style.color = 'white';
    $('#theme-light').style.background = 'transparent';
    $('#theme-light').style.color = 'var(--text-secondary)';
    regenerateThemeFast();
});

$('#theme-light').addEventListener('click', () => {
    state.theme = 'light';
    $('#theme-light').style.background = 'var(--wpp-navy)';
    $('#theme-light').style.color = 'white';
    $('#theme-dark').style.background = 'transparent';
    $('#theme-dark').style.color = 'var(--text-secondary)';
    regenerateThemeFast();
});

// Initialize height on load
window.addEventListener('load', () => {
    initPlatformSelection();
    updateViewportHeight();
    initEditModeIfPresent();
});

window.addEventListener('message', function(event) {
    if (event.data === 'brandlift_finished') {
        document.querySelectorAll('.btn-restart-preview').forEach(btn => btn.style.display = 'inline-flex');
    }
});

function initEditModeIfPresent() {
    if (!window.EDIT_STUDY_DATA) return;
    const data = window.EDIT_STUDY_DATA;

    window.isInitializingEditMode = true;
    try {
        state.studyId = data.id;

        // Step 1 fields
        if (data.market) {
            const marketSel = $('#bl-market-step1');
            if (marketSel) {
                marketSel.value = data.market;
                marketSel.dispatchEvent(new Event('change'));
            }
        }

    if (data.campaign_name) {
        const campEl = $('#bl-campaign-name-step1');
        if (campEl) campEl.value = data.campaign_name;
    }

    if (data.campaign_objective) {
        const objEl = $('#bl-campaign-objective-step1');
        if (objEl) objEl.value = data.campaign_objective;
    }

    if (data.client_name) {
        const clientEl = $('#bl-client-step1');
        if (clientEl) clientEl.value = data.client_name;
    }

    if (data.investment) {
        const invEl = $('#bl-investment-step1');
        if (invEl) invEl.value = data.investment;
    }

    if (data.end_date) {
        const endEl = $('#bl-end-date-step1');
        const visualEl = $('#bl-end-date-visual');
        if (endEl) endEl.value = data.end_date;
        if (visualEl) {
            const [y, m, d] = data.end_date.split('-');
            visualEl.value = `${d}/${m}/${y}`;
        }
    }

    // DSP checkboxes
    if (Array.isArray(data.dps_tags) && data.dps_tags.length > 0) {
        const tagsLower = data.dps_tags.map(t => String(t).toLowerCase());
        ['dv360', 'ttd', 'sonata', 'amazon'].forEach(dsp => {
            const cb = $(`#dps-${dsp}`);
            if (cb) {
                cb.checked = tagsLower.includes(dsp);
            }
        });
    }

    // Audiences
    if (Array.isArray(data.audiences) && data.audiences.length > 0) {
        const container = $('#groups-container');
        if (container) {
            container.innerHTML = '';
            data.audiences.forEach((aud, idx) => {
                const groupItem = document.createElement('div');
                groupItem.className = 'group-item';
                groupItem.dataset.groupIndex = idx;
                groupItem.innerHTML = `
                    <input type="text" class="group-name-input" placeholder="${t('Nombre de audiencia...')}" value="${escapeHtml(aud)}" size="14">
                    <button type="button" class="btn-remove-group" title="${t('Eliminar audiencia')}"><span translate="no" class="material-symbols-outlined notranslate" style="font-size:16px;">close</span></button>
                `;
                container.appendChild(groupItem);
                setupGroupItem(groupItem);
            });
        }
    }

    // Question count
    if (data.question_count) {
        const qCount = parseInt(data.question_count, 10) || 1;
        state.questionCount = qCount;
        const qCountEl = $('#bl-question-count');
        if (qCountEl) {
            qCountEl.value = qCount;
            qCountEl.dispatchEvent(new Event('change'));
        }
    }

    // Questions & Answers
    if (Array.isArray(data.questions) && data.questions.length > 0) {
        data.questions.forEach((q, idx) => {
            const qNum = q.question_number || (idx + 1);
            const qInput = $(`#bl-question-${qNum}`);
            if (qInput) {
                qInput.value = q.question_text || q.question || '';
            }

            if (Array.isArray(q.answers) && q.answers.length > 0) {
                const ansContainer = $(`#answers-container-${qNum}`);
                if (ansContainer) {
                    ansContainer.innerHTML = '';
                    q.answers.forEach(ans => {
                        addAnswerInput(qNum, ans);
                    });
                }
            }
        });
    }

    // Theme
    if (data.theme_colors) {
        const themeVal = typeof data.theme_colors === 'string' ? data.theme_colors : (data.theme_colors.theme || 'dark');
        state.theme = themeVal;
        if (themeVal === 'light') {
            $('#theme-light')?.click();
        } else {
            $('#theme-dark')?.click();
        }
    }

    if (window.cm360Advertisers && window.cm360Advertisers.length > 0) {
        filterAdvertisers();
        filterSites();
    }

    updateVariantCount(false);
    validateQuestionsAndAnswers(false);
    if (state.platform) {
        goToStep(STEP.INFO, false, false);
    }
    validateCurrentStep();
    populateSummary();
    updateViewportHeight();

    } finally {
        window.isInitializingEditMode = false;
    }

    setTimeout(() => {
        if (window.cm360Advertisers && window.cm360Advertisers.length > 0) {
            filterAdvertisers();
            filterSites();
        }
        updateVariantCount(false);
        validateQuestionsAndAnswers(false);
        validateCurrentStep();
        populateSummary();
        updateViewportHeight();
    }, 300);
}
