<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Material;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class MaterialController extends Controller
{
    public function index($courseId)
    {
        $teacher = Auth::user();

        $course = Course::where('_id', $courseId)
                        ->where('teacher_id', (string) $teacher->_id)
                        ->firstOrFail();

        $materials = Material::where('course_id', $courseId)
                             ->where('teacher_id', (string) $teacher->_id)
                             ->latest()
                             ->get();

        return view('teacher.materials.index', compact('course', 'materials'));
    }

    public function store(Request $request, $courseId)
    {
        $teacher = Auth::user();

        // Verify teacher owns this course
        $course = Course::where('_id', $courseId)
                        ->where('teacher_id', (string) $teacher->_id)
                        ->firstOrFail();

        $request->validate([
            'title' => 'required|string|max:200',
            'file'  => 'required|file|max:10240|mimes:pdf,doc,docx,ppt,pptx,xls,xlsx,txt,png,jpg,jpeg,mp4,zip',
        ]);

        $file     = $request->file('file');
        $fileName = time() . '_' . $file->getClientOriginalName();
        $filePath = $file->storeAs('materials/' . $courseId, $fileName, 'public');

        Material::create([
            'course_id'  => $courseId,
            'teacher_id' => (string) $teacher->_id,
            'title'      => $request->title,
            'file_path'  => $filePath,
            'file_name'  => $file->getClientOriginalName(),
            'file_type'  => $file->getClientOriginalExtension(),
        ]);

        return back()->with('success', 'Material uploaded successfully.');
    }

    public function edit($courseId, $materialId)
    {
        $teacher  = Auth::user();
        $course   = Course::where('_id', $courseId)
                          ->where('teacher_id', (string) $teacher->_id)
                          ->firstOrFail();
        $material = Material::where('_id', $materialId)
                            ->where('teacher_id', (string) $teacher->_id)
                            ->firstOrFail();

        return view('teacher.materials.edit', compact('course', 'material'));
    }

    public function update(Request $request, $courseId, $materialId)
    {
        $teacher  = Auth::user();
        $material = Material::where('_id', $materialId)
                            ->where('teacher_id', (string) $teacher->_id)
                            ->firstOrFail();

        $request->validate([
            'title' => 'required|string|max:200',
            'file'  => 'nullable|file|max:10240|mimes:pdf,doc,docx,ppt,pptx,xls,xlsx,txt,png,jpg,jpeg,mp4,zip',
        ]);

        if ($request->hasFile('file')) {
            // Delete old file
            Storage::disk('public')->delete($material->file_path);

            $file     = $request->file('file');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $filePath = $file->storeAs('materials/' . $courseId, $fileName, 'public');

            $material->file_path = $filePath;
            $material->file_name = $file->getClientOriginalName();
            $material->file_type = $file->getClientOriginalExtension();
        }

        $material->title = $request->title;
        $material->save();

        return redirect()->route('teacher.materials.index', $courseId)
                         ->with('success', 'Material updated successfully.');
    }

    public function destroy($courseId, $materialId)
    {
        $teacher  = Auth::user();
        $material = Material::where('_id', $materialId)
                            ->where('teacher_id', (string) $teacher->_id)
                            ->firstOrFail();

        Storage::disk('public')->delete($material->file_path);
        $material->delete();

        return back()->with('success', 'Material deleted.');
    }
}