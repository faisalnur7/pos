<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Cache;

class CacheClearController extends Controller
{

    public function index()
    {
        Cache::flush();
        return 'done';
    }
}
