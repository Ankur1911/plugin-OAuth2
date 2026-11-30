<?php

/**
 * Matomo - free/libre analytics platform
 *
 * @link    https://matomo.org
 * @license https://www.gnu.org/licenses/gpl-3.0.html GPL v3 or later
 */

// getallheaders() is not defined by every SAPI (the CLI has none). The Authorization header is missing
// from what it returns on CGI/FastCGI, so tests set $GLOBALS['oauth2_test_request_headers'] to the list
// the SAPI reports. Without that override it lists the HTTP_* server variables, like Apache does.
if (!function_exists('getallheaders')) {
    function getallheaders(): array
    {
        if (isset($GLOBALS['oauth2_test_request_headers'])) {
            return $GLOBALS['oauth2_test_request_headers'];
        }

        $headers = [];
        foreach ($_SERVER as $key => $value) {
            if (strpos($key, 'HTTP_') === 0) {
                $headers[ucwords(strtolower(str_replace('_', '-', substr($key, 5))), '-')] = $value;
            }
        }

        return $headers;
    }
}
