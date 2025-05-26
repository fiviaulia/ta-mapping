<?php

namespace App\Http\Controllers;

use App\Models\FoKabelOdc;
use Illuminate\Http\Request;

class FoKabelOdcController extends Controller
{
    /**
     * List all kabel‐odc entries.
     */
    public function index()
    {
        $items = FoKabelOdc::with('odc')->get()->map(function ($kabel) {
            return [
                'id'               => $kabel->id,
                'odc_id'           => $kabel->odc_id,
                'odc'              => [
                    'id'       => $kabel->odc->id,
                    'nama_odc' => $kabel->odc->nama_odc,
                ],
                'nama_kabel_odc'   => $kabel->nama_kabel_odc,
                'tipe_kabel'       => $kabel->tipe_kabel,
                'panjang_kabel'    => $kabel->panjang_kabel,
                'jumlah_tube'      => $kabel->jumlah_tube,
                'jumlah_core'      => $kabel->jumlah_core,
                'created_at'       => $kabel->created_at->toDateTimeString(),
                'updated_at'       => $kabel->updated_at->toDateTimeString(),
            ];
        });

        return response()->json([
            'status' => 'success',
            'data'   => $items,
        ], 200);
    }

    /**
     * Create a new kabel‐odc.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'odc_id'           => 'required|exists:fo_odcs,id',
            'nama_kabel_odc'   => 'required|string|max:255',
            'tipe_kabel'       => 'required|in:singlecore,multicore',
            'panjang_kabel'    => 'required|integer',
            'jumlah_tube'      => 'required|integer',
            'jumlah_core'      => 'required|integer',
        ]);

        $kabel = FoKabelOdc::create($data);

        return response()->json([
            'status'  => 'success',
            'data'    => [
                'id'               => $kabel->id,
                'odc_id'           => $kabel->odc_id,
                'nama_kabel_odc'   => $kabel->nama_kabel_odc,
                'tipe_kabel'       => $kabel->tipe_kabel,
                'panjang_kabel'    => $kabel->panjang_kabel,
                'jumlah_tube'      => $kabel->jumlah_tube,
                'jumlah_core'      => $kabel->jumlah_core,
                'created_at'       => $kabel->created_at->toDateTimeString(),
                'updated_at'       => $kabel->updated_at->toDateTimeString(),
            ],
            'message' => 'Kabel ODC created.',
        ], 201);
    }

    /**
     * Show a single kabel‐odc.
     */
    public function show(FoKabelOdc $foKabelOdc)
    {
        $foKabelOdc->load('odc');

        return response()->json([
            'status' => 'success',
            'data'   => [
                'id'               => $foKabelOdc->id,
                'odc_id'           => $foKabelOdc->odc_id,
                'odc'              => [
                    'id'       => $foKabelOdc->odc->id,
                    'nama_odc' => $foKabelOdc->odc->nama_odc,
                ],
                'nama_kabel_odc'   => $foKabelOdc->nama_kabel_odc,
                'tipe_kabel'       => $foKabelOdc->tipe_kabel,
                'panjang_kabel'    => $foKabelOdc->panjang_kabel,
                'jumlah_tube'      => $foKabelOdc->jumlah_tube,
                'jumlah_core'      => $foKabelOdc->jumlah_core,
                'created_at'       => $foKabelOdc->created_at->toDateTimeString(),
                'updated_at'       => $foKabelOdc->updated_at->toDateTimeString(),
            ],
        ], 200);
    }

    /**
     * Update an existing kabel‐odc.
     */
    public function update(Request $request, FoKabelOdc $foKabelOdc)
    {
        $data = $request->validate([
            'odc_id'           => 'sometimes|exists:fo_odcs,id',
            'nama_kabel_odc'   => 'sometimes|string|max:255',
            'tipe_kabel'       => 'sometimes|in:singlecore,multicore',
            'panjang_kabel'    => 'sometimes|integer',
            'jumlah_tube'      => 'sometimes|integer',
            'jumlah_core'      => 'sometimes|integer',
        ]);

        $foKabelOdc->update($data);

        return response()->json([
            'status'  => 'success',
            'data'    => [
                'id'               => $foKabelOdc->id,
                'odc_id'           => $foKabelOdc->odc_id,
                'nama_kabel_odc'   => $foKabelOdc->nama_kabel_odc,
                'tipe_kabel'       => $foKabelOdc->tipe_kabel,
                'panjang_kabel'    => $foKabelOdc->panjang_kabel,
                'jumlah_tube'      => $foKabelOdc->jumlah_tube,
                'jumlah_core'      => $foKabelOdc->jumlah_core,
                'created_at'       => $foKabelOdc->created_at->toDateTimeString(),
                'updated_at'       => $foKabelOdc->updated_at->toDateTimeString(),
            ],
            'message' => 'Kabel ODC updated.',
        ], 200);
    }

    /**
     * Delete a kabel‐odc.
     */
    public function destroy(FoKabelOdc $foKabelOdc)
    {
        $foKabelOdc->delete();

        return response()->json([
            'status'  => 'success',
            'message' => 'Kabel ODC deleted.',
        ], 200);
    }
}
