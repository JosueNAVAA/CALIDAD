<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MessageController extends Controller
{
    //  Metodos para que el usuario pueda enviar mensajes al perfil administrador 

   
    public function create()
    {
        
        $admin = User::where('is_admin', true)->first();

        return view('evaluations.user.messages.create', compact('admin'));
    }

    
    public function store(Request $request)
    {
        $request->validate([
            'subject' => 'required|string|max:255',
            'message_body' => 'required|string',
        ]);

        $admin = User::where('is_admin', true)->first();

        Message::create([
            'sender_id' => Auth::id(),
            'receiver_id' => $admin->id,
            'subject' => $request->subject,
            'message_body' => $request->message_body,
        ]);

        return redirect()->route('dashboard')->with('success', '¡Tu mensaje ha sido enviado al administrador!');
    }

   
    public function index()
    {
        $messages = Message::where('receiver_id', Auth::id())
                            ->with('sender')
                            ->orderBy('created_at', 'desc')
                            ->get();

        return view('admin.messages.index', compact('messages'));
    }

   
    public function show(Message $message)
    {
        
        if ($message->receiver_id !== Auth::id()) {
            abort(403, 'No tienes permiso para ver este mensaje.');
        }

        $message->markAsRead();

       
        return view('admin.messages.show', compact('message'));
    }



    public function destroy(Message $message)
{
   
    if ($message->receiver_id !== Auth::id()) {
        abort(403, 'No tienes permiso para eliminar este mensaje.');
    }

    $message->delete();

    return redirect()->route('admin.messages.index')
        ->with('success', 'Mensaje eliminado correctamente.');
}
}
