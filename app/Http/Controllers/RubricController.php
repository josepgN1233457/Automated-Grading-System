<?php

namespace App\Http\Controllers;

use App\Models\Rubric;
use App\Models\RubricItem;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class RubricController extends Controller
{
    /* ================= ADMIN ================= */

    public function list()
    {
        $data['rubrics'] = Rubric::latest()->get();
        $data['header_title'] = 'Rubric List';
        return view('admin.rubric.list', $data);
    }

    public function add()
    {
        $data['header_title'] = 'Add Rubric';
        return view('admin.rubric.add', $data);
    }

    public function insert(Request $request)
    {
        $total = collect($request->items)->sum('max');
        if ($total !== 100) return back()->withErrors('Total marks must be 100');

        $rubric = Rubric::create(['name' => $request->name]);

        foreach ($request->items as $i => $item) {
            RubricItem::create([
                'rubric_id' => $rubric->id,
                'key'   => Str::slug($item['title'], '_'),
                'title' => $item['title'],
                'max'   => $item['max'],
                'order' => $i
            ]);
        }

        return redirect('admin/rubric/list')->with('success', 'Rubric created');
    }

    public function edit($id)
    {
        $data['rubric'] = Rubric::with('items')->findOrFail($id);
        $data['header_title'] = 'Edit Rubric';
        return view('admin.rubric.edit', $data);
    }

   public function update(Request $request, $id)
    {
        $rubric = Rubric::findOrFail($id);
        $rubric->update(['name' => $request->name]);

        if ($request->has('items') && is_array($request->items)) {
            foreach ($request->items as $itemId => $data) {
                RubricItem::where('id', $itemId)->update([
                    'title' => $data['title'],
                    'max'   => $data['max'],
                ]);
            }
        }

        $maxOrder = RubricItem::where('rubric_id', $rubric->id)->max('order') ?? 0;

        if ($request->has('new_items') && is_array($request->new_items)) {
            foreach ($request->new_items as $item) {
                if (trim($item['title'] ?? '') === '') continue;

                RubricItem::create([
                    'rubric_id' => $rubric->id,
                    'key'   => Str::slug($item['title'], '_'),
                    'title' => $item['title'],
                    'max'   => $item['max'],
                    'order' => ++$maxOrder,
                ]);
            }
        }

        return redirect('admin/rubric/list')->with('success', 'Rubric updated');
    }


    public function delete($id)
    {
        RubricItem::where('rubric_id', $id)->delete();
        Rubric::where('id', $id)->delete();
        return redirect('admin/rubric/list')->with('success', 'Rubric deleted');
    }

    public function deleteItem($id)
    {
        RubricItem::findOrFail($id)->delete();
        return back()->with('success', 'Rubric row deleted');
    }

    public function reorder(Request $request)
    {
        foreach ($request->order as $index => $id) {
            RubricItem::where('id', $id)->update(['order' => $index]);
        }
        return response()->json(['status' => 'ok']);
    }

    /* ================= TEACHER ================= */

    public function rubricTeacherList()
    {
        $data['rubrics'] = Rubric::latest()->get();
        $data['header_title'] = 'My Rubrics';
        return view('teacher.rubric.list', $data);
    }

    public function rubricTeacherAdd()
    {
        $data['header_title'] = 'Add Rubric';
        return view('teacher.rubric.add', $data);
    }

    public function rubricTeacherInsert(Request $request)
    {
        $total = collect($request->items)->sum('max');
        if ($total !== 100) return back()->withErrors('Total marks must be 100');

        $rubric = Rubric::create([
            'name' => $request->name,
            'created_by' => Auth::id()
        ]);

        foreach ($request->items as $i => $item) {
            RubricItem::create([
                'rubric_id' => $rubric->id,
                'key'   => Str::slug($item['title'], '_'),
                'title' => $item['title'],
                'max'   => $item['max'],
                'order' => $i
            ]);
        }

        return redirect('teacher/rubric/list')->with('success', 'Rubric created');
    }

    public function rubricTeacherEdit($id)
    {
        $data['rubric'] = Rubric::with('items')->findOrFail($id);
        $data['header_title'] = 'Edit Rubric';
        return view('teacher.rubric.edit', $data);
    }


    public function rubricTeacherUpdate(Request $request, $id)
    {
        $rubric = Rubric::findOrFail($id);
        $rubric->update(['name' => $request->name]);

        if ($request->has('items') && is_array($request->items)) {
            foreach ($request->items as $itemId => $data) {
                RubricItem::where('id', $itemId)->update([
                    'title' => $data['title'],
                    'max'   => $data['max'],
                ]);
            }
        }

        $maxOrder = RubricItem::where('rubric_id', $rubric->id)->max('order') ?? 0;

        if ($request->has('new_items') && is_array($request->new_items)) {
            foreach ($request->new_items as $item) {
                if (trim($item['title'] ?? '') === '') continue;

                RubricItem::create([
                    'rubric_id' => $rubric->id,
                    'key'   => Str::slug($item['title'], '_'),
                    'title' => $item['title'],
                    'max'   => $item['max'],
                    'order' => ++$maxOrder,
                ]);
            }
        }

        return redirect('teacher/rubric/list')->with('success', 'Rubric updated');
    }



    public function rubricTeacherDelete($id)
    {
        $rubric = Rubric::findOrFail($id);
        abort_if($rubric->created_by !== Auth::id(), 403);

        RubricItem::where('rubric_id', $id)->delete();
        $rubric->delete();

        return redirect('teacher/rubric/list')->with('success', 'Rubric deleted');
    }

    public function teacherDeleteItem($id)
    {
        $item = RubricItem::findOrFail($id);


        $item->delete();
        return back()->with('success', 'Rubric row deleted');
    }

    public function rubricTeacherReorder(Request $request)
    {
        foreach ($request->order as $index => $id) {
            RubricItem::where('id', $id)->update(['order' => $index]);
        }
        return response()->json(['status' => 'ok']);
    }
}
