<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\internships;
use App\Models\Application;
use carbon\carbon;
use Illuminate\Support\Facades\Storage;


class HrController extends Controller
{
    //
    public function dashboard(){
        // dd('hghjg');
        $hr = Auth::guard('hr')->user(); 
       
        // $internships = $hr->internships()->where('status', 1)->get();

        $internships = $hr->internships()
        ->where('status', 1)
        ->withCount('applications')
        ->get();

        $Shortlisted = Application::where('status','shortlisted')->count();

        $recentApplicants = \App\Models\Application::with(['student', 'internship'])
        ->whereHas('internship', function($query) use ($hr) {
            $query->where('hr_id', $hr->id);
        })
        ->latest()
        ->take(5)
        ->get();

        $todayapplication = Application::whereDate('created_at', Carbon::today())->count();

        $notifications = auth()->guard('hr')->user()->notifications;


        return view('hr.dashboard', compact('hr','internships','recentApplicants','todayapplication','notifications','Shortlisted'));
    }

    

    public function hrprofile(){

        $hr = Auth::guard('hr')->user();

        return view('hr.profile', compact('hr'));
    }

    public function Edithrprofile(){
          $hr = Auth::guard('hr')->user();

        return view('hr.editprofile', compact('hr'));
    }

    public function updateProfile(Request $request)
    {
        // dd($request->all());

        $hr = auth()->guard('hr')->user(); 

        $validated = $request->validate([
            'name'       => 'required|string|max:255',
            'email'      => 'required|email|unique:hr,email,' . $hr->id,
            'mobile'     => 'nullable|string|max:15',
            'department' => 'nullable|string|max:100',
            'address'    => 'nullable|string|max:255',
            'linkedin_url' => 'nullable|url',
            'website'    => 'nullable|url',
            'profile_image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'password'   => 'nullable|confirmed|min:8',
        ]);

        if ($request->hasFile('profile_image')) {
            $path = $request->file('profile_image')->store('profiles', 'public');
            $validated['profile_image'] = $path;
        }

        if (!empty($validated['password'])) {
            $validated['password'] = bcrypt($validated['password']);
        } else {
            unset($validated['password']);
        }

        $hr->update($validated);

        return redirect()->back()->with('success', 'Profile updated successfully!');
    }


    public function getApplication($id)
{
    $application = Application::with(['student', 'internship'])->findOrFail($id);

    return response()->json([
        'success'   => true,
        'applicant' => $application
    ]);
}

public function getStatus($id)
{
    $application = Application::findOrFail($id);

    return response()->json([
        'success' => true,
        'status'  => $application->status
    ]);
}

public function updateStatus(Request $request, $id)
{
    $application = Application::findOrFail($id);
    $application->status = $request->status;
    $application->save();

    return response()->json([
        'success' => true,
        'message' => 'Status updated successfully!'
    ]);
}

public function downloadResume($id)
{
    $application = Application::with('student')->findOrFail($id);
    $resumePath = $application->student->resume;

    if ($resumePath) {
        // Remove "storage/" prefix if stored with it
        $path = str_replace('storage/', '', $resumePath);

        if (Storage::disk('public')->exists($path)) {
            return Storage::disk('public')->download($path);
        }
    }

    return back()->with('error', 'Resume not found.');
}

}
