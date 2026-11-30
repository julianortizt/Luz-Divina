<?php
require_once __DIR__ . '/../includes/bootstrap.php';
$config = require __DIR__ . '/../config.php';
header('Content-Type: application/json; charset=utf-8');
if($_SERVER['REQUEST_METHOD']!=='POST'){ http_response_code(405); echo json_encode(['reply'=>'Método no permitido']); exit; }
$raw = file_get_contents('php://input');
$in = json_decode($raw ?: '[]', true);
$msg = trim((string)($in['message'] ?? ''));
$lang = preg_replace('/[^a-z]/','', strtolower((string)($in['lang'] ?? 'es')));
if($msg===''){ echo json_encode(['reply'=>'¿Cómo puedo acompañarte hoy?']); exit; }

$fallbacks = [
  'es'=>'Gracias por abrir tu corazón. Respira con calma: la luz divina ya te guía. Si deseas, puedo orientarte sobre una lectura de amor, prosperidad o propósito, o ayudarte a reservar.',
  'en'=>'Thank you for opening your heart. Breathe calmly: divine light is already guiding you. I can help you choose a love, prosperity, or purpose reading, or assist with booking.',
  'pt'=>'Obrigado por abrir seu coração. Respire com calma: a luz divina já está guiando você. Posso ajudar com uma leitura de amor, prosperidade ou propósito, ou com a reserva.',
  'fr'=>"Merci d'ouvrir votre cœur. Respirez calmement : la lumière divine vous guide déjà. Je peux vous orienter vers une lecture amour, prospérité ou but, ou vous aider à réserver.",
  'it'=>'Grazie per aprire il tuo cuore. Respira con calma: la luce divina ti sta già guidando. Posso aiutarti con una lettura su amore, prosperità o scopo, oppure con la prenotazione.',
];
$fallback = $fallbacks[$lang] ?? $fallbacks['es'];

$apiKey = trim((string)($config['groq_api_key'] ?? $config['openai_api_key'] ?? ''));
$model = trim((string)($config['groq_model'] ?? 'llama-3.3-70b-versatile'));
if($apiKey===''){
  $m = mb_strtolower($msg);
  if(strpos($m,'amor')!==false) $fallback = ($lang==='es') ? 'Siento tu interés en el amor. Una lectura de amor puede darte claridad sobre vínculos, sanación y armonía del corazón. ¿Deseas reservarla?' : $fallback;
  elseif(strpos($m,'dinero')!==false||strpos($m,'prosper')!==false||strpos($m,'abundan')!==false) $fallback = ($lang==='es') ? 'La abundancia también es un camino espiritual. Una lectura de prosperidad puede ayudarte a ver bloqueos y oportunidades con claridad divina. ¿Te gustaría reservar?' : $fallback;
  echo json_encode(['reply'=>$fallback]); exit;
}

$system = "Eres el asistente espiritual de 'Luz Divina Consultas Espirituales'. Responde en el idioma del usuario ({$lang}) con tono cálido, respetuoso, espiritual y profesional. No hagas promesas absolutas, no des consejos médicos/legales/financieros. Puedes orientar sobre lecturas de baraja española, reservas, productos y bienestar espiritual. Sé breve y claro.";
$payload = [
  'model' => $model ?: 'llama-3.3-70b-versatile',
  'messages' => [
    ['role'=>'system','content'=>$system],
    ['role'=>'user','content'=>$msg]
  ],
  'max_tokens' => 220,
  'temperature' => 0.7,
];
$ch = curl_init('https://api.groq.com/openai/v1/chat/completions');
curl_setopt_array($ch, [
  CURLOPT_RETURNTRANSFER=>true,
  CURLOPT_POST=>true,
  CURLOPT_HTTPHEADER=>['Content-Type: application/json','Authorization: Bearer '.$apiKey],
  CURLOPT_POSTFIELDS=>json_encode($payload),
  CURLOPT_TIMEOUT=>20,
]);
$res = curl_exec($ch);
$http = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);
if($res===false || $http>=400){
  echo json_encode(['reply'=>$fallback]); exit;
}
$data = json_decode($res,true);
$reply = trim((string)($data['choices'][0]['message']['content'] ?? ''));
if($reply==='') $reply=$fallback;
echo json_encode(['reply'=>$reply]);
