<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class HttpClient extends BaseConfig
{
    public $default = [
        'base_uri' => '', // Optional base URL for all requests
        'verify' => false, // Disable SSL verification globally
    ];
}
