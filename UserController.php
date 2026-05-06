<?php

namespace App\Http\Controllers;

use App\Models\UserRegistration;
use Illuminate\Http\Request;

class UserController extends Controller
{
    
    public function index(Request $request)
    {
        $search = $request->email;

        $users = UserRegistration::when($search, function ($query) use ($search) {
            return $query->where('email', 'LIKE', "%$search%");
        })->get();

        return view('index', compact('users'));
    }

   
    public function create()
    {
        return view('create');
    }

    
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|min:3|max:50',
            'email' => 'required|email|unique:user_registrations,email',

            
            'cnic' => ['required', 'regex:/^[0-9]{5}-[0-9]{7}-[0-9]{1}$/'],

            
            'telephone' => ['required', 'regex:/^03[0-9]{9}$/'],

            'comments' => 'nullable|max:255',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ], [
            
            'cnic.regex' => 'CNIC must be in format 12345-1234567-1',
            'telephone.regex' => 'Phone must start with 03 and be 11 digits'
        ]);

        $data = $request->all();

        
        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            $name = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads'), $name);
            $data['photo'] = $name;
        }

        UserRegistration::create($data);

        return redirect('/')->with('success', 'User Added Successfully');
    }

    
    public function edit($id)
    {
        $user = UserRegistration::findOrFail($id);
        return view('edit', compact('user'));
    }

  
    public function update(Request $request, $id)
    {
        $user = UserRegistration::findOrFail($id);

        $request->validate([
            'name' => 'required|min:3|max:50',
            'email' => 'required|email|unique:user_registrations,email,' . $id,

        
            'cnic' => ['required', 'regex:/^[0-9]{5}-[0-9]{7}-[0-9]{1}$/'],
            'telephone' => ['required', 'regex:/^03[0-9]{9}$/'],

            'comments' => 'nullable|max:255',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ], [
            'cnic.regex' => 'CNIC must be in format 12345-1234567-1',
            'telephone.regex' => 'Phone must start with 03 and be 11 digits'
        ]);

        $data = $request->all();

        
        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            $name = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads'), $name);
            $data['photo'] = $name;
        }

        $user->update($data);

        return redirect('/')->with('success', 'User Updated Successfully');
    }

   
    public function destroy($id)
    {
        UserRegistration::destroy($id);
        return redirect('/')->with('success', 'User Deleted Successfully');
    }
}

