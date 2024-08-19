<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Guaranty;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class GuarantyController extends Controller
{
    public function index()
    {
        return view('admin.guaranties.index');
    }

    public function getDatatable()
    {
        $returns = Guaranty::orderBy('id', 'desc')->get();

        return DataTables::of($returns)
            ->addColumn('user', function ($return) {
                return $return->name;
            })
            ->addColumn('reason', function ($return) {
                return $return->getReason();
            })
            ->addColumn('phone', function ($return) {
                return $return->phone;
            })
            ->addColumn('date', function ($return) {
                return Carbon::createFromTimestamp($return->date)->format('d.m.Y');
            })
            ->addColumn('action', function ($return) {
                $getDataRoute = route('admin.returns.show', $return->id);
                $btn = '
                <a href="javascript:;" class="btn btn-icon btn-warning btn-sm show-data" data-route="' . $getDataRoute . '" data-target="#dataModal" data-toggle="tooltip" title="Покажи">
                    <!--begin::Svg Icon | path: assets/media/icons/duotune/art/art005.svg-->
                    <span class="svg-icon svg-icon-5">
                        <i class="fas fa-eye"></i>
                    </span>
                    <!--end::Svg Icon-->
                </a>';
                return $btn;
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    public function show(Guaranty $return)
    {
        $data = $return->toArray();
        $data['reason'] = $return->getReason();
        $data['date'] = Carbon::createFromTimestamp($return->date)->format('d.m.Y');
        return response()->json(['success' => true, 'data' => $data]);
    }
}
