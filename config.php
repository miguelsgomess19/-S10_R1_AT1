<?php

session_start();


date_default_timezone_set('America/Sao_Paulo');

function usuarioLogado() {
    return isset($_SESSION['usuario_nome']);
}

function obterNomeUsuario() {
    return $_SESSION['usuario_nome'] ?? 'Visitante';
}

function obterTema() {
    return $_COOKIE['tema_preferido'] ?? 'claro';
}


function definirTema($tema) {
    setcookie('tema_preferido', $tema, time() + (30 * 24 * 60 * 60), '/');
}