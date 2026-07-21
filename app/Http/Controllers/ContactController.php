<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{

    public function index()
    {
        return view('frontend.pages.contact');
    }
    //
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|min:5|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|min:11|max:15',
            'subject' => 'required|string|min:5|max:255',
            'message' => 'required|string|min:10|max:255',
        ]);
        Contact::create($validated);

       return redirect('/contact');
    }

    public function adminContacts()
{
    $contacts = Contact::all();

    return view('admin.pages.contacts', compact('contacts'));
}
}
