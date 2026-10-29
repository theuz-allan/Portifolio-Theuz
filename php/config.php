<?php
declare(strict_types=1);

/*
 * Este arquivo NÃO contém senhas e pode ir para o GitHub.
 * Os dados reais são lidos, nesta ordem, de:
 *   1) ../../portfolio-config.php  (fora da pasta pública do site: o ideal na hospedagem)
 *   2) php/config.local.php        (ignorado pelo Git: usado no seu computador)
 *   3) variáveis de ambiente PORTFOLIO_HOST, PORTFOLIO_PORT, PORTFOLIO_NAME,
 *      PORTFOLIO_USER, PORTFOLIO_PASS e PORTFOLIO_IP_SALT
 */

function config(string $chave, string $padrao = ''): string
{
    static $local = null;

    if ($local === null) {
        $local = [];
        $candidatos = [
            dirname(__DIR__, 2) . '/portfolio-config.php',
            __DIR__ . '/config.local.php',
        ];
        foreach ($candidatos as $arquivo) {
            if (is_file($arquivo)) {
                $local = (array) require $arquivo;
                break;
            }
        }
    }

    $valor = $local[$chave] ?? getenv('PORTFOLIO_' . strtoupper($chave));

    return ($valor === false || $valor === null || $valor === '') ? $padrao : (string) $valor;
}

function conectar(): PDO
{
    $dsn = sprintf(
        'mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
        config('host', '127.0.0.1'),
        config('port', '3306'),
        config('name', 'portfolio_matheus')
    );

    return new PDO($dsn, config('user'), config('pass'), [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);
}