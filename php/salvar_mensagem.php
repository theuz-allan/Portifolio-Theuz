<?php
declare(strict_types=1);

require __DIR__ . '/config.php';

header('X-Content-Type-Options: nosniff');

// Volta para o contato.html mostrando o aviso certo
// (#enviado, #erro, #limite ou #formulario)
function voltar(string $ancora)
{
    header('Location: ../contato.html#' . $ancora);
    exit;
}

// Remove espaços nas pontas e caracteres de controle (mantém quebras de linha)
function limpar(string $valor): string
{
    $valor = trim($valor);
    return preg_replace('/[^\P{C}\n\r\t]/u', '', $valor) ?? '';
}

// 1) Só aceita envio pelo formulário (POST)
if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    voltar('formulario');
}

// 2) O envio precisa vir do próprio site (Origin ou Referer)
$origem = $_SERVER['HTTP_ORIGIN'] ?? $_SERVER['HTTP_REFERER'] ?? '';
if ($origem !== '') {
    $hostOrigem = parse_url($origem, PHP_URL_HOST);
    $hostSite   = parse_url('//' . ($_SERVER['HTTP_HOST'] ?? ''), PHP_URL_HOST);
    if (!$hostOrigem || !$hostSite || strcasecmp($hostOrigem, $hostSite) !== 0) {
        voltar('erro');
    }
}

// 3) Campo isca (honeypot): pessoas não veem, robôs costumam preencher
if (trim((string)($_POST['website'] ?? '')) !== '') {
    voltar('enviado');
}

// 4) Validação no servidor
$nome     = limpar((string)($_POST['nome'] ?? ''));
$email    = limpar((string)($_POST['email'] ?? ''));
$assunto  = limpar((string)($_POST['assunto'] ?? ''));
$mensagem = limpar((string)($_POST['mensagem'] ?? ''));

if (
    $nome === '' || mb_strlen($nome) > 100 ||
    !filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 150 ||
    mb_strlen($assunto) > 150 ||
    $mensagem === '' || mb_strlen($mensagem) > 3000
) {
    voltar('erro');
}

// 5) Identificação do visitante por hash (o IP em si nunca é guardado)
$sal = config('ip_salt');
if ($sal === '') {
    error_log('Configuração ausente: ip_salt');
    voltar('erro');
}
$ipHash = hash_hmac('sha256', $_SERVER['REMOTE_ADDR'] ?? '', $sal);

// 6) Limite de envios e gravação
try {
    $pdo = conectar();

    $consulta = $pdo->prepare(
        'SELECT COUNT(ip_hash) FROM mensagens
         WHERE ip_hash = :hash AND criado_em > (NOW() - INTERVAL 10 MINUTE)'
    );
    $consulta->execute([':hash' => $ipHash]);
    if ((int) $consulta->fetchColumn() >= 3) {
        voltar('limite');
    }

    $insere = $pdo->prepare(
        'INSERT INTO mensagens (nome, email, assunto, mensagem, ip_hash)
         VALUES (:nome, :email, :assunto, :mensagem, :hash)'
    );
    $insere->execute([
        ':nome'     => $nome,
        ':email'    => $email,
        ':assunto'  => $assunto !== '' ? $assunto : null,
        ':mensagem' => $mensagem,
        ':hash'     => $ipHash,
    ]);
} catch (PDOException $e) {
    error_log('Erro ao salvar mensagem: ' . $e->getMessage());
    voltar('erro');
}

voltar('enviado');