<?php

/**
 * Check if app is running in production environment
 */
function isProd()
{
    return strtolower($_ENV['APP_ENV'] ?? '') === 'prod';
}
