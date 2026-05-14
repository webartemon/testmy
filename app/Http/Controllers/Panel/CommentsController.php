<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Models\Comment;
class CommentsController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $comments = Comment::orderBy('created_at', 'desc')->paginate(25);

        return view('panel.comments.index', compact('comments'));
    }


    public function delete()
    {
        $file = Comment::find(request('id'));

        if ($file) {
            $file->delete();
            return redirect()->route('panel.comments')->with('success', 'Файл Комментарий!');
        }


        return redirect()->route('panel.comments')->with('error', 'Комментарий не найден');
    }
}
