


<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Proyectos de Grado</title>
    <style>
        /* ================================================
           RESET Y BASE
           ================================================ */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        /* ================================================
           VARIABLES DE TEMA
           ================================================ */
        :root {
            --bg-primary: #f5f7fa;
            --bg-secondary: #ffffff;
            --text-primary: #333333;
            --text-secondary: #666666;
            --border-color: #e0e0e0;
            --shadow: rgba(0, 0, 0, 0.1);
        }

        [data-theme="dark"] {
            --bg-primary: #1a1a2e;
            --bg-secondary: #16213e;
            --text-primary: #eaeaea;
            --text-secondary: #b0b0b0;
            --border-color: #2d3748;
            --shadow: rgba(0, 0, 0, 0.4);
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: var(--bg-primary);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding-top: 80px;
            transition: all 0.3s ease;
        }

        /* ================================================
           BARRA DE ACCESIBILIDAD
           ================================================ */
        .accessibility-toolbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            background: #667eea;
            color: white;
            padding: 12px 0;
            box-shadow: 0 2px 15px rgba(0,0,0,0.3);
            z-index: 10000;
        }

        .toolbar-container {
            max-width: 1400px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0 20px;
            flex-wrap: wrap;
            gap: 15px;
        }

        .toolbar-section {
            display: flex;
            align-items: center;
            gap: 8px;
            background: rgba(255, 255, 255, 0.1);
            padding: 8px 12px;
            border-radius: 25px;
        }

        .toolbar-label {
            font-size: 13px;
            font-weight: 600;
            margin-right: 5px;
        }

        .toolbar-btn {
            background: rgba(255, 255, 255, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.3);
            color: white;
            padding: 6px 14px;
            border-radius: 20px;
            cursor: pointer;
            font-size: 12px;
            font-weight: 600;
            transition: all 0.3s;
            white-space: nowrap;
        }

        .toolbar-btn:hover {
            background: rgba(255, 255, 255, 0.35);
            transform: translateY(-2px);
        }

        .toolbar-btn.active {
            background: rgba(255, 255, 255, 0.9);
            color: #667eea;
        }

        .toolbar-btn-reset {
            background: rgba(255, 100, 100, 0.3);
            border: 2px solid rgba(255, 255, 255, 0.5);
        }

        #fontSizeDisplay {
            font-size: 12px;
            font-weight: bold;
            min-width: 45px;
            text-align: center;
        }

        /* ================================================
           CONTENEDOR PRINCIPAL
           ================================================ */
        .container {
            width: 100%;
            max-width: 500px;
            padding: 20px;
        }

        .welcome-box {
            background: var(--bg-secondary);
            border-radius: 15px;
            padding: 50px 40px;
            box-shadow: 0 10px 40px var(--shadow);
            text-align: center;
            transition: all 0.3s;
        }

        h1 {
            color: var(--text-primary);
            margin-bottom: 20px;
            font-size: 1.8em;
        }

        p {
            color: var(--text-secondary);
            margin-bottom: 30px;
            font-size: 1em;
        }

        .buttons {
            display: flex;
            gap: 15px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .btn {
            padding: 14px 35px;
            border: none;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s;
            display: inline-block;
            font-size: 0.9em;
        }

        .btn-primary {
            background: #667eea;
            color: white;
        }

        .btn-primary:hover {
            background: #5568d3;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }

        .btn-secondary {
            background: #f0f0f0;
            color: #333;
        }

        [data-theme="dark"] .btn-secondary {
            background: #2d3748;
            color: #eaeaea;
        }

        .btn-secondary:hover {
            background: #e0e0e0;
            transform: translateY(-2px);
        }

        /* ================================================
           MODALES
           ================================================ */
        .modal {
            display: none;
            position: fixed;
            z-index: 10001;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.8);
            align-items: center;
            justify-content: center;
        }

        .modal.show {
            display: flex;
        }

        .modal-content {
            background: var(--bg-secondary);
            padding: 30px;
            border-radius: 15px;
            width: 90%;
            max-width: 800px;
            max-height: 90vh;
            overflow-y: auto;
            box-shadow: 0 10px 40px rgba(0,0,0,0.5);
            position: relative;
        }

        .close {
            position: absolute;
            top: 15px;
            right: 20px;
            color: var(--text-secondary);
            font-size: 35px;
            font-weight: bold;
            cursor: pointer;
            line-height: 1;
        }

        .close:hover {
            color: #667eea;
        }

        .modal-content h2 {
            color: var(--text-primary);
            margin-bottom: 20px;
        }

        /* Video */
        .video-container {
            margin: 20px 0;
            border-radius: 10px;
            overflow: hidden;
        }

        .video-container iframe {
            width: 100%;
            height: 400px;
        }

        .video-controls {
            margin-top: 20px;
            padding: 20px;
            background: var(--bg-primary);
            border-radius: 10px;
        }

        .video-controls label {
            display: block;
            margin-bottom: 10px;
            color: var(--text-primary);
            font-weight: 600;
        }

        .video-controls input {
            width: 100%;
            padding: 12px;
            border: 2px solid var(--border-color);
            border-radius: 8px;
            margin-bottom: 10px;
            background: var(--bg-secondary);
            color: var(--text-primary);
        }

        /* Diapositivas */
        .upload-section {
            background: var(--bg-primary);
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        .upload-section h3 {
            color: var(--text-primary);
            margin-bottom: 15px;
        }

        .upload-section input[type="file"] {
            display: block;
            width: 100%;
            padding: 10px;
            margin-bottom: 10px;
            border: 2px dashed var(--border-color);
            border-radius: 8px;
            background: var(--bg-secondary);
            color: var(--text-primary);
            cursor: pointer;
        }

        .slides-viewer {
            background: var(--bg-primary);
            border-radius: 10px;
            padding: 20px;
        }

        .slides-container {
            background: #000;
            border-radius: 10px;
            min-height: 400px;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .slides-container img {
            max-width: 100%;
            max-height: 400px;
            object-fit: contain;
        }

        .slides-container embed {
            width: 100%;
            height: 400px;
        }

        .no-slides {
            color: #999;
            text-align: center;
            padding: 40px;
        }

        .slides-controls {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 20px;
            margin-top: 20px;
            padding: 15px;
            background: var(--bg-secondary);
            border-radius: 10px;
        }

        .slide-btn {
            background: #667eea;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
        }

        .slide-btn:hover {
            background: #5568d3;
        }

        .slides-actions {
            display: flex;
            gap: 10px;
            margin-top: 15px;
            justify-content: center;
            flex-wrap: wrap;
        }

        /* ================================================
           TRANSFORMACIONES DE TEXTO
           ================================================ */
        .text-uppercase * {
            text-transform: uppercase !important;
        }

        .text-lowercase * {
            text-transform: lowercase !important;
        }

        .text-capitalize * {
            text-transform: capitalize !important;
        }

        /* ================================================
           TTS HIGHLIGHT
           ================================================ */
        .tts-reading {
            background: #ffeb3b !important;
            color: #000 !important;
            padding: 2px 4px;
            border-radius: 3px;
        }

        /* ================================================
           ANIMACIONES
           ================================================ */
        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }

        .pulse {
            animation: pulse 1s infinite;
        }

        /* ================================================
           RESPONSIVE
           ================================================ */
        @media (max-width: 768px) {
            .toolbar-container {
                gap: 8px;
            }

            .toolbar-section {
                padding: 6px 10px;
            }

            .toolbar-btn {
                padding: 5px 10px;
                font-size: 11px;
            }

            body {
                padding-top: 120px;
            }
        }
    </style>
</head>
<body>
<!-- Barra de Accesibilidad -->
<div class="accessibility-toolbar">
    <div class="toolbar-container">
        <div class="toolbar-section">
            <span class="toolbar-label">🎨</span>
            <button class="toolbar-btn" onclick="accessibilitySystem.toggleTheme()" id="themeBtn">
                ☀️ Claro
            </button>
        </div>

        <div class="toolbar-section">
            <span class="toolbar-label">🔤</span>
            <button class="toolbar-btn" onclick="accessibilitySystem.decreaseFont()">A-</button>
            <span id="fontSizeDisplay">100%</span>
            <button class="toolbar-btn" onclick="accessibilitySystem.increaseFont()">A+</button>
            <button class="toolbar-btn" onclick="accessibilitySystem.toggleCase()" id="caseBtn">
                Aa
            </button>
        </div>

        <div class="toolbar-section">
            <span class="toolbar-label">🔊</span>
            <button class="toolbar-btn" onclick="accessibilitySystem.toggleTTS()" id="ttsBtn">
                🔇 OFF
            </button>
            <button class="toolbar-btn" onclick="accessibilitySystem.toggleAudio()" id="audioBtn">
                🎵
            </button>
        </div>

        <div class="toolbar-section">
            <span class="toolbar-label">📽️</span>
            <button class="toolbar-btn" onclick="accessibilitySystem.openVideoModal()">
                🎥 Video
            </button>
            <button class="toolbar-btn" onclick="accessibilitySystem.openSlidesModal()">
                📊 Diapositivas
            </button>
        </div>

        <div class="toolbar-section">
            <button class="toolbar-btn toolbar-btn-reset" onclick="accessibilitySystem.resetAccessibility()">
                ♻️ Reiniciar
            </button>
        </div>
    </div>
</div>

<!-- Contenido Principal -->
<div class="container">
    <div class="welcome-box">
        <h1>Sistema de Administración de Proyectos de Grado</h1>
        <p>Gestiona tus proyectos de grado de manera eficiente</p>
        <div class="buttons">
            <a href="login.php" class="btn btn-primary">Iniciar Sesión</a>
            <a href="register.php" class="btn btn-secondary">Registrarse</a>
        </div>
    </div>
</div>

<!-- Modal de Video -->
<div id="videoModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="accessibilitySystem.closeVideoModal()">&times;</span>
        <h2>🎥 Video Tutorial</h2>
        <div class="video-container">
            <iframe id="videoFrame"
                    src="https://www.youtube.com/embed/dQw4w9WgXcQ"
                    frameborder="0"
                    allowfullscreen>
            </iframe>
        </div>
        <div class="video-controls">
            <label for="videoUrl">URL del video (YouTube):</label>
            <input type="text" id="videoUrl" placeholder="https://www.youtube.com/watch?v=...">
            <button class="btn btn-primary" onclick="accessibilitySystem.loadVideo()">Cargar Video</button>
        </div>
    </div>
</div>

<!-- Modal de Diapositivas -->
<div id="slidesModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="accessibilitySystem.closeSlidesModal()">&times;</span>
        <h2>📊 Visualizador de Diapositivas</h2>

        <!-- Dentro del modal de diapositivas: -->
        <div class="upload-section">
            <h3>Subir Presentación</h3>

            <!-- opción 1: URL pública -->
            <label for="pptxUrl">Abrir PPTX desde URL pública:</label>
            <input type="url" id="pptxUrl" placeholder="https://ejemplo.com/mi-presentacion.pptx">
            <button class="btn btn-primary" onclick="accessibilitySystem.openPptxFromUrl()">🔗 Abrir desde URL</button>

            <hr style="margin:10px 0">

            <!-- opción 2: subir desde disco -->
            <input type="file" id="slideFile" accept=".pdf,image/*,.pptx" multiple>
            <button class="btn btn-primary" onclick="accessibilitySystem.uploadSlides()">📤 Subir</button>

            <p style="font-size:12px;color:#666;margin-top:8px;">
                * Soportado: imágenes, PDF y PPTX (si subes PPTX se convertirá en el servidor a PDF).
            </p>
        </div>

        <div class="slides-viewer">
            <div class="slides-container" id="slidesContainer">
                <p class="no-slides">No hay diapositivas cargadas. Sube archivos para comenzar.</p>
            </div>

            <div class="slides-controls">
                <button class="slide-btn" onclick="accessibilitySystem.previousSlide()">◀ Anterior</button>
                <span id="slideCounter">0 / 0</span>
                <button class="slide-btn" onclick="accessibilitySystem.nextSlide()">Siguiente ▶</button>
            </div>

            <div class="slides-actions">
                <button class="btn btn-primary" onclick="accessibilitySystem.toggleFullscreen()">🖥️ Pantalla Completa</button>
                <button class="btn btn-primary" onclick="accessibilitySystem.downloadSlides()">💾 Descargar</button>
                <button class="btn btn-secondary" onclick="accessibilitySystem.clearSlides()">🗑️ Limpiar</button>
            </div>
        </div>
    </div>
</div>

<!-- Audio de fondo -->
<audio id="backgroundAudio" loop>
    <source src="https://www.bensound.com/bensound-music/bensound-relaxing.mp3" type="audio/mpeg">
</audio>

<script>
    class AccessibilitySystem {
        constructor() {
            this.currentFontSize = 100;
            this.theme = 'light';
            this.textCase = 'normal';
            this.ttsEnabled = false;
            this.audioEnabled = false;
            this.synth = window.speechSynthesis;
            this.currentSlideIndex = 0;
            this.slides = [];

            this.init();
        }

        init() {
            this.loadSettings();
            this.loadSlides();
            this.applySettings();
            this.setupAudio();
            console.log('✅ Sistema de accesibilidad inicializado');
        }

        // TEMA
        toggleTheme() {
            this.theme = this.theme === 'light' ? 'dark' : 'light';
            document.documentElement.setAttribute('data-theme', this.theme);

            const btn = document.getElementById('themeBtn');
            if (this.theme === 'dark') {
                btn.innerHTML = '🌙 Oscuro';
                btn.classList.add('active');
            } else {
                btn.innerHTML = '☀️ Claro';
                btn.classList.remove('active');
            }

            this.saveSettings();
        }

        // FUENTE
        increaseFont() {
            if (this.currentFontSize < 150) {
                this.currentFontSize += 10;
                this.applyFontSize();
            }
        }

        decreaseFont() {
            if (this.currentFontSize > 80) {
                this.currentFontSize -= 10;
                this.applyFontSize();
            }
        }

        applyFontSize() {
            document.body.style.fontSize = this.currentFontSize + '%';
            const display = document.getElementById('fontSizeDisplay');
            if (display) display.textContent = this.currentFontSize + '%';
            this.saveSettings();
        }

        // MAYÚSCULAS/MINÚSCULAS
        toggleCase() {
            const cases = ['normal', 'uppercase', 'lowercase', 'capitalize'];
            const currentIndex = cases.indexOf(this.textCase);
            this.textCase = cases[(currentIndex + 1) % cases.length];

            document.body.classList.remove('text-uppercase', 'text-lowercase', 'text-capitalize');

            if (this.textCase !== 'normal') {
                document.body.classList.add('text-' + this.textCase);
            }

            const btn = document.getElementById('caseBtn');
            const labels = { 'normal': 'Aa', 'uppercase': 'AA', 'lowercase': 'aa', 'capitalize': 'Aa' };
            if (btn) {
                btn.textContent = labels[this.textCase];
                btn.classList.toggle('active', this.textCase !== 'normal');
            }

            this.saveSettings();
        }

        // TEXTO A VOZ
        toggleTTS() {
            this.ttsEnabled = !this.ttsEnabled;
            const btn = document.getElementById('ttsBtn');

            if (this.ttsEnabled) {
                btn.innerHTML = '🔊 ON';
                btn.classList.add('active');
                this.enableTTSListeners();
                this.speak('Lectura de pantalla activada');
            } else {
                btn.innerHTML = '🔇 OFF';
                btn.classList.remove('active');
                this.stopSpeech();
            }

            this.saveSettings();
        }

        enableTTSListeners() {
            const elements = document.querySelectorAll('h1, h2, h3, p, a, button, span');
            elements.forEach(el => {
                el.style.cursor = 'pointer';
                el.addEventListener('click', (e) => {
                    if (this.ttsEnabled && el.textContent.trim()) {
                        e.stopPropagation();
                        this.speak(el.textContent);
                        el.classList.add('tts-reading');
                        setTimeout(() => el.classList.remove('tts-reading'), 2000);
                    }
                });
            });
        }

        speak(text) {
            if (!text) return;
            this.stopSpeech();
            const utterance = new SpeechSynthesisUtterance(text);
            utterance.lang = 'es-ES';
            utterance.rate = 1;
            this.synth.speak(utterance);
        }

        stopSpeech() {
            this.synth.cancel();
        }

        // AUDIO
        setupAudio() {
            const audio = document.getElementById('backgroundAudio');
            if (audio) audio.volume = 0.3;
        }

        toggleAudio() {
            this.audioEnabled = !this.audioEnabled;
            const audio = document.getElementById('backgroundAudio');
            const btn = document.getElementById('audioBtn');

            if (this.audioEnabled) {
                audio.play().catch(e => console.log('Audio bloqueado:', e));
                btn.classList.add('active', 'pulse');
            } else {
                audio.pause();
                btn.classList.remove('active', 'pulse');
            }

            this.saveSettings();
        }

        // VIDEO
        openVideoModal() {
            document.getElementById('videoModal').classList.add('show');
        }

        closeVideoModal() {
            document.getElementById('videoModal').classList.remove('show');
        }

        loadVideo() {
            const url = document.getElementById('videoUrl').value;
            if (url) {
                let videoId = '';
                if (url.includes('youtube.com/watch?v=')) {
                    videoId = url.split('v=')[1].split('&')[0];
                } else if (url.includes('youtu.be/')) {
                    videoId = url.split('youtu.be/')[1].split('?')[0];
                }

                if (videoId) {
                    document.getElementById('videoFrame').src = `https://www.youtube.com/embed/${videoId}`;
                } else {
                    alert('URL de YouTube inválida');
                }
            }
        }

        // DIAPOSITIVAS
        openSlidesModal() {
            document.getElementById('slidesModal').classList.add('show');
            this.updateSlideCounter();
        }

        closeSlidesModal() {
            document.getElementById('slidesModal').classList.remove('show');
        }

        uploadSlides() {
            const fileInput = document.getElementById('slideFile');
            const files = fileInput.files;

            if (files.length === 0) {
                alert('Selecciona al menos un archivo');
                return;
            }

            Array.from(files).forEach(file => {
                const reader = new FileReader();
                reader.onload = (e) => {
                    this.slides.push({
                        name: file.name,
                        type: file.type,
                        data: e.target.result
                    });
                    this.saveSlides();
                    this.displaySlide(this.slides.length - 1);
                };

                if (file.type.startsWith('image/') || file.type === 'application/pdf') {
                    reader.readAsDataURL(file);
                } else {
                    alert('Formato no soportado: ' + file.name);
                }
            });

            fileInput.value = '';
        }

        displaySlide(index) {
            if (this.slides.length === 0) return;

            this.currentSlideIndex = index;
            const slide = this.slides[index];
            const container = document.getElementById('slidesContainer');
            container.innerHTML = '';

            if (slide.type.startsWith('image/')) {
                const img = document.createElement('img');
                img.src = slide.data;
                img.alt = slide.name;
                container.appendChild(img);
            } else if (slide.type === 'application/pdf') {
                const embed = document.createElement('embed');
                embed.src = slide.data;
                embed.type = 'application/pdf';
                container.appendChild(embed);
            }

            this.updateSlideCounter();
        }

        nextSlide() {
            if (this.currentSlideIndex < this.slides.length - 1) {
                this.displaySlide(this.currentSlideIndex + 1);
            }
        }

        previousSlide() {
            if (this.currentSlideIndex > 0) {
                this.displaySlide(this.currentSlideIndex - 1);
            }
        }

        updateSlideCounter() {
            const counter = document.getElementById('slideCounter');
            if (counter) {
                counter.textContent = this.slides.length === 0 ? '0 / 0' :
                    `${this.currentSlideIndex + 1} / ${this.slides.length}`;
            }
        }

        toggleFullscreen() {
            const container = document.getElementById('slidesContainer');
            if (!document.fullscreenElement) {
                container.requestFullscreen().catch(e => console.log(e));
            } else {
                document.exitFullscreen();
            }
        }

        downloadSlides() {
            if (this.slides.length === 0) {
                alert('No hay diapositivas para descargar');
                return;
            }
            const slide = this.slides[this.currentSlideIndex];
            const a = document.createElement('a');
            a.href = slide.data;
            a.download = slide.name;
            a.click();
        }

        clearSlides() {
            if (confirm('¿Eliminar todas las diapositivas?')) {
                this.slides = [];
                this.currentSlideIndex = 0;
                document.getElementById('slidesContainer').innerHTML =
                    '<p class="no-slides">No hay diapositivas cargadas.</p>';
                this.updateSlideCounter();
                this.saveSlides();
            }
        }

        // RESET
        resetAccessibility() {
            if (confirm('¿Restaurar configuración?')) {
                localStorage.removeItem('accessibility_settings');
                localStorage.removeItem('presentation_slides');
                location.reload();
            }
        }

        // GUARDAR/CARGAR
        saveSettings() {
            localStorage.setItem('accessibility_settings', JSON.stringify({
                fontSize: this.currentFontSize,
                theme: this.theme,
                textCase: this.textCase,
                tts: this.ttsEnabled,
                audio: this.audioEnabled
            }));
        }

        loadSettings() {
            const saved = localStorage.getItem('accessibility_settings');
            if (saved) {
                const settings = JSON.parse(saved);
                this.currentFontSize = settings.fontSize || 100;
                this.theme = settings.theme || 'light';
                this.textCase = settings.textCase || 'normal';
                this.ttsEnabled = settings.tts || false;
                this.audioEnabled = settings.audio || false;
            }
        }

        saveSlides() {
            localStorage.setItem('presentation_slides', JSON.stringify(this.slides));
        }

        loadSlides() {
            const saved = localStorage.getItem('presentation_slides');
            if (saved) {
                this.slides = JSON.parse(saved);
                if (this.slides.length > 0) {
                    this.displaySlide(0);
                }
            }
        }

        applySettings() {
            document.documentElement.setAttribute('data-theme', this.theme);
            this.applyFontSize();

            if (this.textCase !== 'normal') {
                document.body.classList.add('text-' + this.textCase);
            }

            setTimeout(() => {
                const themeBtn = document.getElementById('themeBtn');
                const caseBtn = document.getElementById('caseBtn');
                const ttsBtn = document.getElementById('ttsBtn');
                const audioBtn = document.getElementById('audioBtn');

                if (themeBtn) {
                    themeBtn.innerHTML = this.theme === 'dark' ? '🌙 Oscuro' : '☀️ Claro';
                    themeBtn.classList.toggle('active', this.theme === 'dark');
                }

                if (caseBtn) {
                    const labels = { 'normal': 'Aa', 'uppercase': 'AA', 'lowercase': 'aa', 'capitalize': 'Aa' };
                    caseBtn.textContent = labels[this.textCase];
                    caseBtn.classList.toggle('active', this.textCase !== 'normal');
                }

                if (this.ttsEnabled && ttsBtn) {
                    ttsBtn.innerHTML = '🔊 ON';
                    ttsBtn.classList.add('active');
                    this.enableTTSListeners();
                }

                if (this.audioEnabled && audioBtn) {
                    audioBtn.classList.add('active', 'pulse');
                    const audio = document.getElementById('backgroundAudio');
                    if (audio) audio.play().catch(e => console.log('Audio bloqueado'));
                }
            }, 100);
        }
        openPptxFromUrl() {
            const url = document.getElementById('pptxUrl').value.trim();
            if (!url) { alert('Introduce la URL pública del .pptx'); return; }

            // Usa Office Online Viewer (requiere que la URL sea accesible públicamente)
            const encoded = encodeURIComponent(url);
            const viewer = `https://view.officeapps.live.com/op/embed.aspx?src=${encoded}`;

            // mostrar en el modal como iframe
            document.getElementById('slidesContainer').innerHTML = `
        <iframe src="${viewer}" style="width:100%;height:600px;border:0;"></iframe>
    `;
            // Actualiza contador a 1 / 1 para indicar que se cargó
            this.slides = [{ name: url, type: 'application/vnd.openxmlformats-officedocument.presentationml.presentation', data: viewer }];
            this.currentSlideIndex = 0;
            this.updateSlideCounter();
        }

        async uploadSlides() {
            const fileInput = document.getElementById('slideFile');
            const files = Array.from(fileInput.files);

            if (files.length === 0) {
                alert('Selecciona al menos un archivo');
                return;
            }

            // Procesamos de a uno; imágenes y pdf los leemos localmente; PPTX los subimos al servidor para convertir
            for (const file of files) {
                if (file.type.startsWith('image/') || file.type === 'application/pdf') {
                    // leer localmente como dataURL
                    await new Promise((resolve) => {
                        const reader = new FileReader();
                        reader.onload = (e) => {
                            this.slides.push({ name: file.name, type: file.type, data: e.target.result });
                            resolve();
                        };
                        reader.readAsDataURL(file);
                    });
                } else if (file.name.toLowerCase().endsWith('.pptx') ||
                    file.type === 'application/vnd.openxmlformats-officedocument.presentationml.presentation') {
                    // subir al servidor para convertir a PDF
                    try {
                        const form = new FormData();
                        form.append('file', file);
                        // endpoint server-side que convierte y devuelve { success:true, type:'pdf'|'images', url: '...pdf' } o { success:true, type:'images', images: [...] }
                        const res = await fetch('/upload_pptx.php', { method: 'POST', body: form });
                        const json = await res.json();
                        if (!json.success) {
                            alert('Error en conversión: ' + (json.message || 'Desconocido'));
                        } else {
                            if (json.type === 'pdf' && json.url) {
                                // guardamos como slide tipo pdf (url pública del servidor)
                                this.slides.push({ name: file.name, type: 'application/pdf', data: json.url });
                            } else if (json.type === 'images' && Array.isArray(json.images)) {
                                // servidor devolvió imágenes (URLs)
                                json.images.forEach(imgUrl => this.slides.push({ name: file.name, type: 'image/png', data: imgUrl }));
                            } else if (json.type === 'viewer' && json.viewerUrl) {
                                this.slides.push({ name: file.name, type: 'pptx-viewer', data: json.viewerUrl });
                            }
                        }
                    } catch (err) {
                        console.error(err);
                        alert('Error subiendo/conv con el servidor: ' + err.message);
                    }
                } else {
                    alert('Formato no soportado: ' + file.name);
                }
            }

            fileInput.value = '';
            // mostrar la primera diapositiva recién añadida
            if (this.slides.length > 0) this.displaySlide(this.slides.length - 1);
            this.saveSlides();
        }

        displaySlide(index) {
            if (this.slides.length === 0) {
                document.getElementById('slidesContainer').innerHTML = '<p class="no-slides">No hay diapositivas cargadas.</p>';
                this.updateSlideCounter();
                return;
            }

            this.currentSlideIndex = index;
            const slide = this.slides[index];
            const container = document.getElementById('slidesContainer');
            container.innerHTML = '';

            if (slide.type.startsWith('image/')) {
                const img = document.createElement('img');
                img.src = slide.data;
                img.alt = slide.name;
                container.appendChild(img);
            } else if (slide.type === 'application/pdf') {
                // si slide.data es dataURL o una URL pública
                const embed = document.createElement('embed');
                embed.src = slide.data;
                embed.type = 'application/pdf';
                embed.width = '100%';
                embed.height = '600';
                container.appendChild(embed);
            } else if (slide.type === 'pptx-viewer' || slide.type === 'application/vnd.openxmlformats-officedocument.presentationml.presentation') {
                // Office viewer URL o directamente un viewer embed url
                const iframe = document.createElement('iframe');
                iframe.src = slide.data; // puede ser viewer URL
                iframe.style.width = '100%';
                iframe.style.height = '600px';
                iframe.frameBorder = '0';
                container.appendChild(iframe);
            } else {
                container.innerHTML = '<p class="no-slides">Formato de diapositiva no soportado.</p>';
            }

            this.updateSlideCounter();
        }
    }

    // Inicializar sistema
    let accessibilitySystem;
    window.addEventListener('DOMContentLoaded', () => {
        accessibilitySystem = new AccessibilitySystem();
    });

    // Cerrar modales al hacer clic fuera
    window.onclick = function(event) {
        const videoModal = document.getElementById('videoModal');
        const slidesModal = document.getElementById('slidesModal');

        if (event.target == videoModal) {
            accessibilitySystem.closeVideoModal();
        }
        if (event.target == slidesModal) {
            accessibilitySystem.closeSlidesModal();
        }
    }
</script>
</body>
</html>