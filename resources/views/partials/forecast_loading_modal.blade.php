{{-- Shared ML Forecasting Loading Modal Component --}}
<style>
.forecast-modal-overlay {
    position: fixed;
    top: 0; left: 0; right: 0; bottom: 0;
    background: rgba(15, 23, 42, 0.78);
    backdrop-filter: blur(8px);
    -webkit-backdrop-filter: blur(8px);
    z-index: 99999;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
    opacity: 0;
    pointer-events: none;
    transition: opacity 0.25s ease;
}
.forecast-modal-overlay.active {
    opacity: 1;
    pointer-events: auto;
}
.forecast-modal-box {
    background: #FFFFFF;
    border: 1px solid rgba(226, 232, 240, 0.9);
    border-radius: 18px;
    width: 100%;
    max-width: 440px;
    padding: 36px 32px 30px;
    text-align: center;
    box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.35);
    transform: scale(0.92) translateY(12px);
    transition: transform 0.28s cubic-bezier(0.16, 1, 0.3, 1);
    position: relative;
    overflow: hidden;
}
.forecast-modal-overlay.active .forecast-modal-box {
    transform: scale(1) translateY(0);
}

/* Spinner & Pulsing Rings */
.forecast-spinner-container {
    position: relative;
    width: 84px;
    height: 84px;
    margin: 0 auto 20px;
    display: flex;
    align-items: center;
    justify-content: center;
}
.forecast-ai-ripple {
    position: absolute;
    width: 100%;
    height: 100%;
    border-radius: 50%;
    background: rgba(0, 82, 255, 0.15);
    animation: forecastRipple 1.8s ease-out infinite;
}
.forecast-ai-ripple:nth-child(2) {
    animation-delay: 0.6s;
}
@keyframes forecastRipple {
    0% { transform: scale(0.7); opacity: 0.9; }
    100% { transform: scale(1.6); opacity: 0; }
}

.forecast-ai-icon {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    background: linear-gradient(135deg, #0052FF, #4D7CFF);
    color: #fff;
    font-size: 24px;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 8px 20px rgba(0, 82, 255, 0.35);
    position: relative;
    z-index: 2;
    animation: forecastPulse 2s ease-in-out infinite;
}
@keyframes forecastPulse {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.06); }
}

/* Status Icons */
.forecast-status-icon {
    width: 64px;
    height: 64px;
    border-radius: 50%;
    margin: 0 auto 18px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 28px;
    animation: popIn 0.35s cubic-bezier(0.175, 0.885, 0.32, 1.275);
}
@keyframes popIn {
    0% { transform: scale(0.4); opacity: 0; }
    100% { transform: scale(1); opacity: 1; }
}
.success-icon {
    background: rgba(22, 163, 74, 0.12);
    color: #16a34a;
    border: 2px solid rgba(22, 163, 74, 0.3);
}
.error-icon {
    background: rgba(220, 38, 38, 0.12);
    color: #dc2626;
    border: 2px solid rgba(220, 38, 38, 0.3);
}

.forecast-modal-title {
    font-size: 18px;
    font-weight: 800;
    color: #0F172A;
    margin-bottom: 8px;
    letter-spacing: -0.02em;
}
.forecast-modal-sub {
    font-size: 13.5px;
    color: #64748B;
    line-height: 1.5;
    margin: 0 0 20px;
}

/* Dynamic Steps */
.forecast-steps-indicator {
    background: #F8FAFC;
    border: 1px solid #E2E8F0;
    border-radius: 12px;
    padding: 12px 16px;
    text-align: left;
    display: flex;
    flex-direction: column;
    gap: 8px;
    font-size: 12.5px;
}
.forecast-step {
    display: flex;
    align-items: center;
    gap: 9px;
    color: #94A3B8;
    font-weight: 500;
    transition: all 0.2s ease;
}
.forecast-step.active {
    color: #0052FF;
    font-weight: 700;
}
.forecast-step.completed {
    color: #16a34a;
    font-weight: 600;
}
.forecast-step i {
    width: 14px;
    text-align: center;
    font-size: 13px;
}
</style>

<div id="forecast-loading-overlay" class="forecast-modal-overlay" aria-hidden="true">
    <div class="forecast-modal-box">
        <!-- 1. LOADING STATE -->
        <div id="f-state-loading">
            <div class="forecast-spinner-container">
                <div class="forecast-ai-ripple"></div>
                <div class="forecast-ai-ripple"></div>
                <div class="forecast-ai-icon">
                    <i class="fas fa-brain"></i>
                </div>
            </div>
            <h3 class="forecast-modal-title">Running Machine Learning Model</h3>
            <p class="forecast-modal-sub" id="f-loading-subtext">Executing Logistic Regression prediction algorithm...</p>

            <div class="forecast-steps-indicator">
                <div class="forecast-step active" id="f-step-1">
                    <i class="fas fa-circle-notch fa-spin"></i> Checking ML Engine Health (Port 8001)
                </div>
                <div class="forecast-step" id="f-step-2">
                    <i class="far fa-circle"></i> Extracting Grade Weights & Trends
                </div>
                <div class="forecast-step" id="f-step-3">
                    <i class="far fa-circle"></i> Computing Probabilities & At-Risk Flags
                </div>
            </div>
        </div>

        <!-- 2. SUCCESS STATE -->
        <div id="f-state-success" style="display:none;">
            <div class="forecast-status-icon success-icon">
                <i class="fas fa-check"></i>
            </div>
            <h3 class="forecast-modal-title" style="color:#16a34a;">Forecast Complete!</h3>
            <p class="forecast-modal-sub" id="f-success-message">Predictions generated and saved successfully.</p>
            <div style="margin-top:22px;display:flex;justify-content:center;gap:10px;">
                <button type="button" class="btn btn-primary" onclick="location.reload();">
                    <i class="fas fa-redo"></i> Refresh & View Results
                </button>
            </div>
        </div>

        <!-- 3. ERROR / FAIL STATE -->
        <div id="f-state-error" style="display:none;">
            <div class="forecast-status-icon error-icon">
                <i class="fas fa-exclamation-triangle"></i>
            </div>
            <h3 class="forecast-modal-title" style="color:#dc2626;">Forecasting Failed</h3>
            <p class="forecast-modal-sub" id="f-error-message">The Machine Learning service is currently offline or unreachable.</p>
            <div style="margin-top:22px;display:flex;justify-content:center;gap:10px;">
                <button type="button" class="btn btn-outline" onclick="closeForecastModal();">
                    <i class="fas fa-times"></i> Close
                </button>
            </div>
        </div>
    </div>
</div>

<script>
window.openForecastModal = function() {
    const overlay = document.getElementById('forecast-loading-overlay');
    if (!overlay) return;
    
    // Reset to Loading State
    document.getElementById('f-state-loading').style.display = 'block';
    document.getElementById('f-state-success').style.display = 'none';
    document.getElementById('f-state-error').style.display = 'none';

    // Reset steps
    setStepState('f-step-1', 'active', 'fa-circle-notch fa-spin');
    setStepState('f-step-2', 'pending', 'far fa-circle');
    setStepState('f-step-3', 'pending', 'far fa-circle');
    document.getElementById('f-loading-subtext').textContent = 'Connecting to Python ML Engine (Port 8001)...';

    overlay.classList.add('active');
};

window.closeForecastModal = function() {
    const overlay = document.getElementById('forecast-loading-overlay');
    if (overlay) overlay.classList.remove('active');
};

function setStepState(stepId, state, iconClass) {
    const el = document.getElementById(stepId);
    if (!el) return;
    el.className = 'forecast-step ' + state;
    const icon = el.querySelector('i');
    if (icon) icon.className = iconClass;
}

window.runForecastWithModal = async function(url, payload = {}) {
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';
    window.openForecastModal();

    // Step 1: Health & connect
    setTimeout(() => {
        setStepState('f-step-1', 'completed', 'fas fa-check-circle');
        setStepState('f-step-2', 'active', 'fa-circle-notch fa-spin');
        document.getElementById('f-loading-subtext').textContent = 'Extracting student assessment scores & quarterly weights...';
    }, 450);

    setTimeout(() => {
        setStepState('f-step-2', 'completed', 'fas fa-check-circle');
        setStepState('f-step-3', 'active', 'fa-circle-notch fa-spin');
        document.getElementById('f-loading-subtext').textContent = 'Evaluating risk probabilities with Logistic Regression model...';
    }, 900);

    function showError(statusLabel) {
        document.getElementById('f-state-loading').style.display = 'none';
        document.getElementById('f-state-error').style.display = 'block';
        document.getElementById('f-error-message').innerHTML =
            `<code style="background:#fef2f2;border:1px solid #fecaca;color:#dc2626;padding:5px 14px;border-radius:6px;font-size:15px;font-weight:700;font-family:'JetBrains Mono',monospace;letter-spacing:0.06em;">${statusLabel}</code>`;
    }

    try {
        const response = await fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
            },
            body: JSON.stringify(payload),
        });

        const data = await response.json().catch(() => ({}));

        if (response.ok && data.success) {
            setStepState('f-step-3', 'completed', 'fas fa-check-circle');
            
            setTimeout(() => {
                document.getElementById('f-state-loading').style.display = 'none';
                document.getElementById('f-state-success').style.display = 'block';
                document.getElementById('f-success-message').textContent = data.message || 'Forecast generated successfully!';

                // Auto reload after 1.8s
                setTimeout(() => {
                    location.reload();
                }, 1800);
            }, 500);
        } else {
            // HTTP error from Flask/Laravel — show compact status code
            setTimeout(() => showError(`HTTP ${response.status}`), 400);
        }
    } catch (err) {
        // Complete network failure — no response at all
        setTimeout(() => showError('No Response'), 400);
    }
};
</script>
