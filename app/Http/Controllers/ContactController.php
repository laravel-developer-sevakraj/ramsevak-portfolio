<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contact;
class ContactController extends Controller
{

/* contact data show */

public function index()
{
    $contacts = Contact::latest()->get();

    return view('admin.contacts.index', compact('contacts'));
}


    
public function store(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email',
        'phone' => 'nullable|string|max:15',
        'message' => 'nullable|string',
    ]);

    Contact::create([
        'name' => $request->name,
        'email' => $request->email,
        'phone' => $request->phone,
        'message' => $request->message,
    ]);

    return back()->with('success', 'Your message submitted successfully!');
}
}
