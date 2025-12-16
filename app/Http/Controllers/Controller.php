<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController; // <--- 1. Import ini

class Controller extends BaseController // <--- 2. Wajib extends ini
{
    use AuthorizesRequests, ValidatesRequests;
}
