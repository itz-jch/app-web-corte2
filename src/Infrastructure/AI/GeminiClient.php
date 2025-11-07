<?php
namespace Infrastructure\AI;

class GeminiClient {
    private string $apiKey;
    private string $model;
    private string $baseUrl = 'https://generativelanguage.googleapis.com/v1beta/models/';
    private bool $verifySSL;
    private ?string $caPath;

    public function __construct(
        string $apiKey,
        string $model = 'gemini-2.5-flash',
        bool $verifySSL = false,
        ?string $caPath = null
    ) {
        $this->apiKey = $apiKey;
        $this->model = $model;
        $this->verifySSL = $verifySSL;
        $this->caPath = $caPath;
    }

    public function generarContenido(string $prompt): array {
        $url = $this->baseUrl . $this->model . ':generateContent?key=' . $this->apiKey;

        $data = [
            'contents' => [
                [
                    'parts' => [
                        ['text' => $prompt]
                    ]
                ]
            ],
            'generationConfig' => [
                'temperature' => 0.9,
                'topK' => 40,
                'topP' => 0.95,
                'maxOutputTokens' => 2048,
            ]
        ];

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json'
        ]);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));

        // Configuración SSL
        if ($this->verifySSL) {
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
            curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 2);

            if ($this->caPath && file_exists($this->caPath)) {
                curl_setopt($ch, CURLOPT_CAINFO, $this->caPath);
            }
        } else {
            // Modo desarrollo - sin verificación SSL
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
        }

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);
        curl_close($ch);

        if ($curlError) {
            return [
                'success' => false,
                'message' => 'Error de conexión: ' . $curlError,
                'error' => $curlError
            ];
        }

        if ($httpCode !== 200) {
            $errorDetail = json_decode($response, true);
            $errorMessage = $errorDetail['error']['message'] ?? 'Error desconocido';

            return [
                'success' => false,
                'message' => 'Error al conectar con Gemini AI (Código: ' . $httpCode . '): ' . $errorMessage,
                'error' => $response
            ];
        }

        $result = json_decode($response, true);

        if (isset($result['candidates'][0]['content']['parts'][0]['text'])) {
            return [
                'success' => true,
                'text' => $result['candidates'][0]['content']['parts'][0]['text']
            ];
        }

        return [
            'success' => false,
            'message' => 'No se pudo obtener respuesta de la IA',
            'error' => $response
        ];
    }

    public function generarIdeasProyecto(string $programa, string $areaInteres = ''): array {
        $prompt = "Genera 5 ideas innovadoras y viables de proyectos de grado para un estudiante de $programa";

        if ($areaInteres) {
            $prompt .= " con interés en $areaInteres";
        }

        $prompt .= ". Para cada idea incluye:\n";
        $prompt .= "1. Título del proyecto\n";
        $prompt .= "2. Breve descripción (2-3 líneas)\n";
        $prompt .= "3. Tecnologías sugeridas (array de strings)\n";
        $prompt .= "4. Nivel de complejidad (Básico/Intermedio/Avanzado)\n\n";
        $prompt .= "IMPORTANTE: Responde ÚNICAMENTE con el JSON, sin texto adicional, sin markdown, sin bloques de código.\n";
        $prompt .= "Usa este formato JSON exacto:\n";
        $prompt .= '{"proyectos": [{"titulo": "", "descripcion": "", "tecnologias": [], "complejidad": ""}]}';

        return $this->generarContenido($prompt);
    }

    public function mejorarDescripcion(string $titulo, string $descripcion): array {
        $prompt = "Mejora la siguiente descripción de proyecto de grado:\n\n";
        $prompt .= "Título: $titulo\n";
        $prompt .= "Descripción actual: $descripcion\n\n";
        $prompt .= "Proporciona una descripción mejorada que sea:\n";
        $prompt .= "- Clara y profesional\n";
        $prompt .= "- Incluya objetivos\n";
        $prompt .= "- Mencione el impacto esperado\n";
        $prompt .= "- Sea concisa (máximo 200 palabras)\n";

        return $this->generarContenido($prompt);
    }

    public function analizarViabilidad(string $titulo, string $descripcion, string $programa): array {
        $prompt = "Analiza la viabilidad del siguiente proyecto de grado:\n\n";
        $prompt .= "Título: $titulo\n";
        $prompt .= "Descripción: $descripcion\n";
        $prompt .= "Programa: $programa\n\n";
        $prompt .= "Proporciona un análisis que incluya:\n";
        $prompt .= "1. Viabilidad técnica (número del 1-10)\n";
        $prompt .= "2. Viabilidad de tiempo (número del 1-10)\n";
        $prompt .= "3. Recursos necesarios (array de strings)\n";
        $prompt .= "4. Posibles desafíos (array de strings)\n";
        $prompt .= "5. Recomendaciones (array de strings)\n\n";
        $prompt .= "IMPORTANTE: Responde ÚNICAMENTE con el JSON, sin texto adicional.\n";
        $prompt .= "Formato JSON exacto:\n";
        $prompt .= '{"viabilidad_tecnica": 0, "viabilidad_tiempo": 0, "recursos": [], "desafios": [], "recomendaciones": []}';

        return $this->generarContenido($prompt);
    }

    public function generarObjetivos(string $titulo, string $descripcion): array {
        $prompt = "Genera objetivos SMART para el siguiente proyecto de grado:\n\n";
        $prompt .= "Título: $titulo\n";
        $prompt .= "Descripción: $descripcion\n\n";
        $prompt .= "Proporciona:\n";
        $prompt .= "1. Un objetivo general (string)\n";
        $prompt .= "2. 4-5 objetivos específicos (array de strings)\n";
        $prompt .= "Los objetivos deben ser: Específicos, Medibles, Alcanzables, Relevantes y Temporales\n\n";
        $prompt .= "IMPORTANTE: Responde ÚNICAMENTE con el JSON, sin texto adicional.\n";
        $prompt .= "Formato JSON exacto:\n";
        $prompt .= '{"objetivo_general": "", "objetivos_especificos": []}';

        return $this->generarContenido($prompt);
    }
}