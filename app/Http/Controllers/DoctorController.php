<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use Illuminate\Http\Request;

class DoctorController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        $query = Doctor::withCount('appointments');

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('specialization', 'like', "%{$search}%");
            });
        }

        $doctors = $query->orderBy('created_at', 'desc')->paginate(10);
        return view('doctors.index', compact('doctors', 'search'));
    }

    public function create()
    {
        return view('doctors.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id'        => 'required|exists:users,id',
            'specialization' => 'required|string|max:100',
            'license_number' => 'required|string|max:100|unique:doctors',
            'phone'          => 'nullable|string|max:20',
            'bio'            => 'nullable|string',
            'is_available'   => 'boolean',
        ]);

        Doctor::create($request->all());
        return redirect()->route('doctors.index')
            ->with('success', 'Doctor added successfully.');
    }

    public function show(Doctor $doctor)
    {
        // All appointments paginated
        $appointments = $doctor->appointments()
            ->with('patient')
            ->orderBy('appointment_date', 'desc')
            ->paginate(5);

        // Today's appointments for the card
        $todayAppointments = $doctor->appointments()
            ->with('patient')
            ->whereDate('appointment_date', today())
            ->orderBy('appointment_date', 'asc')
            ->get();

        return view('doctors.show', compact('doctor', 'appointments', 'todayAppointments'));
    }

    public function toggleAvailability(Doctor $doctor)
    {
        $doctor->update(['is_available' => !$doctor->is_available]);
        return back()->with('success', 'Doctor availability updated.');
    }

    public function update(Request $request, Doctor $doctor)
    {
        $request->validate([
            'specialization' => 'required|string|max:100',
            'license_number' => 'required|string|max:100|unique:doctors,license_number,' . $doctor->id,
            'phone'          => 'nullable|string|max:20',
            'bio'            => 'nullable|string',
            'is_available'   => 'boolean',
        ]);

        $doctor->update($request->all());
        return redirect()->route('doctors.index')
            ->with('success', 'Doctor updated successfully.');
    }

    public function destroy(Doctor $doctor)
    {
        $doctor->delete();
        return redirect()->route('doctors.index')
            ->with('success', 'Doctor deleted successfully.');
    }
}