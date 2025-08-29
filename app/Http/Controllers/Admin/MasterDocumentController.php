<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use DataTables;
use Carbon\Carbon;

use App\Models\MasterDocumentMDC;

class MasterDocumentController extends Controller
{
    function __construct()
    {
        $this->middleware(['permission:access_mdc_master_document'], ['only' => ['index', 'indexData']]);
        $this->middleware(['permission:mdc_master_document_create'], ['only' => ['create', 'store']]);
        $this->middleware(['permission:mdc_master_document_show'], ['only' => ['show']]);
        $this->middleware(['permission:mdc_master_document_edit'], ['only' => ['edit', 'update']]);
        $this->middleware(['permission:mdc_master_document_destroy'], ['only' => ['destroy']]);
    }
    
    public function index()
    {
        $data = [
            "title" => "Master Document Control",
        ];
        return view('backend.master_document.index', compact('data'));
    }

    public function indexData(Request $request)
    {
        if ($request->ajax()) {
            try {
                $data = MasterDocumentMDC::orderBy('created_at', 'asc')->get();
                return DataTables::of($data)
                    ->addColumn('no', function ($row) {
                        static $increment = 0;
                        $increment++;
                        return $increment;
                    })
                    ->editColumn('tanggal_terbit', function ($row) {
                        if ($row->tanggal_terbit) {
                            return Carbon::parse($row->tanggal_terbit)->setTimezone(env('APP_TIMEZONE'))->format('d F Y');
                        } else {
                            return null;
                        }
                    })
                    ->editColumn('created_at', function ($row) {
                        if ($row->created_at) {
                            return Carbon::parse($row->created_at)->setTimezone(env('APP_TIMEZONE'))->format('d/m/Y H:i');
                        } else {
                            return null;
                        }
                    })
                    ->addColumn('action', function ($row) {
                        return '
                            <form id="deleteForm' .$row->id. '" action="' . route('mdc.master.document.destroy', $row->id) . '" method="POST" onsubmit="return confirmDelete('.$row->id.')">
                                ' . csrf_field() . '
                                ' . method_field('DELETE') . '
                                ' . (auth()->user()->can('mdc_master_document_show') ? '<a class="btn btn-secondary btn-xs btn-square mdi mdi-format-list-bulleted" href="' . route('mdc.master.document.show', $row->id) . '"> View</a>' : '') . '
                                ' . (auth()->user()->can('mdc_master_document_edit') ? '<a class="btn btn-success btn-xs btn-square mdi mdi-pencil" href="' . route('mdc.master.document.edit', $row->id) . '"> Edit</a>' : '') . '
                                ' . (auth()->user()->can('mdc_master_document_destroy') ? '<button type="submit" class="btn btn-danger btn-xs btn-square mdi mdi-delete"> Delete</button>' : '') . '
                            </form>';
                    })
                    ->rawColumns(['action'])
                    ->make(true);
            } catch (\Exception $e) {
                // Log or handle the error
                return response()->json(['error' => 'Error rendering DataTable: ' . $e->getMessage()], 500);
            }
        }
    }

    public function create()
    {
        $data = [
            "title" => "Create Document Control",
        ];
        return view('backend.master_document.create', compact('data'));
    }

    public function store(Request $request)
    {
        try {
            $this->validate($request, [
                'no_formulir' => 'required',
                'no_revisi' => 'required',
                'tanggal_terbit' => 'required',
            ]);
            
            MasterDocumentMDC::create([
                'no_formulir' => $request->input('no_formulir'),
                'no_revisi' => $request->input('no_revisi'),
                'tanggal_terbit' => $request->input('tanggal_terbit'),
            ]);

            return redirect()->route('mdc.master.document.index')
                        ->with('success','Document Control created successfully');
        } catch (\Exception $e) {
            // Log or handle the error
            return redirect()->route('mdc.master.document.index')
                    ->with('error','Error Create Document Control: '.$e->getMessage());
        }
    }

    public function show($id)
    {
        $document = MasterDocumentMDC::find($id);
        $data = [
            "title" => "Create Document Control",
            "document" => $document,
        ];

        return view('backend.master_document.show', compact('data'));
    }

    public function edit($id)
    {
        $document = MasterDocumentMDC::find($id);
        $data = [
            "title" => "Create Document Control",
            "document" => $document,
        ];

        return view('backend.master_document.edit', compact('data'));
    }

    public function update(Request $request, $id)
    {
        try {
            $this->validate($request, [
                'no_formulir' => 'required',
                'no_revisi' => 'required',
                'tanggal_terbit' => 'required',
            ]);

            $role = MasterDocumentMDC::find($id);
            $role->no_formulir = $request->input('no_formulir');
            $role->no_revisi = $request->input('no_revisi');
            $role->tanggal_terbit = $request->input('tanggal_terbit');
            $role->save();

            return redirect()->route('mdc.master.document.index')
                        ->with('success','Document Control updated successfully');
        } catch (\Exception $e) {
            // Log or handle the error
            return redirect()->route('mdc.master.document.index')
                    ->with('error','Error Update Document Control: '.$e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            DB::table("master_document_mdc")->where('id', $id)->delete();
            return redirect()->route('mdc.master.document.index')
                    ->with('success', 'Document Control deleted successfully');
        } catch (\Exception $e) {
            // Log or handle the error
            return redirect()->route('mdc.master.document.index')
                    ->with('error','Error Delete Document Control: '.$e->getMessage());
        }
    }
}