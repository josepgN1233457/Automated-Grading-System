<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AboutModel;
use Illuminate\Support\Str;

class AboutController extends Controller
{
    /* ================= ADMIN ================= */

    public function edit()
    {
        $data['header_title'] = 'About School';
        $data['about'] = AboutModel::getSingle();
        return view('admin.about.edit', $data);
    }

    public function update(Request $request)
    {
        $about = AboutModel::getSingle() ?? new AboutModel;

        $about->school_name = trim($request->school_name);
        $about->description = $request->description;

        // IMAGE UPLOAD
        if ($request->hasFile('image')) {

            if (!empty($about->image) && file_exists('upload/about/'.$about->image)) {
                unlink('upload/about/'.$about->image);
            }

            $ext = $request->file('image')->getClientOriginalExtension();
            $filename = date('YmdHis').Str::random(20).'.'.$ext;
            $request->file('image')->move('upload/about/', $filename);

            $about->image = $filename;
        }

        $about->save();

        return redirect()->back()->with('success', 'About page updated successfully.');
    }

    /* ================= FRONTEND ================= */

    public function index()
    {
        $about = AboutModel::getSingle();
        return view('about.index', compact('about'));
    }
}
