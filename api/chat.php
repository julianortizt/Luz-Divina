<?php
require_once __DIR__ . '/../includes/bootstrap.php';
$config = require __DIR__ . '/../config.php';
header('Content-Type: application/json; charset=utf-8');
if($_SERVER['REQUEST_METHOD']!=='POST'){ http_response_code(405); echo json_encode(['reply'=>'M?todo no permitido']); exit; }
$raw = file_get_contents('php://input');
$in = json_decode($raw ?: '[]', true);
$msg = trim((string)($in['message'] ?? ''));
$lang = preg_replace('/[^a-z]/','', strtolower((string)($in['lang'] ?? 'es')));
if($msg===''){ echo json_encode(['reply'=>'?C?mo puedo acompa?arte hoy?']); exit; }

$fallbacks = [
  'es'=>'Gracias por abrir tu coraz?n. Respira con calma: la luz divina ya te gu?a. Si deseas, puedo orientarte sobre una lectura de amor, prosperidad o prop?sito, o ayudarte a reservar.',
  'en'=>'Thank you for opening your heart. Breathe calmly: divine light is already guiding you. I can help you choose a love, prosperity, or purpose reading, or assist with booking.',
  'pt'=>'Obrigado por abrir seu cora??o. Respire com calma: a luz divina j? est? guiando voc?. Posso ajudar com uma leitura de amor, prosperidade ou prop?sito, ou com a reserva.',
  'fr'=>"Merci d'ouvrir votre c?ur. Respirez calmement : la lumi?re divine vous guide d?j?. Je peux vous orienter vers une lecture amour, prosp?rit? ou but, ou vous aider ? r?server.",
  'it'=>'Grazie per aprire il tuo cuore. Respira con calma: la luce divina ti sta gi? guidando. Posso aiutarti con una lettura su amore, prosperit? o scopo, oppure con la prenotazione.',
];
$fallback = $fallbacks[$lang] ?? $fallbacks['es'];

$apiKey = trim((string)($config['groq_api_key'] ?? $config['openai_api_key'] ?? ''));
$model = trim((string)($config['groq_model'] ?? 'llama-3.3-70b-versatile'));
if($apiKey===''){
  $m = mb_strtolower($msg);
  if(strpos($m,'amor')!==false) $fallback = ($lang==='es') ? 'Siento tu inter?s en el amor. Una lectura de amor puede darte claridad sobre v?nculos, sanaci?n y armon?a del coraz?n. ?Deseas reservarla?' : $fallback;
  elseif(strpos($m,'dinero')!==false||strpos($m,'prosper')!==false||strpos($m,'abundan')!==false) $fallback = ($lang==='es') ? 'La abundancia tambi?n es un camino espiritual. Una lectura de prosperidad puede ayudarte a ver bloqueos y oportunidades con claridad divina. ?Te gustar?a reservar?' : $fallback;
  echo json_encode(['reply'=>$fallback]); exit;
}

$system = "Eres el asistente espiritual de 'Luz Divina Consultas Espirituales'. Responde en el idioma del usuario ({$lang}) con tono c?lido, respetuoso, espiritual y profesional. No hagas promesas absolutas, no des consejos m?dicos/legales/financieros. Puedes orientar sobre lecturas de baraja espa?ola, reservas, productos y bienestar espiritual. S? breve y claro.";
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
