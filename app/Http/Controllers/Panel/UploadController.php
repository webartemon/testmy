<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Artisan;
use Validator;
use Cache;

class UploadController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    public function start()
    {
        $files = \Storage::disk('local')->files('uploads');

        Cache::put('upload_progress', [
            'current' => 0,
            'total'   => 0,
            'errors'  => [],
            'status'  => (count($files) == 0 ? 'done' : 'queued'),
        ]);

        Artisan::call('files:upload', [
            '--categories' => (!empty(request('categories')) ? implode(',', request('categories')) : null),
            '--genres' => (!empty(request('genres')) ? implode(',', request('genres')) : null),
            '--pages' => (!empty(request('pages')) ? implode(',', request('pages')) : null),
        ]);

        return response()->json(['status' => (count($files) == 0 ? 'done' : 'started')]);
    }
    public function stop()
    {
        Cache::put('upload_progress', [
            'current' => 0,
            'total'   => 0,
            'errors'  => [],
            'status'  => 'stopped',
        ]);
        Cache::put('upload_progress.stop', true);

        return response()->json(['status' => 'stopping']);
    }
}
