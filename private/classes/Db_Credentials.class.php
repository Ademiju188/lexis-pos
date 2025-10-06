<?php

/*

This Web Application was developed by LexisPOS With KWED ON JUNE 2019.

-----------LEXISPOS CONTATCT----------

FULLNAME:   MICHAEL MUKOLU BANWUZIA (MIKI)
FACEBOOK:   https://web.facebook.com/infolexispos/
TWITTER:    https://twitter.com/miki_20061/
EMAIL:      jomaxcomputers@outlook.com
PHONE:      +2348063908486 / +2348173948669
WEBSITE:    https://www.lexispos.com/

-----------KWED'S CONTATCT----------

FULLNAME:   WILLIAMS KINGSLEY (KWED)
FACEBOOK:   https://web.facebook.com/kwedbh/
TWITTER:    https://twitter.com/Kwedbh/
INSTAGRAM:  https://www.instagram.com/kwedbh1
EMAIL:      kwedng@gmail.com / kingsleywilliamsdaniel@gmail.com / kwedng@outlook.com
PHONE:      +2348106164751 / +2349078728644
WEBSITE:    https://www.kwed.website/

-----------WARNING----------

This Web App should not been used in any form without the prior notice written to the above contacts

-------- ADJUSTED BY -------------
    FULLNAME:   EMMANUEL ADEMIJU
    EMAIL:      ademijuemmanuel188@gmail.com
    PHONE:      +2348130974397
-----------------------------------
This script below allows multiple departments to work with one application
*/

class Db_Credentials
{
    private static $config = null;
    
    private static function loadConfig()
    {
        if (self::$config === null) {
            $configFile = __DIR__ . '/config.json';
            if (!file_exists($configFile)) {
                throw new Exception('Configuration file not found');
            }
            self::$config = json_decode(file_get_contents($configFile), true);
        }
        return self::$config;
    }


    private static function getEnvironment()
    {
        $host = $_SERVER['HTTP_HOST'];
        // Detect local environment (including IP addresses and .localto.net domains)
        if (strpos($host, 'localhost') !== false || 
            strpos($host, '127.0.0.1') !== false ||
            strpos($host, '.localto.net') !== false ||
            preg_match('/^192\.168\.\d+\.\d+/', $host) ||
            preg_match('/^10\.\d+\.\d+\.\d+/', $host)) {
            return 'local';
        }
        return 'production';
    }

    private static function getDepartmentKey()
    {
        $env = self::getEnvironment();
        
        if ($env === 'production') {
            // Production - use subdomain
            $host = strtok($_SERVER['HTTP_HOST'], ':');
            $parts = explode('.', $host);
            if (count($parts) > 2) {
                return $parts[0];
            }
            return null;
        } else {
            // Local development - use path segment (works for both localhost and IP addresses)
            $path = parse_url(get_current_path(), PHP_URL_PATH);
            $segments = explode('/', trim($path, '/'));
            return $segments[0] ?? null; // First path segment
        }
    }

    static public function set_locahost()
    {
        $config = self::loadConfig();
        $env = self::getEnvironment();
        return $config['environments'][$env]['server'];
    }

    static public function set_username()
    {
        $config = self::loadConfig();
        $env = self::getEnvironment();
        $department = self::getDepartmentKey();
        
        if ($department && isset($config['environments'][$env]['departments'][$department])) {
            return $config['environments'][$env]['departments'][$department]['db_user'];
        }
        return $config['environments'][$env]['default']['db_user'];
    }

    static public function set_password()
    {
        $config = self::loadConfig();
        $env = self::getEnvironment();
        $department = self::getDepartmentKey();
        
        if ($department && isset($config['environments'][$env]['departments'][$department])) {
            return $config['environments'][$env]['departments'][$department]['db_pass'];
        }
        return $config['environments'][$env]['default']['db_pass'];
    }

    static public function set_Dbname()
    {
        $config = self::loadConfig();
        $env = self::getEnvironment();
        $department = self::getDepartmentKey();
        
        if ($department && isset($config['environments'][$env]['departments'][$department])) {
            return $config['environments'][$env]['departments'][$department]['db_name'];
        }
        return $config['environments'][$env]['default']['db_name'];
    }
}