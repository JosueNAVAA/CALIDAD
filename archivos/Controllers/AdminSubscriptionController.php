<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Subscription;
use App\Models\User;
use App\Models\Course; 
use Illuminate\Http\Request;

class SubscriptionController extends Controller
{
    
    public function index()
    {
        $subscriptions = Subscription::with(['user', 'course'])->paginate(15);
        return view('admin.subscriptions.index', compact('subscriptions'));
    }

    
    public function create()
    {
        $users = User::all();
        $courses = Course::all(); 
        return view('admin.subscriptions.create', compact('users', 'courses'));
    }

    
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'course_id' => ['required', 'exists:courses,id'], 
            'status' => ['required', 'string', 'in:active,pending,cancelled'],
            'start_date' => ['required', 'date'],
            'end_date' => ['nullable', 'date', 'after:start_date'],
        ]);

        Subscription::create($validated);

        return redirect()->route('admin.subscriptions.index')->with('success', 'Suscripción creada exitosamente.');
    }

   
    public function edit(Subscription $subscription)
    {
        $users = User::all();
        $courses = Course::with('teacher')->get();
        return view('admin.subscriptions.edit', [
            'subscription' => $subscription,
            'users' => $users,
            'courses' => $courses, 
        ]);
    }

  
    public function update(Request $request, Subscription $subscription)
    {
        $validated = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'course_id' => ['required', 'exists:courses,id'], 
            'status' => ['required', 'string', 'in:active,pending,cancelled'],
            'start_date' => ['required', 'date'],
            'end_date' => ['nullable', 'date', 'after:start_date'],
        ]);

        $subscription->update($validated);

        return redirect()->route('admin.subscriptions.index')->with('success', 'Suscripción actualizada exitosamente.');
    }

   
    public function destroy(Subscription $subscription)
    {
        $subscription->delete();
        return redirect()->route('admin.subscriptions.index')->with('success', 'Suscripción eliminada exitosamente.');
    }

    
    public function show(Subscription $subscription)
    {
        $subscription->load(['user', 'course']);
        return view('admin.subscriptions.show', compact('subscription'));
    }
}