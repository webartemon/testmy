<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use Validator;
use Cache;

class UploadProgressController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    public function index()
    {
        return response()->json(Cache::get('upload_progress', [
            'current' => 0,
            'total' => 0,
            'errors' => [],
            'status' => 'idle',
        ]));
    }
}
