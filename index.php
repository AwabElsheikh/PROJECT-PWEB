<?php
ob_start();
/**
 * CodeIgniter
 *
 * Front controller for CodeIgniter 3 (index.php)
 */

//---------------------------------------------------------------
// APPLICATION ENVIRONMENT
//
// You can load different configurations depending on your
// environment. Default is 'development'. Set CI_ENV in your
// Apache vhost or environment to override.
//---------------------------------------------------------------
if (isset($_SERVER['CI_ENV']))
{
    define('ENVIRONMENT', $_SERVER['CI_ENV']);
}
else
{
    define('ENVIRONMENT', 'development');
}

if (defined('ENVIRONMENT'))
{
    switch (ENVIRONMENT)
    {
        case 'development':
            error_reporting(-1);
            ini_set('display_errors', 1);
            // Suppress PHP 8.2+ deprecation warnings but show all other errors
            error_reporting(error_reporting() & ~8192);
        break;

        case 'testing':
        case 'production':
            ini_set('display_errors', 0);
            if (version_compare(PHP_VERSION, '5.3', '>='))
            {
                error_reporting(E_ALL & ~E_NOTICE & ~E_DEPRECATED & ~E_STRICT & ~E_USER_NOTICE & ~E_USER_DEPRECATED);
            }
            else
            {
                error_reporting(E_ALL & ~E_NOTICE & ~E_STRICT & ~E_USER_NOTICE);
            }
        break;

        default:
            header('HTTP/1.1 503 Service Unavailable.', TRUE, 503);
            echo 'The application environment is not set correctly.';
            exit(1); // EXIT_ERROR
    }

}

// Path to the system folder
$system_path = 'system';

// Path to the application folder
$application_folder = 'application';

// --------------------------------------------------------------------
//  Resolve the system path for increased reliability
// --------------------------------------------------------------------

// Set the current directory correctly for CLI requests
if (defined('STDIN'))
{
    chdir(dirname(__FILE__));
}

if (realpath($system_path) !== FALSE)
{
    $system_path = realpath($system_path).'/';
}

// ensure there's a trailing slash
$system_path = rtrim($system_path, '/').'/';

if ( ! is_dir($system_path))
{
    header('HTTP/1.1 503 Service Unavailable.', TRUE, 503);
    echo 'Your system folder path does not appear to be set correctly. Please open the following file and correct this: '.__FILE__;
    exit(3); // EXIT_CONFIG
}

// --------------------------------------------------------------------
//  Define main path constants
// --------------------------------------------------------------------
define('SELF', pathinfo(__FILE__, PATHINFO_BASENAME));
define('FCPATH', dirname(__FILE__).'/');
define('BASEPATH', str_replace('\\', '/', $system_path));
define('SYSDIR', trim(strrchr(trim(BASEPATH, '/'), '/'), '/'));

// Application folder
if (is_dir($application_folder))
{
    define('APPPATH', $application_folder.'/');
}
else
{
    if ( ! is_dir(BASEPATH.$application_folder.'/'))
    {
        header('HTTP/1.1 503 Service Unavailable.', TRUE, 503);
        echo 'Your application folder path does not appear to be set correctly. Please open the following file and correct this: '.SELF;
        exit(3); // EXIT_CONFIG
    }

    define('APPPATH', BASEPATH.$application_folder.'/');
}

// Path to the views folder
if ( ! is_dir(APPPATH.'views/'))
{
    header('HTTP/1.1 503 Service Unavailable.', TRUE, 503);
    echo 'Your views folder path does not appear to be set correctly.';
    exit(3); // EXIT_CONFIG
}
define('VIEWPATH', APPPATH.'views/');

// --------------------------------------------------------------------
//  Load the bootstrap file
// --------------------------------------------------------------------
require_once BASEPATH.'core/CodeIgniter.php';
