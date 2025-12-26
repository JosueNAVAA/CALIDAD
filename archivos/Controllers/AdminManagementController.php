<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use App\Models\Course;
use App\Models\Metric;
use App\Models\Evaluation;
use App\Models\User; 
use App\Models\Subscription; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Validation\Rule; 
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class AdminManagementController extends Controller
{
    
    public function __construct()
    {
        
    }

    public function teachersIndex(): View
    {
        $teachers = Teacher::query()
            ->withCount('courses') 
            ->orderBy('name')
            ->get();
        
        $teachers->map(function ($teacher) {
            $averageScore = DB::table('evaluation_results')
                ->join('evaluations', 'evaluation_results.evaluation_id', '=', 'evaluations.id')
                ->join('courses', 'evaluations.course_id', '=', 'courses.id')
                ->where('courses.teacher_id', $teacher->id)
                ->avg('evaluation_results.score');

            $teacher->average_score = $averageScore;

            return $teacher;
        });

        return view('admin.teachers.index', compact('teachers'));
    }

    
    public function teachersCreate(): View
    {
        return view('admin.teachers.create');
    }

    
    public function teachersStore(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:teachers,email', 
        ]);

        Teacher::create($request->all());

        return redirect()->route('admin.teachers.index')->with('success', 'Docente creado correctamente.');
    }

    
    public function teachersEdit(Teacher $teacher): View
    {
        return view('admin.teachers.edit', compact('teacher'));
    }

    
    public function teachersUpdate(Request $request, Teacher $teacher): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:teachers,email,' . $teacher->id,
            'status' => 'required|in:active,inactive',
        ]);

        $teacher->update($request->all());

        return redirect()->route('admin.teachers.index')->with('success', 'Docente actualizado correctamente.');
    }

    
    public function teachersDestroy(Teacher $teacher): RedirectResponse
    {
        
        $teacher->delete();

        return redirect()->route('admin.teachers.index')->with('success', 'Docente eliminado correctamente.');
    }

    //  Cursos 

   
    public function coursesIndex(): View
    {
        
        $courses = Course::with('teacher')
                        ->withCount('subscriptions') // <-- ¡LÍNEA CLAVE!
                        ->orderBy('name')
                        ->get();
        
        return view('admin.courses.index', compact('courses'));
    }

   
    public function coursesCreate(): View
    {
        $teachers = Teacher::orderBy('name')->get(); 
        return view('admin.courses.create', compact('teachers'));
    }

    
    public function coursesStore(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'teacher_id' => 'required|exists:teachers,id',
            'code' => 'nullable|string|max:10|unique:courses,code',
            'duration_hours' => 'required|integer|min:1',
            'status' => 'required|in:draft,published,archived',
            'price' => 'required|numeric|min:0.00',
        ]);

        Course::create($request->all());

        return redirect()->route('admin.courses.index')->with('success', 'Curso creado correctamente.');
    }

   
    public function coursesEdit(Course $course): View
    {
        $teachers = Teacher::orderBy('name')->get();
        return view('admin.courses.edit', compact('course', 'teachers'));
    }

    
    public function coursesUpdate(Request $request, Course $course): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'teacher_id' => 'required|exists:teachers,id',
            'code' => 'nullable|string|max:10|unique:courses,code,' . $course->id,
            'duration_hours' => 'required|integer|min:1',
            'status' => 'required|in:draft,published,archived',
            'price' => 'required|numeric|min:0.00',
        ]);

        $course->update($request->all());

        return redirect()->route('admin.courses.index')->with('success', 'Curso actualizado correctamente.');
    }

    
    public function coursesDestroy(Course $course): RedirectResponse
    {
        $course->delete();

        return redirect()->route('admin.courses.index')->with('success', 'Curso eliminado correctamente.');
    }

   
    public function coursesShowSubscriptions(Course $course): View
    {
        
        $subscriptions = $course->subscriptions()->with('user')->get();

        return view('admin.courses.subscriptions', compact('course', 'subscriptions'));
    }

    // Las respectivas metricas para crear el formulario 

    public function metricsIndex(): View
    {
        $metrics = Metric::orderBy('name')->get();
        return view('admin.metrics.index', compact('metrics'));
    }

   
    public function metricsCreate(): View
    {
        return view('admin.metrics.create');
    }

    
    public function metricsStore(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        Metric::create($request->all());

        return redirect()->route('admin.metrics.index')->with('success', 'Métrica creada correctamente.');
    }

    
    public function metricsEdit(Metric $metric): View
    {
        return view('admin.metrics.edit', compact('metric'));
    }

    
    public function metricsUpdate(Request $request, Metric $metric): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $metric->update($request->all());

        return redirect()->route('admin.metrics.index')->with('success', 'Métrica actualizada correctamente.');
    }

    
    public function metricsDestroy(Metric $metric): RedirectResponse
    {
        $metric->delete();

        return redirect()->route('admin.metrics.index')->with('success', 'Métrica eliminada correctamente.');
    }

    // Reportes generales 

    
    public function reportsIndex(): View
    {
        $evaluations = Evaluation::with('user', 'course', 'results')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.reports.index', compact('evaluations'));
    }

    
    public function reportsShow(Evaluation $evaluation): View
    {
        $evaluation->load('user', 'course.teacher', 'results.metric'); 

        return view('admin.reports.show', compact('evaluation'));
    }

   
    public function reportsSummary(): View
    {
        $courses = Course::with('teacher')->get();

        $courses->each(function ($course) {
            $course->evaluations_count = $course->evaluations()->count();
            $course->average_score = DB::table('evaluation_results')
                ->join('evaluations', 'evaluation_results.evaluation_id', '=', 'evaluations.id')
                ->where('evaluations.course_id', $course->id)
                ->avg('evaluation_results.score');
        });

        $sortedCourses = $courses->sortByDesc('average_score');

        return view('admin.reports.summary', compact('sortedCourses'));
    }

    
    public function reportsDestroy(Request $request): RedirectResponse
    {
        $request->validate([
            'reports_to_delete' => 'required|array',
            'reports_to_delete.*' => 'required|integer|exists:evaluations,id',
        ]);

        DB::transaction(function () use ($request) {
            Evaluation::whereIn('id', $request->reports_to_delete)->delete();
        });

        $deletedCount = count($request->reports_to_delete);

        return redirect()->route('admin.reports.index')->with('success', "Se han eliminado {$deletedCount} reportes correctamente.");
    }

   
public function reportsPdf()
{
    
    $evaluations = Evaluation::with(['course.teacher', 'user'])
        ->latest()
        ->get();

    $evaluations = $evaluations->map(function ($evaluation) {
        $averageScore = DB::table('evaluation_results')
            ->where('evaluation_id', $evaluation->id)
            ->avg('score') ?? 0;

        $evaluation->average_score = number_format($averageScore, 1);
        return $evaluation;
    });

    $reportDate = Carbon::now('America/Guayaquil')->format('d/m/Y H:i');

    
    $pdf = Pdf::loadView('admin.reports.reports_pdf', [
        'evaluations' => $evaluations,
        'reportDate' => $reportDate,
    ]);

    
    return $pdf->download('reporte-evaluaciones-' . now()->format('YmdHis') . '.pdf');
}

 

    /**
     * Muestra la lista de todas las suscripciones (inscripciones).
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function subscriptionsIndex(): View
    {
        $subscriptions = Subscription::with(['user', 'course.teacher'])
            ->latest() 
            ->get();

        return view('admin.subscriptions.index', compact('subscriptions'));
    }

    /**
     * Muestra el formulario para crear una nueva suscripción.
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function subscriptionsCreate(): View
    {
        $users = User::orderBy('name')->get(); 
        $courses = Course::with('teacher')->orderBy('name')->get();

        return view('admin.subscriptions.create', compact('users', 'courses'));
    }

    /**
     * Almacena una nueva suscripción en la base de datos.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function subscriptionsStore(Request $request): RedirectResponse
    {
        $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'course_id' => ['required', 'exists:courses,id'],
            'status' => ['required', Rule::in(['active', 'pending', 'cancelled'])], 
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
        ]);

       
        $existing = Subscription::where('user_id', $request->user_id)
            ->where('course_id', $request->course_id)
            ->exists();
            
        if ($existing) {
            return redirect()->route('admin.subscriptions.create')
                ->withErrors(['course_id' => 'Este usuario ya está suscrito a este curso.'])
                ->withInput();
        }

        Subscription::create($request->all());

        return redirect()->route('admin.subscriptions.index')
            ->with('success', 'Suscripción asignada exitosamente.');
    }

    /**
     * Muestra el formulario para editar una suscripción existente.
     *
     * @param  \App\Models\Subscription  $subscription
     * @return \Illuminate\Contracts\View\View
     */
    public function subscriptionsEdit(Subscription $subscription): View
    {
        
        $users = User::orderBy('name')->get();
        $courses = Course::with('teacher')->orderBy('name')->get();
        $subscription->load('user'); 

        return view('admin.subscriptions.edit', compact('subscription', 'courses', 'users'));
    }

    /**
     * Actualiza la suscripción en la base de datos.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Subscription  $subscription
     * @return \Illuminate\Http\RedirectResponse
     */
    public function subscriptionsUpdate(Request $request, Subscription $subscription): RedirectResponse
    {
        $request->validate([
            'user_id' => ['required', 'exists:users,id'], 
            'course_id' => ['required', 'exists:courses,id'],
            'status' => ['required', Rule::in(['active', 'pending', 'cancelled'])],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
        ]);

        $existing = Subscription::where('user_id', $request->user_id) 
            ->where('course_id', $request->course_id)
            ->where('id', '!=', $subscription->id)
            ->exists();

        if ($existing) {
            return redirect()->route('admin.subscriptions.edit', $subscription)
                ->withErrors(['course_id' => 'Esta combinación de usuario y curso ya está registrada en otra suscripción.'])
                ->withInput();
        }

        $subscription->update($request->all());

        return redirect()->route('admin.subscriptions.index')
            ->with('success', 'Suscripción actualizada exitosamente.');
    }

    /**
     * Elimina una suscripción específica de la base de datos.
     *
     * @param  \App\Models\Subscription  $subscription
     * @return \Illuminate\Http\RedirectResponse
     */
    public function subscriptionsDestroy(Subscription $subscription): RedirectResponse
    {
        $subscription->delete();

        return redirect()->route('admin.subscriptions.index')
            ->with('success', 'Suscripción eliminada exitosamente.');
    }
}

