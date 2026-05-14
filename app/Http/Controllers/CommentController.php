<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use Illuminate\Http\Request;
use Validator;

class CommentController extends Controller
{
    public function index($trackId)
    {
        $comments = Comment::where('post_id', $trackId)
            ->orderBy('created_at', 'desc')
            ->paginate(5);

        return response()->json($comments);
    }

    public function store(Request $request)
    {
        $string = [
            'post_id' => ['required', 'integer'],
            'name' => ['required', 'string', 'min:3', 'max:50'],
            'text' => ['required', 'string', 'min:3', 'max:500'],
        ];

        $customMessages = [
            'post_id.required' => 'Невірний ID файлу!',
            'name.min' => 'Ім\'я має містити від 3 до 50 символів.',
            'name.max' => 'Ім\'я має містити від 3 до 50 символів.',
            'text.min' => 'Текст коментаря повинен містити від 3 до 50 символів.',
            'text.max' => 'Текст коментаря повинен містити від 3 до 50 символів.',
        ];
        $validator = Validator::make($request->all(), $string, $customMessages);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }


        $comment = Comment::create([
            'post_id' => $request->post_id,
            'name'     => $request->name,
            'text'     => $request->text,
        ]);

        return response()->json($comment);
    }
}
