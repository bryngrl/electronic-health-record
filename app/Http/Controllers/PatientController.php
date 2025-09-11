<?php

/* TO:DO
[] Adding Patient
[] Removing Patient
[] Updating Patient
[] Read Patient Data (All and Specific Patient)
 */

namespace App\Http\Controllers;

use App\Models\Patient;
use Illuminate\Http\Request;

use function Laravel\Prompts\alert;

class PatientController extends Controller
{
    // Show all patients
    public function index()
    {
        $patients = Patient::all();
        return view('patients.index', compact('patients'));
    }

    // Show one patient
    public function show($id)
    {
        $patient = Patient::findOrFail($id);
        return view('patients.show', compact('patient'));
    }

    // Show form to create new patient
    public function create()
    {
        return view('patients.create');
    }

    // Save new patient
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string',
            'age' => 'required|integer',
            'sex' => 'required|in:Male,Female,Other',
            'address' => 'nullable|string',
            'birthplace' => 'nullable|string',
            'religion' => 'nullable|string',
            'ethnicity' => 'nullable|string',
            'chief_complaints' => 'nullable|string',
            'admission_date' => 'required|date',
        ]);

        Patient::create($data);

        return redirect()->route('patients.index')->with('success', 'Patient registered successfully');
    }

    // Show form to edit patient
    public function edit($id)
    {
        $patient = Patient::findOrFail($id);
        return view('patients.edit', compact('patient'));
    }

    // Update patient
    public function update(Request $request, $id)
    {
        $patient = Patient::findOrFail($id);

        $data = $request->validate([
            'name' => 'required|string',
            'age' => 'required|integer',
            'sex' => 'required|in:Male,Female,Other',
            'address' => 'nullable|string',
            'birthplace' => 'nullable|string',
            'religion' => 'nullable|string',
            'ethnicity' => 'nullable|string',
            'chief_complaints' => 'nullable|string',
            'admission_date' => 'required|date',
        ]);

        $patient->update($data);

        return redirect()->route('patients.index')->with('success', 'Patient updated successfully');
    }

    // Delete patient
    public function destroy($id)
    {
        $patient = Patient::findOrFail($id);
        $patient->delete();

        return redirect()->route('patients.index')->with('success', 'Patient deleted successfully');
    }
}
