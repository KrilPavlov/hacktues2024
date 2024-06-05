<?php

namespace App\Http\Controllers\Admin;

use App\Models\Message;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use App\Http\Controllers\Controller;
use App\Models\Type;
use Carbon\Carbon;
use App\Traits\Image;

class MessageController extends Controller
{
    use Image;
    public function __construct()
    {
        $this->middleware('admin');
    }

    public function index()
    {
        return view('admin.messages.index');
    }

    public function show()
    {
    }

    public function create() {
        $types = Type::all();
        return view('admin.messages.create', compact('types'));
    }

    public function edit(Message $message)
    {
        $types = Type::all();
        $colors = unserialize($message->color);
        return view('admin.messages.edit', compact('message', 'types', 'colors'));
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate(
            [
                'name' => 'required|string|min:5|max:155',
                'url' => 'required|string|min:5|max:155',
                'first_date' => 'required|date',
                'last_date' => 'required|date|after_or_equal:first_date',
                'type' => 'required'

            ],
            [
                'name.required' => 'Полето за наименование е празно.',
                'name.min' => 'Наименованието е твърде късо.',
                'url.required' => 'Полето за URL е празно.',
                'url.min' => 'URL е твърде късо.',
                'first_date.required' => 'Не сте посочили първоначална дата.',
                'last_date.required' => 'Не сте посочили крайна дата.',
                'last_date.after_or_equal' => 'Крайната дата трябва да бъде същата или след първоначалната дата.',
                'type' => 'Не сте избрали категория.'
            ]
        );

        $message = new Message;
        $message->name = $request->name;
        $message->link = $request->url;
        $message->text = $request->description;
        $message->type = $request->type;
        $message->fdate = Carbon::createFromFormat('d.m.Y', $request->first_date)->timestamp;
        $message->tdate = Carbon::createFromFormat('d.m.Y', $request->last_date)->timestamp;
        $message->color = serialize(['color' => $request->color, 'background' => $request->background]);
        $message->show_time = $request->has('timer') ? 1 : 0;

        if (isset($request->thumbnail) && $request->thumbnail != null) {
            $img = $request->thumbnail;
            $message->image = $this->saveImage('message', $img);
            $message->save();
        }
        $message->save();
        return redirect()->route('admin.messages.index')->with('success', 'Успешно създадохте съобщение.');
    }

    public function update(Request $request, Message $message)
    {
        $validatedData = $request->validate(
            [
                'name' => 'required|string|min:5|max:155',
                'url' => 'required|string|min:5|max:155',
                'first_date' => 'required|date',
                'last_date' => 'required|date|after_or_equal:first_date',
                'type' => 'required'

            ],
            [
                'name.required' => 'Полето за наименование е празно.',
                'name.min' => 'Наименованието е твърде късо.',
                'url.required' => 'Полето за URL е празно.',
                'url.min' => 'URL е твърде късо.',
                'first_date.required' => 'Не сте посочили първоначална дата.',
                'last_date.required' => 'Не сте посочили крайна дата.',
                'last_date.after_or_equal' => 'Крайната дата трябва да бъде същата или след първоначалната дата.',
                'type' => 'Не сте избрали категория.'
            ]
        );
        $message->name = $request->name;
        $message->link = $request->url;
        $message->text = $request->text;
        $message->type = $request->type;
        $message->fdate = Carbon::createFromFormat('d.m.Y', $request->first_date)->timestamp;
        $message->tdate = Carbon::createFromFormat('d.m.Y', $request->last_date)->timestamp;
        $message->color = serialize(['color' => $request->color, 'background' => $request->background]);
        $message->show_time = $request->has('timer') ? 1 : 0;

        if (isset($request->thumbnail) && $request->thumbnail != null) {
            $img = $request->thumbnail;
            $this->deleteImage('blog', '', $message->image);
            $message->image = $this->saveImage('message', $img);
            $message->save();
        }
        $message->save();
        return redirect()->route('admin.messages.index')->with('success', 'Успешно редактирахте съобщението.');
    }

    public function getDatatable()
    {
        $messages = Message::orderBy('id', 'desc')->get();

        return DataTables::of($messages)
            ->addIndexColumn()
            ->addColumn('name', function ($message) {
                return $message->name;
            })
            ->addColumn('type', function ($message) {
                if ($message->getType) {
                    return $message->getType->name;
                }
                return '';
            })
            ->addColumn('period', function ($message) {
                return $message->getPeriod();
            })
            ->addColumn('action', function ($message) {
                $editRoute = route('admin.messages.edit', $message);
                $deleteRoute = route('admin.messages.destroy', $message);
                $picShowRoute = asset($message->getImagePath());
                $rowId = 'admin-' . $message->id;
                return view('components.admin.datatables.actions', compact("editRoute", "rowId", "deleteRoute", "picShowRoute"));
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    public function destroy(Message $message)
    {
        if ($message) {
            $this->deleteImage('blog', '', $message->image);
            $message->delete();
            return response()->json(['success' => true]);
        }
    }
}
