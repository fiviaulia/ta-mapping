<?php

namespace App\Http\Controllers;

use App\Models\FoOdc;
use Illuminate\Http\Request;

class FoOdcController extends Controller
{
    /**
     * List all ODC entries.
     */
    public function index()
    {
        $items = FoOdc::with('lokasi')->get()->map(function ($odc) {
            return [
                'id' => $odc->id,
                'lokasi_id' => $odc->lokasi_id,
                'lokasi' => $odc->lokasi ? [
                    'id' => $odc->lokasi->id,
                    'nama_lokasi' => $odc->lokasi->nama_lokasi,
                ] : null,
                'nama_odc' => $odc->nama_odc,
                'tipe_splitter' => $odc->tipe_splitter,
                'created_at' => $odc->created_at ? $odc->created_at->toDateTimeString() : null,
                'updated_at' => $odc->updated_at ? $odc->updated_at->toDateTimeString() : null,
            ];
        });

        return response()->json([
            'status' => 'success',
            'data' => $items,
        ], 200);
    }

    /**
     * Create a new ODC.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'lokasi_id'     => 'required|exists:fo_lokasis,id',
            'nama_odc'      => 'required|string|max:255',
            'tipe_splitter' => 'required|in:1:8,1:16,1:32',
        ]);

        $odc = FoOdc::create($data);

        return response()->json([
            'status'  => 'success',
            'data'    => [
                'id'             => $odc->id,
                'lokasi_id'      => $odc->lokasi_id,
                'nama_odc'       => $odc->nama_odc,
                'tipe_splitter'  => $odc->tipe_splitter,
                'created_at'     => $odc->created_at->toDateTimeString(),
                'updated_at'     => $odc->updated_at->toDateTimeString(),
            ],
            'message' => 'ODC created.',
        ], 201);
    }

    /**
     * Show a single ODC.
     */
    public function show(FoOdc $foOdc)
    {
        // eager‐load lokasi for context
        $foOdc->load('lokasi');

        return response()->json([
            'status' => 'success',
            'data'   => [
                'id'             => $foOdc->id,
                'lokasi_id'      => $foOdc->lokasi_id,
                'lokasi'         => [
                    'id'           => $foOdc->lokasi->id,
                    'nama_lokasi'  => $foOdc->lokasi->nama_lokasi,
                ],
                'nama_odc'       => $foOdc->nama_odc,
                'tipe_splitter'  => $foOdc->tipe_splitter,
                'created_at'     => $foOdc->created_at->toDateTimeString(),
                'updated_at'     => $foOdc->updated_at->toDateTimeString(),
            ],
        ], 200);
    }

    /**
     * Update an existing ODC.
     */
    public function update(Request $request, FoOdc $foOdc)
    {
        $data = $request->validate([
            'lokasi_id'     => 'sometimes|exists:fo_lokasis,id',
            'nama_odc'      => 'sometimes|string|max:255',
            'tipe_splitter' => 'sometimes|in:1:8,1:16,1:32',
        ]);

        $foOdc->update($data);

        return response()->json([
            'status'  => 'success',
            'data'    => [
                'id'             => $foOdc->id,
                'lokasi_id'      => $foOdc->lokasi_id,
                'nama_odc'       => $foOdc->nama_odc,
                'tipe_splitter'  => $foOdc->tipe_splitter,
                'created_at'     => $foOdc->created_at->toDateTimeString(),
                'updated_at'     => $foOdc->updated_at->toDateTimeString(),
            ],
            'message' => 'ODC updated.',
        ], 200);
    }

    /**
     * Delete an ODC.
     */
    public function destroy(FoOdc $foOdc)
    {
        $foOdc->delete();

        return response()->json([
            'status'  => 'success',
            'message' => 'ODC deleted.',
        ], 200);
    }
}
