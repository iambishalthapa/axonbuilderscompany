<?php

namespace App\Http\Controllers;

namespace App\Http\Controllers;

use App\Models\NewsletterSubscription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;


class NewsletterSubscriptionController extends Controller
{
    public function subscribe(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|unique:newsletter_subscriptions,email',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => $validator->errors()->first('email'),
            ], 422);
        }

        NewsletterSubscription::create([
            'email' => $request->email,
        ]);

        return response()->json([
            'message' => 'Thank you for subscribing to our newsletter!',
        ]);
    }

    // Admin: List Subscribers
   public function index(Request $request)
{
    $search = $request->input('search');

    $subscribers = NewsletterSubscription::when($search, function ($query, $search) {
        return $query->where('email', 'like', '%' . $search . '%');
    })->orderBy('created_at', 'desc')->paginate(20);

    return view('admin.newsletter.index', compact('subscribers', 'search'));
}


    // Admin: Delete Subscriber
    public function destroy($id)
    {
        $subscriber = NewsletterSubscription::findOrFail($id);
        $subscriber->delete();

        return redirect()->route('admin.newsletter.index')->with('success', 'Subscriber removed successfully.');
    }

    // Admin: Export CSV
    public function export()
    {
        $subscribers = NewsletterSubscription::all();

        $csvData = "Email,Subscribed At\n";
        foreach ($subscribers as $subscriber) {
            $csvData .= "{$subscriber->email},{$subscriber->created_at}\n";
        }

        return Response::make($csvData, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="newsletter_subscribers.csv"',
        ]);
    }

    // Show the form to send newsletter
    public function showSendForm()
    {
        return view('admin.newsletter.send');
    }


public function sendNewsletter(Request $request)
{
    $request->validate([
        'subject' => 'required|string|max:255',
        'message' => 'nullable|string',
        'poster' => 'nullable|image|mimes:jpeg,png,webp,gif|max:2048',
    ]);

    $subject = $request->input('subject');
    $messageText = $request->input('message') ?? '';

    $path = null;

    if ($request->hasFile('poster')) {
        $path = $request->file('poster')->store('newsletter_posters', 'public');
    }

    $subscribers = NewsletterSubscription::all();

    foreach ($subscribers as $subscriber) {
        Mail::send([], [], function ($message) use ($subscriber, $subject, $messageText, $path) {
            $message->to($subscriber->email)
                    ->subject($subject);

            $htmlContent = '<div style="font-family: Arial, sans-serif; font-size: 16px; color: #333;">';

            if ($path) {
                $absolutePath = storage_path('app/public/' . $path);
                if (file_exists($absolutePath)) {
                    $cid = $message->embed($absolutePath);
                    $htmlContent .= '<p><img src="' . $cid . '" alt="Newsletter Image" style="max-width:100%; height:auto; border-radius: 8px;"></p>';
                }
            }

            $htmlContent .= '<p>' . nl2br(e($messageText)) . '</p>';

            $htmlContent .= '<p style="font-size:12px; color:#777; margin-top:20px;">If you want to unsubscribe, click <a href="' 
                . route('newsletter.unsubscribe', ['email' => urlencode($subscriber->email)]) . '">here</a>.</p>';

            $htmlContent .= '</div>';

            $message->html($htmlContent);
        });
    }

    // Delete the poster after sending
    if ($path) {
        Storage::disk('public')->delete($path);
    }

    return redirect()->route('admin.newsletter.index')->with('success', 'Newsletter sent successfully.');
}


public function unsubscribe($email)
{
    $subscriber = NewsletterSubscription::where('email', $email)->first();

    if ($subscriber) {
        $subscriber->delete();
        $message = 'You have successfully unsubscribed from the newsletter.';
    } else {
        $message = 'You have unsubscribed successfully.';
    }

   return view('admin.newsletter.unsubscribe-confirmation', compact('message'));

}

public function cleanOldPosters()
{
    $files = Storage::disk('public')->files('newsletter_posters');

    $now = time();
    $deletedCount = 0;

    foreach ($files as $file) {
        $fullPath = storage_path('app/public/' . $file);
        if (file_exists($fullPath)) {
            // Delete files older than 1 day (86400 seconds)
            if ($now - filemtime($fullPath) > 100) {
                Storage::disk('public')->delete($file);
                $deletedCount++;
            }
        }
    }

    return response()->json(['message' => "Old posters cleaned. Deleted: $deletedCount files."]);
}





}
