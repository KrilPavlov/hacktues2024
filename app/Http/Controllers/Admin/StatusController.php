<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Status;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

class StatusController extends Controller
{
    public function index()
    {
        return view('admin.statuses.index');
    }

    public function getDatatable(Request $request)
    {
        $statuses = Status::when($request->filled('name'), function ($query) use ($request) {
            $query->where('name', 'like', '%' . $request->input('name') . '%');
        })->orderBy('sort', 'desc');

        return DataTables::of($statuses)
            ->addIndexColumn()
            ->addColumn('select', function ($status) {
                return null;
            })
            ->addColumn('name', function ($status) {
                return $status->name;
            })
            ->addColumn('badge', function ($status) {
                return '<span class="badge badge-' . $status->badge . '">' . $status->badge . '</span>';
            })
            ->addColumn('action', function ($status) {
                $editRoute = route('admin.statuses.edit', $status->id);
                $deleteRoute = route('admin.statuses.destroy', $status->id);
                $rowId = 'statuses-' . $status->id;
                return view('components.admin.datatables.actions', compact("editRoute", "deleteRoute", "rowId"));
            })
            ->rawColumns(['action', 'badge'])
            ->make(true);
    }

    public function edit(Status $status)
    {
        return view('admin.statuses.edit', compact('status'));
    }

    public function update(Request $request, Status $status)
    {
        $validated = $request->validate([
            'name' => 'required|string|unique:statuses,name,' . $status->id,
            'badge' => 'nullable|string',
        ], [
            'name.unique' => 'Вече съществува статус с това име.',
            'name.required' => 'Полето "Име" е задължително.',
        ]);

        $status->update([
            'name' => $validated['name'],
            'badge' => $validated['badge'] ?? $status->badge,
        ]);

        return redirect()->route('admin.statuses.index')
            ->with('success', 'Статусът беше успешно редактиран!');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|unique:statuses,name',
            'badge' => 'nullable|string',
        ], [
            'name.unique' => 'Вече съществува статус с това име.',
            'name.required' => 'Полето "Име" е задължително.',
        ]);

        Status::create([
            'name' => $validated['name'],
            'badge' => $validated['badge'] ?? 'primary',
            'color' => '#000000'
        ]);
        return redirect()->back()->with('success', 'Успешно създаден статус.');
    }

    public function destroy(Status $status)
    {
        if (Order::where('status', $status->id)->exists()) {
            return response()->json(['success' => false, 'message' => 'Статусът се използва в няколко поръчки. Не може да го изтриете!']);
        }
        $status->delete();
        return response()->json(['success' => true, 'message' => 'Статусът е успешно изтрит!']);
    }
}
