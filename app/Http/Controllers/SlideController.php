<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SlideModel;
use Illuminate\Support\Str;

class SlideController extends Controller
{
    public function list()
    {
        $data['getRecord'] = SlideModel::getRecord();
        $data['header_title'] = "Slide List";
        return view('admin.slide.list', $data);
    }

    public function add()
    {
        $data['header_title'] = "Add New Slide";
        return view('admin.slide.add', $data);
    }

    public function insert(Request $request)
    {
        request()->validate([
            'name' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'link' => 'nullable|url',
            'button_text' => 'nullable|string|max:100',
            'background_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:10240', // 10MB
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:5120' // 5MB
        ]);

        $slide = new SlideModel;
        $slide->name = trim($request->name);
        $slide->description = trim($request->description);
        $slide->link = trim($request->link);
        $slide->button_text = trim($request->button_text);

        if (auth()->check()) {
            $slide->created_by = auth()->user()->id;
        }

        // background image upload
        if (!empty($request->file('background_image'))) {
            $file = $request->file('background_image');
            $ext = $file->getClientOriginalExtension();
            $randomStr = date('YmdHis') . Str::random(20);
            $filename = strtolower($randomStr) . '.' . $ext;
            $file->move(public_path('upload/slider/'), $filename);
            $slide->background_image = $filename;
        }

        // foreground image upload
        if (!empty($request->file('image'))) {
            $file = $request->file('image');
            $ext = $file->getClientOriginalExtension();
            $randomStr = date('YmdHis') . Str::random(20) . 'b';
            $filename = strtolower($randomStr) . '.' . $ext;
            $file->move(public_path('upload/slider/'), $filename);
            $slide->image = $filename;
        }

        $slide->save();

        return redirect('admin/slide/list')->with('success', "Slide successfully created");
    }

    public function edit($id)
    {
        $data['getRecord'] = SlideModel::getSingle($id);

        if (!empty($data['getRecord'])) {
            $data['header_title'] = "Edit Slide";
            return view('admin.slide.edit', $data);
        } else {
            abort(404);
        }
    }

    public function update($id, Request $request)
    {
        request()->validate([
            'name' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'link' => 'nullable|url',
            'button_text' => 'nullable|string|max:100',
            'background_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:10240',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:5120'
        ]);

        $slide = SlideModel::getSingle($id);
        if (empty($slide)) {
            abort(404);
        }

        $slide->name = trim($request->name);
        $slide->description = trim($request->description);
        $slide->link = trim($request->link);
        $slide->button_text = trim($request->button_text);

        // background image replace
        if (!empty($request->file('background_image'))) {
            if (!empty($slide->background_image) && file_exists(public_path('upload/slider/' . $slide->background_image))) {
                @unlink(public_path('upload/slider/' . $slide->background_image));
            }
            $file = $request->file('background_image');
            $ext = $file->getClientOriginalExtension();
            $randomStr = date('YmdHis') . Str::random(20);
            $filename = strtolower($randomStr) . '.' . $ext;
            $file->move(public_path('upload/slider/'), $filename);
            $slide->background_image = $filename;
        }

        // foreground image replace
        if (!empty($request->file('image'))) {
            if (!empty($slide->image) && file_exists(public_path('upload/slider/' . $slide->image))) {
                @unlink(public_path('upload/slider/' . $slide->image));
            }
            $file = $request->file('image');
            $ext = $file->getClientOriginalExtension();
            $randomStr = date('YmdHis') . Str::random(20) . 'b';
            $filename = strtolower($randomStr) . '.' . $ext;
            $file->move(public_path('upload/slider/'), $filename);
            $slide->image = $filename;
        }

        $slide->save();

        return redirect('admin/slide/list')->with('success', "Slide successfully updated");
    }

    public function delete($id)
    {
        $slide = SlideModel::getSingle($id);

        if (empty($slide)) {
            abort(404);
        }

        if (!empty($slide->background_image) && file_exists(public_path('upload/slider/' . $slide->background_image))) {
            @unlink(public_path('upload/slider/' . $slide->background_image));
        }

        if (!empty($slide->image) && file_exists(public_path('upload/slider/' . $slide->image))) {
            @unlink(public_path('upload/slider/' . $slide->image));
        }

        $slide->delete();

        return redirect('admin/slide/list')->with('success', "Slide successfully deleted");
    }
}
