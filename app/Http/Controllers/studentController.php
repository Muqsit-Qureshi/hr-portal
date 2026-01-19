<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\internships;
use App\Models\Hr;
use App\Models\Application;

class studentController extends Controller
{
    public function dashboard(){
        // dd('hghjg');
        $student = Auth::guard('student')->user(); 

        $internships = Internships::with('hr')
            ->where('status', 1)
            ->get();

        $applications = \App\Models\Application::where('student_id', $student->id)->get();

          // Fetch only student's applications with internship & hr info
        $studentApplied = \App\Models\Application::with('internship.hr')
            ->where('student_id', $student->id)
            ->get();
        // make a map [internship_id => status]
        $appliedMap = $applications->pluck('status', 'internship_id');    

        return view('student.dashboard', compact('student','internships','appliedMap','studentApplied'));
    }

    public function studentprofile(){
        // dd('hghjg');
        $student = Auth::guard('student')->user(); 

        return view('student.profile', compact('student'));
    }


    public function updateProfile(Request $request)
    {
        $student = Auth::guard('student')->user();

        // Validate inputs
        $validated = $request->validate([
            'name'          => 'required|string|max:255',
            'email'         => 'required|email|unique:students,email,' . $student->id,
            'mobile'        => 'required|string|max:15',
            'dob'           => 'nullable|date',
            'gender'        => 'nullable|string|in:male,female,other',
            'address'       => 'nullable|string|max:255',
            'qualification' => 'nullable|string|max:255',
            'passing_year'  => 'nullable|integer|min:1990|max:2030',
            'college_name'  => 'nullable|string|max:255',
            'skills'        => 'nullable|string|max:255',
            'linkedin_url'  => 'nullable|url|max:255',
            'website'       => 'nullable|url|max:255',
            'resume'        => 'nullable|mimes:pdf,doc,docx|max:5120', 
            'profile_image' => 'nullable|mimes:jpg,jpeg,png|max:2048', 
        ]);

        // Handle Resume Upload
        if ($request->hasFile('resume')) {
            $resumePath = $request->file('resume')->store('resumes', 'public');
            $validated['resume'] = $resumePath;
        }

        // Handle Profile Image Upload
        if ($request->hasFile('profile_image')) {
            $imagePath = $request->file('profile_image')->store('profile_images', 'public');
            $validated['profile_image'] = $imagePath;
        }

    //    dd($validated);
        // Update student
        $student->update($validated);

       return redirect()->back()->with('success', 'Profile updated successfully!');

    }


    public function apply(Request $request, $internshipId)
    {
        $student = Auth::guard('student')->user(); 

         // check if profile is incomplete
        if (empty($student->resume) || empty($student->skills) || empty($student->profile_image)) {
            return response()->json([
                'message' => 'Please complete your profile and upload your resume before applying.'
            ], 400);
        }

        $exists = Application::where('student_id', $student->id)
                    ->where('internship_id', $internshipId)
                    ->exists();

        if ($exists) {
            return response()->json(['message' => 'You already applied for this internship'], 400);
        }

        $application = Application::create([
            'student_id'    => $student->id,
            'internship_id' => $internshipId,
            'status'        => 'pending',
            'cover_letter'  => $request->cover_letter ?? null,
        ]);

         // notify HR of that internship
        $internship = $application->internship;
        $hr = $internship->hr;
        $hr->notify(new \App\Notifications\NewApplicationNotification($application));


        return response()->json(['message' => 'Application submitted successfully!']);
    }

}
