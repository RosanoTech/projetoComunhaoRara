<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Número de cada cargo (igual ao seu banco)
const PERFIL_PLENO    = 1;
const PERFIL_OPERADOR = 2;
const PERFIL_MASTER   = 3;

// Cargo de quem está logado
function perfilAtual() {
    return (int) ($_SESSION['perfil'] ?? 0);
}

// ID do login de quem está logado
function meuId() {
    return (int) ($_SESSION['id'] ?? 0);
}

function logado() {
    return !empty($_SESSION['id']);
}

function ehMaster() {
    return perfilAtual() === PERFIL_MASTER;
}

// Master e Pleno podem editar/excluir membros e convertidos. Operador não.
function podeGerenciar() {
    return in_array(perfilAtual(), [PERFIL_PLENO, PERFIL_MASTER], true);
}

// ---------- Regra do CPF ----------

// Master vê o CPF de todos. Pleno e Operador veem só o próprio.
// Para que NINGUÉM além do Master veja nenhum CPF, troque o "return" abaixo por: return false;
function podeVerCpf($cpfAlvo) {
    if (ehMaster()) return true;
    $meu = (string) ($_SESSION['cpf'] ?? '');
    return $meu !== '' && (string) $cpfAlvo === $meu;
}

// ---------- Regras de LOGINS ----------

// Todo mundo altera a PRÓPRIA senha. Só o Master altera a de outros logins.
function podeEditarLogin($idAlvo) {
    $idAlvo = (int) $idAlvo;
    if (!logado() || perfilAtual() <= 0) return false;
    if (ehMaster()) return true;
    return $idAlvo === meuId();
}

// Só o Master exclui, e nunca o próprio login.
function podeExcluirLogin($idAlvo) {
    $idAlvo = (int) $idAlvo;
    if ($idAlvo === meuId()) return false;
    return ehMaster();
}

// Só o Master muda o perfil, e nunca o do próprio login.
function podeMudarPerfil($idAlvo) {
    $idAlvo = (int) $idAlvo;
    return ehMaster() && $idAlvo !== meuId();
}

// ---------- Bloqueios ----------

function exigeLogin() {
    if (!logado()) {
        http_response_code(401);
        echo '0';
        exit;
    }
}

function exigeGerenciar() {
    if (!logado() || !podeGerenciar()) {
        http_response_code(403);
        echo '0';
        exit;
    }
}