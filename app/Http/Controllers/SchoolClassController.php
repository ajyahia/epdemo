<?php

namespace App\Http\Controllers;

use App\Models\SchoolClass;
use App\Models\Teacher;
use Carbon\Carbon;
use Illuminate\Http\Request;

class SchoolClassController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $duration = $request->get('duration', 'صباحي');

        $query = SchoolClass::query();

        // فلترة حسب التاب
        if ($duration === 'archive') {
            $query->where('is_archived', true);
        } else {
            $query->where('is_archived', false)
                ->where('duration', $duration);
        }

        // فلترة بالاسم
        if ($request->filled('name')) {
            $query->where('name', 'like', '%' . $request->name . '%');
        }

        // فلترة برقم الفصل
        if ($request->filled('class_id') && $request->class_id !== 'all') {
            $query->where('id', $request->class_id);
        }

        // ✅ ترتيب أبجدي بالاسم + ترتيب احتياطي بالـ ID
        $classes = $query
            ->orderBy('name', 'asc')
            ->orderBy('id', 'asc')
            ->paginate(20)
            ->withQueryString();

        // ✅ نفس الترتيب عند جلب كل الفصول
        $allClasses = SchoolClass::select('id', 'name')
            ->orderBy('name', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        return view('classes.index', [
            'classes' => $classes,
            'activeTab' => $duration,
            'allClasses' => $allClasses,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('classes.create');
    }

    public function store(Request $request)
    {
        // التحقق من البيانات
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'number_of_seats' => 'required|min:0',
            'taken_seats' => 'required|min:0',
            'duration' => 'required|in:صباحي,مسائي',
            'is_archived' => 'boolean',
        ], [
            'name.required' => 'اسم الفصل مطلوب',
            'number_of_seats.required' => 'عدد المقاعد مطلوب',
            'taken_seats.required' => 'عدد المقاعد المشغولة مطلوب',
            'duration.required' => 'الفترة الدراسية مطلوبة',
        ]);

        if ($validatedData['taken_seats'] > $validatedData['number_of_seats']) {
            return back()->withInput()->withErrors([
                'taken_seats' => 'العدد المشغول لا يمكن أن يتجاوز العدد الكلي للمقاعد.',
            ]);
        }

        $validatedData['available_seats'] = $validatedData['number_of_seats'] - $validatedData['taken_seats'];
        $validatedData['is_archived'] = false;
        $validatedData['archived_at'] = null;

        SchoolClass::create($validatedData);

        return redirect()->route('classes.index')->with('success', 'تمت إضافة الفصل بنجاح');
    }

    public function show(SchoolClass $schoolClass)
    {
        //
    }

    public function edit(SchoolClass $class)
    {
        return view('classes.edit', compact('class'));
    }

    public function update(Request $request, SchoolClass $class)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'number_of_seats' => 'required|numeric|min:0',
            'taken_seats' => 'required|numeric|min:0',
            'duration' => 'required|in:صباحي,مسائي',
            'is_archived' => 'required|boolean',
        ]);

        if ($validatedData['taken_seats'] > $validatedData['number_of_seats']) {
            return back()->withInput()->withErrors([
                'taken_seats' => 'العدد المشغول لا يمكن أن يتجاوز العدد الكلي للمقاعد.',
            ]);
        }

        $validatedData['available_seats'] = $validatedData['number_of_seats'] - $validatedData['taken_seats'];
        $validatedData['archived_at'] = $validatedData['is_archived'] ? now() : null;

        $class->update($validatedData);

        session()->flash('class_updated', true);
        return redirect()->route('classes.index');
    }

    public function destroy(SchoolClass $class)
    {
        if ($class->students()->exists()) {
            return redirect()->route('classes.index')->with('class_delete_error', true);
        }

        $class->delete();

        return redirect()->route('classes.index')->with('class_deleted', true);
    }
}
