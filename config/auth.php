<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Número de cada cargo (igual ao seu banco)
const PERFIL_PLENO    = 1;
const PERFIL_OPERADOR = 2;
const PERFIL_MASTER   = 3;

// Qual é o cargo de quem está logado
function perfilAtual() {
    return (int) ($_SESSION['perfil'] ?? 0);
}

// Está logado?
function logado() {
    return !empty($_SESSION['id']);
}

// Master e Pleno podem editar/excluir. Operador não.
function podeGerenciar() {
    return in_array(perfilAtual(), [PERFIL_PLENO, PERFIL_MASTER], true);
}

// Bloqueia quem não pode editar/excluir
function exigeGerenciar() {
    if (!logado() || !podeGerenciar()) {
        http_response_code(403);
        echo '0';
        exit;
    }
}

// Bloqueia quem não está logado
function exigeLogin() {
    if (!logado()) {
        http_response_code(401);
        echo '0';
        exit;
    }
}