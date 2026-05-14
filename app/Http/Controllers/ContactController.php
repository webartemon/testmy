<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Feedback;
use Validator;

class ContactController extends Controller
{
    public function index()
    {
        return view('pages.static.contacts');
    }

    public function send(Request $req)
    {

        $string = [
            'name' => ['required'],
            'email' => ['required', 'email'],
            'msg' => ['required', 'max:255'],
        ];

        $customMessages = [
            'name.required' => 'Вы не указали ваше имя',
            'email.required' => 'Вы не указали email',
            'msg.required' => 'Вы не указали сообщение',
            'email.email' => 'Email неверен!',
        ];
        $validator = Validator::make($req->all(), $string, $customMessages);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }


        $contact = new Feedback();
        $contact->text = $req->input('msg');
        $contact->email = $req->input('email');
        $contact->name = $req->input('name');
        $contact->subject = '';
        $contact->ip = $req->ip();
        $contact->ua = $req->header('User-Agent');
        $contact->save();

        sendTelegram('Имя: '.$req->input('name').' ('.$_SERVER['HTTP_HOST'].')'."\n".'Email: '.$req->input('email')."\n".'Сообщение: '.$req->input('msg')."\n\n".'IP: '.$req->ip()."\n".'User Agent: '.$req->header('User-Agent'));


        return response()->json(['status' => 'success', 'text' => 'Ваше сообщение отправлено модератору на проверку.']);
    }

    public function sendDmca(Request $req)
    {

        $string = [
            'subj' => ['required'],
            'name' => ['required'],
            'desc' => ['required'],
            'email' => ['required', 'email'],
            'msg' => ['required', 'max:255'],
        ];

        $customMessages = [
            'subj.required' => 'Вы не указали тип заявителя',
            'desc.required' => 'Вы не указали "Описание охраняемого произведения"',
            'name.required' => 'Вы не указали ваше имя',
            'email.required' => 'Вы не указали email',
            'msg.required' => 'Вы не указали сообщение',
            'email.email' => 'Email неверен!',
        ];
        $validator = Validator::make($req->all(), $string, $customMessages);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }


        $contact = new Feedback();
        $contact->text = $req->input('msg');
        $contact->email = $req->input('email');
        $contact->name = $req->input('name');
        $contact->subject = $req->input('subj');
        $contact->ip = $req->ip();
        $contact->ua = $req->header('User-Agent');
        $contact->save();

        sendTelegram('Имя: '.$req->input('name').' ('.$_SERVER['HTTP_HOST'].')'."\n".'Email: '.$req->input('email')."\n".'Тема: '.$req->input('subj')."\n".'Сообщение: '.$req->input('msg')."\n".$req->input('desc')."\n\n".'IP: '.$req->ip()."\n".'User Agent: '.$req->header('User-Agent'));


        return response()->json(['status' => 'success', 'text' => 'Ваше сообщение отправлено модератору на проверку.']);
    }
}
