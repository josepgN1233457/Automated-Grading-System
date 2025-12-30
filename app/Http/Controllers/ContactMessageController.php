<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Mail\ContactResolvedMail;
use Mail;
use App\Models\ContactMessageModel;
use App\Models\ClassModel;

class ContactMessageController extends Controller
{
    /**
     * Admin inbox
     */
    public function index()
    {
        $data['header_title'] = "Contact Messages";
        $data['getRecord'] = ContactMessageModel::getRecord();

        return view('admin.contact.index', $data);
    }


    public function resolve($id)
    {

        $message = ContactMessageModel::findOrFail($id);
        $message->status = 1;
        $message->save();

        // Attach class name for email display
        $class = ClassModel::getSingle($message->class_id);
        $message->class_name = $class ? $class->name : 'N/A';

        // Send resolution email to user
        Mail::to($message->email)
            ->send(new ContactResolvedMail($message));

        return redirect()->back()
            ->with('success', 'Report marked as resolved and email sent to user.');
    }
}
