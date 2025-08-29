<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Resources\AssetResource;
use App\Models\AssetManagement\FixAssetsMaster;
use App\Models\RRFReference;
use App\Models\Status;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class RRFReferenceAPI extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index() {}

    /**
     * Store a newly created resource in storage.
     */
    public function storeRrfReference(Request $request)
    {

        try {

            $rrf_id             = $request->input('rrf_id');
            $requestor_nik      = $request->input('requestor_nik');
            $requestor_name     = $request->input('requestor_name');
            $dept_id            = $request->input('dept_id');
            $loc_id             = $request->input('loc_id');
            $project            = $request->input('project');
            $require_date       = $request->input('require_date');
            $employement_status = $request->input('employement_status');
            $position           = $request->input('position');
            $number_of_person   = $request->input('number_of_person');
            $request_key        = $request->input('key');

            $key = env('API_KEY');
            $status = 1;

            if ($request_key && $request_key == $key) {
                $storedReferences = [];

                for ($i = 1; $i <= (int)$number_of_person; $i++) {
                    $rrf_reference = new RRFReference();
                    $reference_code = $rrf_reference->generateReferenceCode();

                    $rrf_reference->rrf_id              = $rrf_id;
                    $rrf_reference->reference_code      = $reference_code;
                    $rrf_reference->requestor_nik       = $requestor_nik;
                    $rrf_reference->requestor_name      = $requestor_name;
                    $rrf_reference->dept_id             = $dept_id;
                    $rrf_reference->loc_id              = $loc_id;
                    $rrf_reference->project             = $project;
                    $rrf_reference->require_date        = $require_date;
                    $rrf_reference->employement_status  = $employement_status;
                    $rrf_reference->position            = $position;
                    $rrf_reference->status              = $status;
                    $rrf_reference->save();

                    $storedReferences[] = $reference_code;
                }
            } else {
                return response()->json(['msg' => 'Unauthorized'], 401);
            }

            return response()->json([
                'msg' => 'Data has been stored',
                'total_persons' => $number_of_person,
                'references' => $storedReferences,
            ], 200);
        } catch (\Throwable $th) {
            Log::error('Error storing RRFReference', ['error' => $th->getMessage()]);
            return response()->json(['msg' => 'Data not stored', 'error' => $th->getMessage()], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(RRFReference $rRFReference)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, RRFReference $rRFReference, $rrf_id)
    {
        try {
            $key = env('API_KEY');
            $request_key = $request->input('key');

            if ($request_key !== $key) {
                return response()->json(['msg' => 'Unauthorized'], 401);
            }

            # cari rrf berdasarkan rrf_id
            $rrfReferences = RRFReference::where('rrf_id', $rrf_id)->get();

            // var_dump($request->input('cancel') === 'cancel');die;
            if ($rrfReferences->isEmpty()) {
                return response()->json(['msg' => 'RRFReference records not found'], 404);
            }

            // ambil status_rrf dari table rrf_master di HRIS
            $rrfStatus = DB::connection('hris_db')
                ->table('rrf_master')
                ->where('id', $rrf_id) // Use rrf_id to check rrf_status
                ->value('status_rrf'); // Get the rrf_status

            // looping rrf berdasarkan rrf_id
            foreach ($rrfReferences as $rrfReference) {
                // cek apakah aset sudah dipilih atau belum
                if ($rrfReference->asset_id) {
                    $asset_rrf = FixAssetsMaster::find($rrfReference->asset_id); # cari id asset di table fix_asset_master berdasarkan asset_id di rrf_reference
                    if ($asset_rrf) {
                        // Set the asset status to 'available'
                        $asset_rrf->asset_status = 'available';                 # ubah status asset jadi available kalau rrf dicancel
                        $asset_rrf->save();
                    }
                }

                // Update kolom2 di rrf_reference
                $rrfReference->status = 12;
                $rrfReference->deliver_type = null;
                $rrfReference->asset_id = null;
                $rrfReference->asset_number = null;
                $rrfReference->save();
            }

            return response()->json(['msg' => 'RRFReferences updated successfully'], 200);

        } catch (\Throwable $th) {
            Log::error('Error updating RRFReference', ['error' => $th->getMessage()]);
            return response()->json(['msg' => 'Error updating data', 'error' => $th->getMessage()], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(RRFReference $rRFReference)
    {
        //
    }
}
