<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Evaluation;
use App\Models\EvaluationResult;
use App\Models\Metric;
use App\Models\Teacher;
use Illuminate\Http\Request;
use App\Models\Subscription;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class EvaluationController extends Controller
{
    
    public function index()
    {
        
        $evaluatedCourseIds = Evaluation::where('user_id', Auth::id())->pluck('course_id');
        $courses = Course::with('teacher')
            ->whereNotIn('id', $evaluatedCourseIds)
            ->when(request()->has('teacher_id'), function ($query) {
                return $query->where('teacher_id', request('teacher_id'));
            })
            ->get();

        return view('evaluations.index', compact('courses'));
    }

   
    public function create(Course $course)
    {
        if (Evaluation::where('user_id', Auth::id())->where('course_id', $course->id)->exists()) {
            return redirect()->route('evaluations.index')->with('error', 'Ya has evaluado este curso.');
        }

        $metrics = Metric::orderBy('name')->get();

        return view('evaluations.create', compact('course', 'metrics'));
    }

   
     
    public function store(Request $request)
    {
        
        $request->validate([
            'course_id' => 'required|exists:courses,id',
            'comments' => 'nullable|string',
            'scores' => 'required|array',
            'scores.*' => 'required|integer|between:1,5',
        ]);

        
        DB::transaction(function () use ($request) {
           
            $evaluation = Evaluation::create([
                'user_id' => Auth::id(),
                'course_id' => $request->course_id,
                'comments' => $request->comments,
            ]);

            foreach ($request->scores as $metric_id => $score) {
                EvaluationResult::create([
                    'evaluation_id' => $evaluation->id,
                    'metric_id' => $metric_id,
                    'score' => $score,
                ]);
            }
        });
        return redirect()->route('evaluations.index')->with('success', '¡Evaluación guardada con éxito!');
    }

    public function myEvaluationsIndex(Request $request)
    {
        $userId = Auth::id();
        $search = $request->input('search');
        $allEvaluations = Evaluation::where('user_id', $userId)->get();
        $overallAverage = null;
        if ($allEvaluations->isNotEmpty()) {
            $allEvaluationIds = $allEvaluations->pluck('id');
            $allEvaluationResults = EvaluationResult::whereIn('evaluation_id', $allEvaluationIds)->get();
            if ($allEvaluationResults->isNotEmpty()) {
                $overallAverage = $allEvaluationResults->avg('score');
            }
        }

        
        $query = Evaluation::where('user_id', $userId)
            ->with('course.teacher')
            ->orderBy('created_at', 'desc');
        
       
        if ($search) {
            $query->whereHas('course', function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%') 
                    ->orWhereHas('teacher', function ($t) use ($search) {
                        $t->where('name', 'like', '%' . $search . '%'); 
                    });
            });
        }

       
        $evaluations = $query->paginate(10)->withQueryString();
        $lastEvaluation = $allEvaluations->sortByDesc('created_at')->first();

        return view('evaluations.user.index', compact('evaluations', 'lastEvaluation', 'allEvaluations', 'overallAverage', 'search'));
    }

    public function show(Evaluation $evaluation)
    {
        
        if ($evaluation->user_id !== Auth::id()) {
            abort(403, 'No tienes permiso para ver esta evaluación.');
        }

        
        $evaluation->load('course.teacher', 'results.metric');

        return view('evaluations.user.my-show', compact('evaluation'));
    }

    public function teachersIndex()
    {
        
        $teachers = Teacher::orderBy('name')->get();

        return view('evaluations.user.teachers.index', compact('teachers'));
    }

   
    public function availableCoursesIndex()
    {
        $courses = Course::with('teacher')
                        ->where('status', 'Publicado') 
                        ->orderBy('name')
                        ->get();

        return view('evaluations.user.courses.index', compact('courses'));
    }
}
