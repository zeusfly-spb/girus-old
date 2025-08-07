<?php

class Base_SentryLog {

    public static function log($exc) {
        $conf = Zend_Registry::get('config');
        if (! (empty($conf->sentry_dsn) && empty($conf->sentry_env)) && $exc instanceof Exception) {
            $client = new Raven_Client(['dsn' => $conf->sentry_dsn, 'environment' => $conf->sentry_env]);
            $client->captureException($exc);
        }
    }

}
