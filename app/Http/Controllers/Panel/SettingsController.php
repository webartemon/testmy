<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Validator;

class SettingsController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth');
    }
    public function index()
    {
        $ftp = json_decode(file_get_contents(storage_path('app/settings.json')));

        return view('panel.settings.index', compact('ftp'));
    }

    public function save(Request $req)
    {
        $path = storage_path('app/');

        if($req->input('settings')['method'] == 'ftp'){
            $string = [
                'settings.url' => ['required'],
                'settings.host' => ['required'],
                'settings.root' => ['required'],
                'settings.username' => ['required'],
                'settings.password' => ['required'],
                'settings.port' => ['required'],
                'settings.key' => ['required'],
                'settings.cached' => ['required', 'integer', 'min:0'],
            ];

            $customMessages = [
                'settings.url.required' => 'Укажите URL хранилища!',
                'settings.host.required' => 'Поле "Хост" обязательно к заполнению!',
                'settings.root.required' => 'Поле "Директория" обязательно к заполнению!',
                'settings.username.required' => 'Поле "Логин" обязательно к заполнению!',
                'settings.password.required' => 'Поле "Пароль" обязательно к заполнению!',
                'settings.port.required' => 'Поле "Порт" обязательно к заполнению!',
                'settings.key.required' => 'Укажите API ключ!',
                'settings.cached.required' => 'Укажите время кеширования',
                'settings.cached.integer' => 'Время кеширования должно быть целам числом',

            ];
        }else{
            $string = [
                'settings.local' => ['required'],
                'settings.key' => ['required'],
                'settings.cached' => ['required', 'integer', 'min:0'],
            ];

            $customMessages = [
                'settings.local' => 'Поле "Локальная директория" обязательно к заполнению!',
                'settings.key.required' => 'Укажите API ключ!',
                'settings.cached.required' => 'Укажите время кеширования',
                'settings.cached.integer' => 'Время кеширования должно быть целам числом',
            ];
        }

        $validator = Validator::make($req->all(), $string, $customMessages);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        file_put_contents($path.'settings.json', json_encode($req->input('settings')));

        return response()->json(['status' => 'success', 'text' => 'Настройки сохранены']);
    }
}
