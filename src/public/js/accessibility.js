// ============================================
// SISTEMA DE ACCESIBILIDAD
// ============================================

class AccessibilitySystem {
    constructor() {
        this.currentZoom = 100;
        this.isDarkMode = false;
        this.isSignLanguage = false;
        this.isTTS = false;
        this.speechRate = 1;
        this.synth = window.speechSynthesis;
        this.utterance = null;

        this.init();
    }

    init() {
        this.loadSettings();
        this.createAccessibilityPanel();
        this.setupEventListeners();
        this.applySettings();
    }

    // ============================================
    // CREAR PANEL DE ACCESIBILIDAD
    // ============================================
    createAccessibilityPanel() {
        const panel = document.createElement('div');
        panel.className = 'accessibility-panel';
        panel.id = 'accessibilityPanel';
        panel.innerHTML = `
            <div class="panel-header">
                <h2>⚙️ Accesibilidad</h2>
                <p style="font-size: 12px; opacity: 0.9;">Personaliza tu experiencia</p>
            </div>
            
            <div class="panel-content">
                <!-- Modo Oscuro -->
                <div class="panel-section">
                    <h3>🌙 Tema</h3>
                    <div class="accessibility-option" onclick="accessibility.toggleDarkMode()">
                        <span>
                            <span id="themeIcon">☀️</span>
                            <span id="themeText">Modo Claro</span>
                        </span>
                        <div class="toggle-switch" id="darkModeToggle"></div>
                    </div>
                </div>
                
                <!-- Zoom -->
                <div class="panel-section">
                    <h3>🔍 Tamaño de Texto</h3>
                    <div class="zoom-control">
                        <button class="zoom-btn" onclick="accessibility.decreaseZoom()">-</button>
                        <span class="zoom-value" id="zoomValue">100%</span>
                        <button class="zoom-btn" onclick="accessibility.increaseZoom()">+</button>
                    </div>
                    <button class="btn btn-sm btn-secondary" style="width: 100%; margin-top: 10px;" 
                            onclick="accessibility.resetZoom()">
                        Restablecer
                    </button>
                </div>
                
                <!-- Lenguaje de Señas -->
                <div class="panel-section">
                    <h3>🤟 Lenguaje de Señas</h3>
                    <div class="accessibility-option" onclick="accessibility.toggleSignLanguage()">
                        <span>
                            <span>👋</span>
                            <span>Intérprete Virtual</span>
                        </span>
                        <div class="toggle-switch" id="signLanguageToggle"></div>
                    </div>
                    <p style="font-size: 11px; color: var(--text-secondary); margin-top: 10px;">
                        Muestra un avatar que traduce texto a lenguaje de señas
                    </p>
                </div>
                
                <!-- Texto a Voz -->
                <div class="panel-section">
                    <h3>🔊 Texto a Voz</h3>
                    <div class="accessibility-option" onclick="accessibility.toggleTTS()">
                        <span>
                            <span>🗣️</span>
                            <span>Lectura de Pantalla</span>
                        </span>
                        <div class="toggle-switch" id="ttsToggle"></div>
                    </div>
                    
                    <div class="speed-control" style="margin-top: 15px;">
                        <label style="font-size: 12px; color: var(--text-secondary);">
                            Velocidad de Lectura
                        </label>
                        <input type="range" min="0.5" max="2" step="0.1" value="1" 
                               id="speechRate" onchange="accessibility.changeSpeechRate(this.value)">
                        <div class="speed-value" id="speedValue">Normal (1x)</div>
                    </div>
                    
                    <p style="font-size: 11px; color: var(--text-secondary); margin-top: 10px;">
                        Haz clic en cualquier texto para escucharlo
                    </p>
                </div>
                
                <!-- Atajos de Teclado -->
                <div class="panel-section">
                    <h3>⌨️ Atajos de Teclado</h3>
                    <div style="font-size: 12px; color: var(--text-secondary);">
                        <div style="margin: 5px 0;"><kbd>Alt + D</kbd> - Modo Oscuro</div>
                        <div style="margin: 5px 0;"><kbd>Alt + +</kbd> - Aumentar Zoom</div>
                        <div style="margin: 5px 0;"><kbd>Alt + -</kbd> - Reducir Zoom</div>
                        <div style="margin: 5px 0;"><kbd>Alt + S</kbd> - Lenguaje de Señas</div>
                        <div style="margin: 5px 0;"><kbd>Alt + V</kbd> - Texto a Voz</div>
                    </div>
                </div>
            </div>
        `;

        document.body.appendChild(panel);

        // Botón toggle
        const toggle = document.createElement('div');
        toggle.className = 'accessibility-toggle';
        toggle.innerHTML = '♿';
        toggle.onclick = () => this.togglePanel();
        document.body.appendChild(toggle);

        // Avatar de lenguaje de señas
        const avatar = document.createElement('div');
        avatar.className = 'sign-language-avatar';
        avatar.id = 'signLanguageAvatar';
        avatar.innerHTML = `
            <div style="font-size: 80px;">🤟</div>
            <div class="sign-text" id="signText">Hola</div>
        `;
        document.body.appendChild(avatar);

        // Controles TTS
        const ttsControls = document.createElement('div');
        ttsControls.className = 'tts-controls';
        ttsControls.id = 'ttsControls';
        ttsControls.innerHTML = `
            <h4 style="margin-bottom: 10px; color: var(--text-primary);">🔊 Control de Voz</h4>
            <button class="tts-btn tts-btn-play" onclick="accessibility.resumeTTS()">▶️ Reanudar</button>
            <button class="tts-btn tts-btn-pause" onclick="accessibility.pauseTTS()">⏸️ Pausar</button>
            <button class="tts-btn tts-btn-stop" onclick="accessibility.stopTTS()">⏹️ Detener</button>
        `;
        document.body.appendChild(ttsControls);
    }

    // ============================================
    // MODO OSCURO
    // ============================================
    toggleDarkMode() {
        this.isDarkMode = !this.isDarkMode;

        if (this.isDarkMode) {
            document.documentElement.setAttribute('data-theme', 'dark');
            document.getElementById('themeIcon').textContent = '🌙';
            document.getElementById('themeText').textContent = 'Modo Oscuro';
            document.getElementById('darkModeToggle').classList.add('active');
        } else {
            document.documentElement.setAttribute('data-theme', 'light');
            document.getElementById('themeIcon').textContent = '☀️';
            document.getElementById('themeText').textContent = 'Modo Claro';
            document.getElementById('darkModeToggle').classList.remove('active');
        }

        this.saveSettings();
    }

    // ============================================
    // ZOOM
    // ============================================
    increaseZoom() {
        if (this.currentZoom < 150) {
            this.currentZoom += 10;
            this.applyZoom();
        }
    }

    decreaseZoom() {
        if (this.currentZoom > 80) {
            this.currentZoom -= 10;
            this.applyZoom();
        }
    }

    resetZoom() {
        this.currentZoom = 100;
        this.applyZoom();
    }

    applyZoom() {
        const content = document.querySelector('.content');
        if (content) {
            content.style.fontSize = this.currentZoom + '%';
        }
        document.getElementById('zoomValue').textContent = this.currentZoom + '%';
        this.saveSettings();
    }

    // ============================================
    // LENGUAJE DE SEÑAS
    // ============================================
    toggleSignLanguage() {
        this.isSignLanguage = !this.isSignLanguage;
        const avatar = document.getElementById('signLanguageAvatar');
        const toggle = document.getElementById('signLanguageToggle');

        if (this.isSignLanguage) {
            avatar.classList.add('active');
            toggle.classList.add('active');
            document.body.classList.add('sign-language-active');
            this.startSignLanguageDetection();
        } else {
            avatar.classList.remove('active');
            toggle.classList.remove('active');
            document.body.classList.remove('sign-language-active');
        }

        this.saveSettings();
    }

    startSignLanguageDetection() {
        // Detectar hover sobre elementos importantes
        const elements = document.querySelectorAll('h1, h2, h3, button, a, .menu li');
        elements.forEach(el => {
            el.addEventListener('mouseenter', (e) => {
                if (this.isSignLanguage) {
                    this.showSign(e.target.textContent.trim());
                }
            });
        });
    }

    showSign(text) {
        const signText = document.getElementById('signText');
        if (signText && text) {
            signText.textContent = text.substring(0, 20);

            // Animar avatar
            const avatar = document.getElementById('signLanguageAvatar');
            avatar.style.animation = 'pulse 0.5s';
            setTimeout(() => {
                avatar.style.animation = '';
            }, 500);
        }
    }

    // ============================================
    // TEXTO A VOZ
    // ============================================
    toggleTTS() {
        this.isTTS = !this.isTTS;
        const toggle = document.getElementById('ttsToggle');
        const controls = document.getElementById('ttsControls');

        if (this.isTTS) {
            toggle.classList.add('active');
            controls.classList.add('active');
            this.enableTTS();
        } else {
            toggle.classList.remove('active');
            controls.classList.remove('active');
            this.stopTTS();
        }

        this.saveSettings();
    }

    enableTTS() {
        // Agregar event listeners a elementos clicables
        const readableElements = document.querySelectorAll('p, h1, h2, h3, h4, li, td, span, div.idea-description, div.project-card');

        readableElements.forEach(el => {
            el.style.cursor = 'pointer';
            el.addEventListener('click', (e) => {
                if (this.isTTS) {
                    e.stopPropagation();
                    this.speakText(el.textContent);

                    // Highlight
                    el.classList.add('tts-highlight');
                    setTimeout(() => el.classList.remove('tts-highlight'), 2000);
                }
            });
        });
    }

    speakText(text) {
        if (!text || text.trim() === '') return;

        this.stopTTS();

        this.utterance = new SpeechSynthesisUtterance(text);
        this.utterance.rate = this.speechRate;
        this.utterance.lang = 'es-ES';
        this.utterance.pitch = 1;
        this.utterance.volume = 1;

        this.synth.speak(this.utterance);
    }

    pauseTTS() {
        if (this.synth.speaking && !this.synth.paused) {
            this.synth.pause();
        }
    }

    resumeTTS() {
        if (this.synth.paused) {
            this.synth.resume();
        }
    }

    stopTTS() {
        this.synth.cancel();
    }

    changeSpeechRate(value) {
        this.speechRate = parseFloat(value);
        const speedValue = document.getElementById('speedValue');

        if (value < 0.8) {
            speedValue.textContent = `Lento (${value}x)`;
        } else if (value > 1.2) {
            speedValue.textContent = `Rápido (${value}x)`;
        } else {
            speedValue.textContent = `Normal (${value}x)`;
        }

        this.saveSettings();
    }

    // ============================================
    // PANEL
    // ============================================
    togglePanel() {
        const panel = document.getElementById('accessibilityPanel');
        panel.classList.toggle('open');
    }

    // ============================================
    // ATAJOS DE TECLADO
    // ============================================
    setupEventListeners() {
        document.addEventListener('keydown', (e) => {
            if (e.altKey) {
                switch(e.key.toLowerCase()) {
                    case 'd':
                        e.preventDefault();
                        this.toggleDarkMode();
                        break;
                    case '+':
                    case '=':
                        e.preventDefault();
                        this.increaseZoom();
                        break;
                    case '-':
                        e.preventDefault();
                        this.decreaseZoom();
                        break;
                    case 's':
                        e.preventDefault();
                        this.toggleSignLanguage();
                        break;
                    case 'v':
                        e.preventDefault();
                        this.toggleTTS();
                        break;
                }
            }
        });
    }

    // ============================================
    // GUARDAR/CARGAR CONFIGURACIÓN
    // ============================================
    saveSettings() {
        const settings = {
            zoom: this.currentZoom,
            darkMode: this.isDarkMode,
            signLanguage: this.isSignLanguage,
            tts: this.isTTS,
            speechRate: this.speechRate
        };
        localStorage.setItem('accessibility_settings', JSON.stringify(settings));
    }

    loadSettings() {
        const saved = localStorage.getItem('accessibility_settings');
        if (saved) {
            const settings = JSON.parse(saved);
            this.currentZoom = settings.zoom || 100;
            this.isDarkMode = settings.darkMode || false;
            this.isSignLanguage = settings.signLanguage || false;
            this.isTTS = settings.tts || false;
            this.speechRate = settings.speechRate || 1;
        }
    }

    applySettings() {
        // Aplicar modo oscuro
        if (this.isDarkMode) {
            document.documentElement.setAttribute('data-theme', 'dark');
            setTimeout(() => {
                if (document.getElementById('darkModeToggle')) {
                    document.getElementById('darkModeToggle').classList.add('active');
                    document.getElementById('themeIcon').textContent = '🌙';
                    document.getElementById('themeText').textContent = 'Modo Oscuro';
                }
            }, 100);
        }

        // Aplicar zoom
        setTimeout(() => this.applyZoom(), 100);

        // Aplicar lenguaje de señas
        if (this.isSignLanguage) {
            setTimeout(() => this.toggleSignLanguage(), 100);
        }

        // Aplicar TTS
        if (this.isTTS) {
            setTimeout(() => this.toggleTTS(), 100);
        }
    }
}

// Inicializar sistema de accesibilidad
let accessibility;
document.addEventListener('DOMContentLoaded', () => {
    accessibility = new AccessibilitySystem();
});