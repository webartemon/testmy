<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Genre;
use Illuminate\Http\Request;
use App\Services\AudioAnalyzer;
use Validator;
use Cache;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class HomeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $progress = Cache::get('upload_progress');

        if ($progress && in_array($progress['status'], ['done', 'stopped', 'stopping'])) {
            Cache::put('upload_progress', [
                'current' => 0,
                'total' => 0,
                'errors' => [],
                'status' => 'idle',
            ]);
        }

        $page   = LengthAwarePaginator::resolveCurrentPage();
        $perPage = 15;

        $mp3Files = \Storage::disk('local')->files('uploads');

        $files = array_map(function ($file) {
            return basename($file);
        }, array_filter($mp3Files, function ($file) {
            return strtolower(pathinfo($file, PATHINFO_EXTENSION)) === 'mp3';
        }));


        $files = collect($files);

        $items = $files
            ->slice(($page - 1) * $perPage, $perPage)
            ->values();

        $paginator = new LengthAwarePaginator(
            $items,
            $files->count(),
            $perPage,
            $page,
            [
                'path' => $request->url(),
                'query' => $request->query(),
            ]
        );

        return view('panel.home', ['files' => $paginator]);
    }

    public function edit()
    {
        $fileDecode = base64_decode(request('file'));

        if (!\Storage::disk('local')->exists('uploads/' . $fileDecode)) {
            abort(404);
        }

        $file = AudioAnalyzer::analyze(storage_path('app/uploads/' . $fileDecode), 'tags');

        return view('panel.uploads.edit', compact('file'));
    }

    public function delete()
    {
        $fileDecode = base64_decode(request('file'));

        if (\Storage::disk('local')->exists('uploads/' . $fileDecode)) {

            unlink(storage_path('app/uploads/' . $fileDecode));

            return redirect()->route('panel.home')->with('success', 'Файл удален!');
        }


        return redirect()->route('panel.home')->with('error', 'Файл не найден');
    }

    public function save(Request $req)
    {

        $string = [
            'artist' => ['required'],
            'title' => ['required'],

        ];

        $customMessages = [
            'artist.required' => 'Поле "Исполнитель" обязательно к заполнению!',
            'title.required' => 'Поле "Название" обязательно к заполнению!',


        ];

        $validator = Validator::make($req->all(), $string, $customMessages);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        if (!\Storage::disk('local')->exists('uploads/' . request('file'))) {
            abort(404);
        }

        $mp3 = AudioAnalyzer::analyze(storage_path('app/uploads/' . request('file')), 'tags');

        if ($req->hasFile('userfile')) {
            $fileUpload = $req->file('userfile');

            $mp3['cover'] = file_get_contents($fileUpload->getRealPath());
            $mp3['mime'] = mime_content_type($fileUpload->getRealPath());
        }

        $tags = [
            'artist' => [request('artist') ?: ''],
            'title' => [request('title') ?: ''],
            'year' => [$mp3['year'] ?: ''],
        ];

        if(request('delete_cover') != 1){
            if(!empty($mp3['cover'])) {
                $tags['attached_picture'] = [
                    [
                        'data' => (!empty($mp3['cover']) ? $mp3['cover'] : ''),
                        'picturetypeid' => 0x03,
                        'description' => 'Cover',
                        'mime' => !empty($mp3['mime']) != null ? $mp3['mime'] : '',
                    ]
                ];
            }
        }

        AudioAnalyzer::writeTags(request('file'), $tags, (request('delete_cover') == 1 ? true : false));

        return response()->json(['status' => 'success', 'text' => 'Файл успешно сохранен']);
    }
}
