<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Program;
use Illuminate\Http\Request;

class ProgramController extends Controller
{
    public function index()
    {
        $programs = Program::withCount('applications')->latest()->paginate(15);
        return view('admin.programs.index', compact('programs'));
    }

    public function create()
    {
        $programTypes = config('welfare.program_types', [
            'financial', 'food', 'medical', 'educational', 'livelihood', 'emergency'
        ]);
        return view('admin.programs.create', compact('programTypes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'program_type' => 'required|string',
            'eligibility_criteria' => 'nullable|string',
            'assistance_type' => 'nullable|string',
            'max_amount' => 'nullable|numeric|min:0',
            'total_budget' => 'nullable|numeric|min:0',
            'remaining_budget' => 'nullable|numeric|min:0',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);
        if (!isset($validated['remaining_budget'])) {
            $validated['remaining_budget'] = $validated['total_budget'] ?? 0;
        }

        Program::create($validated);

        return redirect()->route('admin.programs.index')
            ->with('success', 'Program created successfully.');
    }

    public function show(Program $program)
    {
        $program->loadCount('applications');
        $applications = $program->applications()->with('beneficiary.user')->latest()->paginate(15);
        return view('admin.programs.show', compact('program', 'applications'));
    }

    public function edit(Program $program)
    {
        $programTypes = config('welfare.program_types', [
            'financial', 'food', 'medical', 'educational', 'livelihood', 'emergency'
        ]);
        return view('admin.programs.edit', compact('program', 'programTypes'));
    }

    public function update(Request $request, Program $program)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'program_type' => 'required|string',
            'eligibility_criteria' => 'nullable|string',
            'assistance_type' => 'nullable|string',
            'max_amount' => 'nullable|numeric|min:0',
            'total_budget' => 'nullable|numeric|min:0',
            'remaining_budget' => 'nullable|numeric|min:0',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ]);

        $validated['is_active'] = $request->boolean('is_active', $program->is_active);

        $program->update($validated);

        return redirect()->route('admin.programs.index')
            ->with('success', 'Program updated successfully.');
    }

    public function destroy(Program $program)
    {
        $program->update(['is_active' => false]);
        return redirect()->route('admin.programs.index')
            ->with('success', 'Program deactivated successfully.');
    }
}
