<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Course;
use App\Models\Metric;
use App\Models\Evaluation;
use App\Models\Teacher;
use App\Models\Subscription; 
use App\Models\Message; 
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    
    public function index(Request $request)
    {
        $user = Auth::user();

       
        if ($user->is_admin) {
            
            $totalTeachers = Teacher::count();
            $totalCourses = Course::count();
            $totalMetrics = Metric::count();
            $totalEvaluations = Evaluation::count();
            $averageScore = DB::table('evaluation_results')->avg('score') ?? 0;
            $totalSubscribedUsers = Subscription::distinct('user_id')->count('user_id');
            $totalUsers = User::count();
            $totalMessages = Message::where('receiver_id', $user->id)->count();
            
            return view('dashboard', [
                'totalTeachers' => $totalTeachers,
                'totalCourses' => $totalCourses,
                'totalMetrics' => $totalMetrics,
                'totalEvaluations' => $totalEvaluations,
                'averageScore' => $averageScore,
                'totalSubscribedUsers' => $totalSubscribedUsers,
                'totalUsers' => $totalUsers,
                'totalMessages' => $totalMessages, 
            ]);

        } 
        
        else {
            $totalSubmissions = Evaluation::where('user_id', $user->id)->count();
            $submittedEvaluations = Evaluation::where('user_id', $user->id)
                ->with(['course.teacher'])
                ->latest()
                ->take(5)
                ->get();

            
            return view('dashboard', [
                'totalSubmissions' => $totalSubmissions,
                'submittedEvaluations' => $submittedEvaluations,
            ]);
        }
    }
}