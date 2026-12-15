<?php

namespace App\Http\Controllers;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
  use App\Models\Contact;

class AdminController extends Controller
{
    public function login()
    {
        return view('admin.login');
    }


  public function dashboard()
      {
      $totalContacts = Contact::count();

      return view('admin.dashboard', compact('totalContacts'));
    
  }




   public function loginSubmit(Request $request)
{
    $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    $admin = Admin::where('email', $request->email)->first();

    if ($admin && Hash::check($request->password, $admin->password)) {

        session([
            'admin_id' => $admin->id,
            'admin_name' => $admin->name,
        ]);

        $request->session()->regenerate();

        return redirect()->route('admin.dashboard');
    }

    return back()->with('error', 'Invalid Email or Password');
}

public function logout()
{
    session()->forget('admin_name');
    session()->invalidate();
    session()->regenerateToken();

    return redirect()->route('admin.login')
        ->with('success', 'Logout successfully!');
}
}