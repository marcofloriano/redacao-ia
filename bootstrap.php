<?php
// Persistir mensagens e variáveis importantes entre requisições e arquivos diferentes
session_start();
// Composer
require __DIR__ . '/vendor/autoload.php';
// Carregar .env para variáveis do ambiente
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();
// Obter API KEY do .env
if (!isset($_SESSION['apiKey'])) {
    $_SESSION['apiKey'] = $_ENV['OPENAI_API_KEY'] ?? null;
}
