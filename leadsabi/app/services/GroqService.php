<?php
class GroqService {
    private $apiKey;
    private $models = ['llama-3.1-8b-instant','llama-3.3-70b-versatile','gemma2-9b-it'];
    private $url = 'https://api.groq.com/openai/v1/chat/completions';

    public function __construct() {
        $this->apiKey = trim($_ENV['GROQ_API_KEY'] ?? '');
    }
    public function hasKey() { return strlen($this->apiKey) > 10; }

    // returns ['ok'=>bool,'text'=>string]  -- never throws, never returns error text as "reply"
    public function chat($messages) {
        if (!$this->hasKey()) return ['ok'=>false,'text'=>''];
        foreach ($this->models as $model) {
            $payload = json_encode(['model'=>$model,'messages'=>$messages,'temperature'=>0.6,'max_tokens'=>400]);
            $ch = curl_init($this->url);
            curl_setopt_array($ch,[CURLOPT_RETURNTRANSFER=>true,CURLOPT_POST=>true,
                CURLOPT_POSTFIELDS=>$payload,
                CURLOPT_HTTPHEADER=>["Authorization: Bearer {$this->apiKey}","Content-Type: application/json"],
                CURLOPT_TIMEOUT=>12]);
            $resp = curl_exec($ch); $code = curl_getinfo($ch,CURLINFO_HTTP_CODE); curl_close($ch);
            if ($code===200) {
                $j = json_decode($resp,true);
                $txt = $j['choices'][0]['message']['content'] ?? '';
                if (trim($txt)!=='') return ['ok'=>true,'text'=>trim($txt)];
            }
            // 404 = model gone -> try next model; 401 = bad key -> stop
            if ($code===401) break;
        }
        return ['ok'=>false,'text'=>''];
    }
}
