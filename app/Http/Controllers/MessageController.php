<?php

namespace App\Http\Controllers;

use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class MessageController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        Message::create($request->validate([
            'name' => ['required','string','max:100'],
            'email' => ['required','email','max:254'],
            'subject' => ['required','string','max:150'],
            'message' => ['required','string','max:5000'],
        ]));
        return to_route('home');
    }

    public function index(): Response
    {
        return Inertia::render('Inbox', ['messages' => Message::latest('id')->get()]);
    }

    public function read(Message $message): RedirectResponse
    {
        $message->read_at = now();
        $message->save();
        return back();
    }
}
