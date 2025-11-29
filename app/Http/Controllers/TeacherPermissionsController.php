<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TeacherPermissionsController extends Controller
{
    /**
     * Display a listing of all teachers with their permissions status.
     */
    public function index()
    {
        $teachers = Teacher::orderBy('name', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        return view('permissions.index', compact('teachers'));
    }

    /**
     * Show the form for editing teacher permissions.
     */
    public function edit(Teacher $teacher)
    {
        return view('permissions.edit', compact('teacher'));
    }

    /**
     * Update the teacher's username, password, and permissions.
     */
    public function update(Request $request, Teacher $teacher)
    {
        $validated = $request->validate([
            'username' => [
                'sometimes',
                'nullable',
                'string',
                'max:255',
                Rule::unique('teachers', 'username')->ignore($teacher->id),
            ],
            'password' => 'sometimes|nullable|string|min:6',
            'permissions' => 'required|array',
            'permissions.*' => 'boolean',
        ]);

        // Prepare update data
        $updateData = [];

        // Update username if provided
        if (isset($validated['username'])) {
            $updateData['username'] = $validated['username'];
        }

        // Update password only if provided (not empty)
        if (!empty($validated['password'])) {
            $updateData['password'] = $validated['password'];
        }

        // Update permissions - ensure all permission keys are present (default to false if not checked)
        $defaultPermissions = [
            'quiz_view' => false,
            'quiz_create' => false,
            'quiz_edit' => false,
            'quiz_delete' => false,
            'grade_view' => false,
            'grade_edit' => false,
        ];
        
        // Merge validated permissions with defaults
        // Checkboxes that are checked will be in $validated['permissions'] as "1"
        // Unchecked checkboxes won't be in the array, so they default to false
        $mergedPermissions = array_merge($defaultPermissions, $validated['permissions']);
        
        // Convert "1" strings to boolean true, keep false as false
        foreach ($mergedPermissions as $key => $value) {
            $mergedPermissions[$key] = (bool) $value;
        }
        
        $updateData['permissions'] = $mergedPermissions;

        // Update the teacher
        $teacher->update($updateData);

        return redirect()
            ->route('admin.permissions.index')
            ->with('permissions_updated', true);
    }
}
