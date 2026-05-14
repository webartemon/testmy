<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Validator;

class SitesController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    public function index()
    {
        $sites = json_decode(file_get_contents(storage_path('app/api.json')));

        return view('panel.sites.index', compact('sites'));
    }
    public function add(Request $req)
    {
        return view('panel.sites.add');
    }

    public function edit()
    {
        $sites = json_decode(file_get_contents(storage_path('app/api.json')));

        if(isset($sites->{request('site')})){
            $site = $sites->{request('site')};
        }else{
            abort(404);
        }


        return view('panel.sites.edit', compact('site'));
    }
    public function delete()
    {
        $path = storage_path('app/api.json');

        $data = json_decode(file_get_contents($path), true) ?? [];

        $key = request('site');

        if (isset($data[$key])) {
            unset($data[$key]);

            file_put_contents($path, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

            return redirect()->route('panel.api')->with('success', 'Сайт удален!');
        }

        return redirect()->route('panel.api')->with('error', 'Сайт не найден');
    }

    public function save(Request $req)
    {
        $path = storage_path('app/api.json');

        $string = [
            'url' => ['required'],
            'key' => ['required'],
        ];

        $customMessages = [
            'url' => 'Поле "URL страницы api" обязательно к заполнению!',
            'key.required' => 'Укажите API ключ!',

        ];

        $validator = Validator::make($req->all(), $string, $customMessages);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $data = [];
        if (file_exists($path)) {
            $content = file_get_contents($path);
            $data = json_decode($content, true) ?? [];
        }

        $site_url = parse_url($req->input('url'), PHP_URL_HOST);

        $data[$site_url] = [
            'site'       => $site_url,
            'api'       => $req->input('url'),
            'key'       => $req->input('key'),
            'active'       => true,
            'created_at' => now()->toDateTimeString()
        ];

        file_put_contents($path, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

        return response()->json(['status' => 'success', 'text' => 'Сайт успешно сохранен', 'reset' => true]);
    }
}
