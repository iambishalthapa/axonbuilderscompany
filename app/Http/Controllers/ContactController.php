<?php



// app/Http/Controllers/ContactController.php

namespace App\Http\Controllers;
use Illuminate\Http\Request;

use App\Http\Requests\ContactRequest;
use App\Mail\ContactNotificationMail;
use App\Models\Contact;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function submit(ContactRequest $request)
    {
        // Store to database
        $contact = Contact::create($request->validated());

        // Send email to admin
        Mail::to('axongroup.ltd@gmail.com')->send(new ContactNotificationMail($contact));



        return redirect()->back()->with('success', 'Thank you for contacting us. We’ll get back to you soon!');
    }

     public function showContacts(Request $request)
{
    $search = $request->input('search');

    $contacts = Contact::when($search, function ($query, $search) {
        return $query->where('fullname', 'like', '%' . $search . '%');
    })
    ->orderBy('id', 'desc')
    ->paginate(5)  // change 5 to however many per page you want
    ->withQueryString(); // preserve search query in pagination links

    return view('admin.contactus.contactshow', compact('contacts', 'search'));
}


    public function bulkDelete(Request $request)
    {
        $ids = $request->input('ids', []);

        if (empty($ids)) {
            return redirect()->back()->with('error', 'No contacts selected for deletion.');
        }

        Contact::whereIn('id', $ids)->delete();

        return redirect()->back()->with('success', 'Selected contacts have been deleted successfully.');
    }
    public function markAsRead($id)
{
    $contact = Contact::findOrFail($id);

    if (!$contact->is_read) {
        $contact->is_read = true;
        $contact->save();
    }

    return response()->json(['success' => true]);
}

    

}
