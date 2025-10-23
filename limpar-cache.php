<?php
// Limpar cache do OPcache
if (function_exists('opcache_reset')) {
    opcache_reset();
    echo "✅ OPcache limpo com sucesso!<br>";
} else {
    echo "❌ OPcache não está habilitado<br>";
}

// Limpar cache de stat
if (function_exists('clearstatcache')) {
    clearstatcache(true);
    echo "✅ Stat cache limpo com sucesso!<br>";
}

echo "<br>Cache limpo. <a href='admin-usuarios.php?tipo=administrador'>Testar admin-usuarios.php</a>";
