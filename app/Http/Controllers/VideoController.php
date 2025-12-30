<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\VideoModel;
use Illuminate\Support\Str;

class VideoController extends Controller
{
    public function list()
    {
        $data['getRecord'] = VideoModel::getRecord();
        $data['header_title'] = "Video List";
        return view('admin.video.list', $data);
    }

    public function add()
    {
        $data['header_title'] = "Add New Video";
        return view('admin.video.add', $data);
    }

    public function insert(Request $request)
    {
        request()->validate([
            'title' => 'required|string|max:255',
            'video' => 'required|mimes:mp4,mov,avi,wmv,webm|max:51200' // 50MB
        ]);

        $video = new VideoModel;
        $video->title = trim($request->title);

        if (auth()->check()) {
            $video->created_by = auth()->user()->id;
        }

        if (!empty($request->file('video'))) {
            $file = $request->file('video');
            $ext = $file->getClientOriginalExtension();
            $randomStr = date('YmdHis') . Str::random(20);
            $filename = strtolower($randomStr) . '.' . $ext;
            $file->move(public_path('upload/video/'), $filename);
            $video->video = $filename;
        }

        $video->save();

        return redirect('admin/video/list')->with('success', "Video successfully created");
    }

    public function edit($id)
    {
        $data['getRecord'] = VideoModel::getSingle($id);

        if (!empty($data['getRecord'])) {
            $data['header_title'] = "Edit Video";
            return view('admin.video.edit', $data);
        } else {
            abort(404);
        }
    }

    public function update($id, Request $request)
    {
        request()->validate([
            'title' => 'required|string|max:255',
            'video' => 'nullable|mimes:mp4,mov,avi,wmv,webm|max:51200'
        ]);

        $video = VideoModel::getSingle($id);
        if (empty($video)) {
            abort(404);
        }

        $video->title = trim($request->title);

        if (!empty($request->file('video'))) {

            if (!empty($video->video) && file_exists(public_path('upload/video/' . $video->video))) {
                @unlink(public_path('upload/video/' . $video->video));
            }

            $file = $request->file('video');
            $ext = $file->getClientOriginalExtension();
            $randomStr = date('YmdHis') . Str::random(20);
            $filename = strtolower($randomStr) . '.' . $ext;
            $file->move(public_path('upload/video/'), $filename);
            $video->video = $filename;
        }

        $video->save();

        return redirect('admin/video/list')->with('success', "Video successfully updated");
    }

    public function delete($id)
    {
        $video = VideoModel::getSingle($id);

        if (empty($video)) {
            abort(404);
        }

        if (!empty($video->video) && file_exists(public_path('upload/video/' . $video->video))) {
            @unlink(public_path('upload/video/' . $video->video));
        }

        $video->delete();

        return redirect('admin/video/list')->with('success', "Video successfully deleted");
    }
}
