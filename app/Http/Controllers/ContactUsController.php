<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ContactMessageModel;
use App\Models\SettingModel;
use App\Models\ClassModel;
use App\Mail\ContactAdminMail;
use App\Mail\ContactUserMail;
use Mail;

class ContactUsController extends Controller
{
    /**
     * Show contact page
     */
    public function index()
    {
        $data['header_title'] = "Contact Us";
        $setting = SettingModel::getSingle();
        $classes = ClassModel::getClass(); // existing method

        return view('contact.index', $data)->with([
            'setting' => $setting,
            'classes' => $classes,
        ]);
    }

    /**
     * Submit contact report
     */
    public function submit(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|email',
            'phone'    => 'required|string|max:30',
            'class_id' => 'required|integer',
            'message'  => 'required|string',
        ]);

        $contact = ContactMessageModel::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'phone'    => $request->phone,
            'class_id' => $request->class_id,
            'message'  => $request->message,
        ]);

        $setting = SettingModel::getSingle();
        $class   = ClassModel::getSingle($request->class_id);

        // Attach extra info for email only (no DB change)
        $contact->class_name = $class ? $class->name : 'N/A';

        // Send to admin
        if (!empty($setting->contact_email)) {
            Mail::to($setting->contact_email)
                ->send(new ContactAdminMail($contact));
        }

        // Confirmation to user
        Mail::to($contact->email)
            ->send(new ContactUserMail($contact));

        return redirect()->back()->with(
            'success',
            'Your report has been sent successfully.'
        );
    }
}
