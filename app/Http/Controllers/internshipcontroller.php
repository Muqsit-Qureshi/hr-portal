<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\internships;
use Illuminate\Support\Facades\Auth;

class internshipcontroller extends Controller
{

    //
    public function store(Request $request)
    {
       

        $request->validate([
            'title'           => 'required|string|max:255',
            'description'     => 'required|string',
            'duration'        => 'required|string|max:100',
            'location'        => 'required|string|max:100',
            'stipend'         => 'required|string|max:100',
            'deadline'        => 'required|date',
            'skills_required' => 'required|string|max:255',
        ]);

        Internships::create([
            'hr_id' => Auth::guard('hr')->id(),
            'title'          => $request->title,
            'description'    => $request->description,
            'duration'       => $request->duration,
            'location'       => $request->location,
            'stipend'        => $request->stipend,
            'deadline'       => $request->deadline,
            'skills_required'=> $request->skills_required,
            'status'         => 1,
        ]);

        return redirect()->back()->with('success', 'Internship posted successfully!');
    }


}
