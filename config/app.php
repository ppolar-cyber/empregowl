<?php

// Configurações gerais da aplicação

define('APP_NAME', 'Conecta Emprego');
define('APP_URL', 'http://localhost/conecta-emprego/public');
define('APP_VERSION', '1.0.0');

// Ambiente: 'development' ou 'production'
define('APP_ENV', 'development');

// Exibir erros somente em desenvolvimento
if (APP_ENV === 'development') {
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', 0);
    error_reporting(0);
}

// Timezone padrão Brasil
date_default_timezone_set('America/Sao_Paulo');
