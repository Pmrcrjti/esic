<?php

/**
 * Helper para renderizar mensagens flash em páginas
 * Inclua este arquivo antes de fechar </body>
 */

require_once __DIR__ . '/FlashMessage.php';

// Pegar todas as mensagens flash
$flashMessages = FlashMessage::getAll();

// Se houver mensagens, renderizar como JSON escondido
if (!empty($flashMessages)) {
    echo '<script id="flash-messages-data" type="application/json">';
    echo json_encode($flashMessages, JSON_UNESCAPED_UNICODE);
    echo '</script>';
}
