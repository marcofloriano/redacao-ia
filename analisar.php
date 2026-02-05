<?php
require 'bootstrap.php';
$_SESSION['mensagem'] .= "Análise iniciada.<br />";
// Verificar chave
if($_SESSION['apiKey'] != null) {
    $_SESSION['mensagem'] .= 'API Key encontrada.<br />';    
} else {
    $_SESSION['mensagem'] .= '<b>API Key não encontrada.</b><br />';
}  

$apiKey = $_SESSION['apiKey'];
$client = OpenAI::client($apiKey);

$path = __DIR__ . '/uploads/redacao1.jpeg';
if (!is_file($path)) {
    throw new RuntimeException("Imagem não encontrada: {$path}");
}

$mime = mime_content_type($path) ?: 'image/jpeg';
$bytes = file_get_contents($path);
if ($bytes === false) {
    throw new RuntimeException("Falha ao ler imagem: {$path}");
}

$dataUrl = "data:{$mime};base64," . base64_encode($bytes);

$response = $client->responses()->create([
    'model' => 'gpt-5.1',
    'instructions' => implode("\n", [
        "Você é um corretor de redação de concurso público.",
        "Seja objetivo e técnico.",
        "Não transcreva o texto da redação.",
        "Se não conseguir ler um trecho, marque como [ilegível] e siga.",
        "Responda em português do Brasil.",
        "Formato obrigatório: lista curta (bullets).",
        "Observe os seguintes critérios: 
        A Prova Dissertativa Redação consiste na produção de um texto dissertativo argumentativo, em prosa, com até 33 linhas , elaborado em formulário próprio e sem qualquer identificação do candidato. A correção será realizada exclusivamente a partir do texto definitivo transcrito na Folha de Resposta, sendo o rascunho desconsiderado. A prova vale de 0 a 40 pontos e é avaliada por banca especializada, seguindo critérios rigorosos.

        A avaliação está dividida em quatro critérios principais. O primeiro é o Tema , que verifica se o texto atende integralmente ao assunto proposto. A fuga total ao tema implica nota zero , sem análise dos demais aspectos.

        O segundo critério é a Estrutura (gênero/tipo de texto e coerência) . Avalia-se se o candidato produziu efetivamente um texto dissertativo-argumentativo, com introdução, desenvolvimento e conclusão, além da defesa clara de um ponto de vista. Espera-se objetividade, argumentação consistente, autonomia textual e articulação lógica das ideias . O uso de primeira pessoa, a referência direta à proposta ou aos textos de apoio e a ausência de posicionamento podem gerar penalizações . A fuga ao gênero textual também resulta em nota zero.

        O terceiro critério é a Língua (modalidade e registro) , que analisa o domínio da norma-padrão da língua portuguesa. São observados aspectos como ortografia, acentuação, pontuação, concordância, regência e escolha vocabular adequada ao registro formal . Textos muito curtos ou com letra ilegível sofrem perda de pontos, podendo até ser anulados se estiverem predominantemente ilegíveis.

        O quarto critério é a Coesão , responsável por avaliar o uso adequado de conectivos e outros mecanismos linguísticos que garantem a articulação entre frases, períodos e parágrafos . Problemas como ausência de conectivos, parágrafos desproporcionais, repetições excessivas ou texto em bloco único comprometem a pontuação.

        Além desses critérios, há situações que acarretam nota zero , como fuga ao tema ou ao gênero, texto em branco, identificação do candidato, uso de outra língua, cópia de textos da coletânea, plágio, reprodução de modelos prontos, extensão insuficiente (menos de 7 linhas ou menos de 8 linhas autorais) , ou escrita fora do espaço delimitado.

        ",
    ]),
    'input' => [
        [
            'role' => 'user',
            'content' => [
                [
                    'type' => 'input_text',
                    'text' => 'Leia o texto da imagem. Ele corresponde a uma redação de concurso.'
                ],
                [
                    'type' => 'input_image',
                    'image_url' => $dataUrl,
                ],
            ],
        ],
    ],
]);

$_SESSION['resultado'] .= $response->outputText;  

?>