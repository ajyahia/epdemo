<?php

namespace App\Http\Controllers;

use App\Models\Bus;
use Illuminate\Http\Request;

class BusController extends Controller
{

    public function index(Request $request)
    {
        $duration = $request->get('duration', 'صباحي');

        $query = Bus::query();

        // فلترة حسب التاب (صباحي / مسائي / أرشيف)
        if ($duration === 'archive') {
            $query->where('is_archived', true);
        } else {
            $query->where('is_archived', false)
                ->where('duration', $duration);
        }

        // فلترة باسم السائق
        if ($request->filled('driver_name')) {
            $query->where('driver_name', 'like', '%' . $request->driver_name . '%');
        }

        // ✅ ترتيب أبجدي باسم السائق (مع ترتيب احتياطي بالـ ID)
        $buses = $query
            ->orderBy('driver_name', 'asc')
            ->orderBy('id', 'asc')
            ->paginate(20)
            ->withQueryString();

        return view('buses.index', [
            'buses' => $buses,
            'activeTab' => $duration,
        ]);
    }


    public function create()
    {
        return view('buses.create');
    }


    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'driver_name' => 'required|string|max:255',
            'number_of_seats' => 'required|integer|min:0',
            'taken_seats' => 'nullable|integer|min:0',
            'duration' => 'required|in:صباحي,مسائي',
            'is_archived' => 'required|boolean',
        ], [
            'driver_name.required' => 'اسم السائق مطلوب',
            'number_of_seats.required' => 'عدد المقاعد مطلوب',
            'duration.required' => 'الرجاء اختيار الفترة',
            'is_archived.required' => 'يرجى تحديد حالة الباص',
        ]);

        $availableSeats = ($validatedData['number_of_seats'] ?? 0) - ($validatedData['taken_seats'] ?? 0);
        if ($availableSeats < 0) {
            $availableSeats = 0;
        }

        Bus::create([
            'driver_name' => $validatedData['driver_name'],
            'number_of_seats' => $validatedData['number_of_seats'],
            'taken_seats' => $validatedData['taken_seats'] ?? 0,
            'available_seats' => $availableSeats,
            'duration' => $validatedData['duration'],
            'is_archived' => $validatedData['is_archived'],
            'archived_at' => $validatedData['is_archived'] ? now() : null,
        ]);

        return redirect()->route('buses.index')->with('bus_added', true);
    }



    public function show(Bus $bus)
    {
        //
    }


    public function edit($id)
    {
        $bus = Bus::findOrFail($id);
        return view('buses.edit', compact('bus'));
    }


    public function update(Request $request, $id)
    {
        $validatedData = $request->validate([
            'driver_name' => 'required|string|max:255',
            'number_of_seats' => 'required|integer|min:0',
            'taken_seats' => 'nullable|integer|min:0',
            'duration' => 'required|in:صباحي,مسائي',
            'is_archived' => 'required|boolean',
        ], [
            'driver_name.required' => 'اسم السائق مطلوب',
            'number_of_seats.required' => 'عدد المقاعد مطلوب',
            'duration.required' => 'يرجى اختيار الفترة',
        ]);

        $bus = Bus::findOrFail($id);

        $availableSeats = ($validatedData['number_of_seats'] ?? 0) - ($validatedData['taken_seats'] ?? 0);
        if ($availableSeats < 0) {
            $availableSeats = 0;
        }

        $bus->update([
            'driver_name' => $validatedData['driver_name'],
            'number_of_seats' => $validatedData['number_of_seats'],
            'taken_seats' => $validatedData['taken_seats'] ?? 0,
            'available_seats' => $availableSeats,
            'duration' => $validatedData['duration'],
            'is_archived' => $validatedData['is_archived'],
            'archived_at' => $validatedData['is_archived'] ? now() : null,
        ]);

        return redirect()->route('buses.index')->with('bus_updated', true);
    }


    public function destroy(Bus $bus)
    {
        // التحقق من وجود طلاب مرتبطين بالباص (أو أي علاقة أخرى حسب مشروعك)
        if ($bus->students()->exists()) {
            return redirect()->route('buses.index')->with('bus_delete_error', true);
        }

        $bus->delete();

        return redirect()->route('buses.index')->with('bus_deleted', true);
    }

}
