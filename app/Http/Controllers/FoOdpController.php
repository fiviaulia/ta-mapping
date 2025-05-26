<?php

namespace App\Http\Controllers;

use App\Models\FoOdp;
use Illuminate\Http\Request;

class FoOdpController extends Controller
{
    /**
     * List all ODP entries.
     */
    public function index()
    {
        $items = FoOdp::with(['lokasi', 'kabelOdc'])->get()->map(function ($odp) {
            return [
                'id'             => $odp->id,
                'lokasi_id'      => $odp->lokasi_id,
                'lokasi'         => [
                    'id'           => $odp->lokasi->id,
                    'nama_lokasi'  => $odp->lokasi->nama_lokasi,
                ],
                'kabel_odc_id'   => $odp->kabel_odc_id,
                'kabel_odc'      => [
                    'id'              => $odp->kabelOdc->id,
                    'nama_kabel_odc'  => $odp->kabelOdc->nama_kabel_odc,
                ],
                'nama_odp'       => $odp->nama_odp,
                'tipe_splitter'  => $odp->tipe_splitter,
                'created_at'     => $odp->created_at->toDateTimeString(),
                'updated_at'     => $odp->updated_at->toDateTimeString(),
            ];
        });

        return response()->json([
            'status' => 'success',
            'data'   => $items,
        ], 200);
    }

    /**
     * Create a new ODP.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'lokasi_id'      => 'required|exists:fo_lokasis,id',
            'kabel_odc_id'   => 'required|exists:fo_kabel_odcs,id',
            'nama_odp'       => 'required|string|max:255',
            'tipe_splitter'  => 'required|in:1:8,1:16,1:32',
        ]);

        $odp = FoOdp::create($data);

        return response()->json([
            'status'  => 'success',
            'data'    => [
                'id'             => $odp->id,
                'lokasi_id'      => $odp->lokasi_id,
                'kabel_odc_id'   => $odp->kabel_odc_id,
                'nama_odp'       => $odp->nama_odp,
                'tipe_splitter'  => $odp->tipe_splitter,
                'created_at'     => $odp->created_at->toDateTimeString(),
                'updated_at'     => $odp->updated_at->toDateTimeString(),
            ],
            'message' => 'ODP created.',
        ], 201);
    }

    /**
     * Show a single ODP.
     */
    public function show(FoOdp $foOdp)
    {
        $foOdp->load(['lokasi', 'kabelOdc']);

        return response()->json([
            'status' => 'success',
            'data'   => [
                'id'             => $foOdp->id,
                'lokasi_id'      => $foOdp->lokasi_id,
                'lokasi'         => [
                    'id'           => $foOdp->lokasi->id,
                    'nama_lokasi'  => $foOdp->lokasi->nama_lokasi,
                ],
                'kabel_odc_id'   => $foOdp->kabel_odc_id,
                'kabel_odc'      => [
                    'id'              => $foOdp->kabelOdc->id,
                    'nama_kabel_odc'  => $foOdp->kabelOdc->nama_kabel_odc,
                ],
                'nama_odp'       => $foOdp->nama_odp,
                'tipe_splitter'  => $foOdp->tipe_splitter,
                'created_at'     => $foOdp->created_at->toDateTimeString(),
                'updated_at'     => $foOdp->updated_at->toDateTimeString(),
            ],
        ], 200);
    }

    /**
     * Update an existing ODP.
     */
    public function update(Request $request, FoOdp $foOdp)
    {
        $data = $request->validate([
            'lokasi_id'      => 'sometimes|exists:fo_lokasis,id',
            'kabel_odc_id'   => 'sometimes|exists:fo_kabel_odcs,id',
            'nama_odp'       => 'sometimes|string|max:255',
            'tipe_splitter'  => 'sometimes|in:1:8,1:16,1:32',
        ]);

        $foOdp->update($data);

        return response()->json([
            'status'  => 'success',
            'data'    => [
                'id'             => $foOdp->id,
                'lokasi_id'      => $foOdp->lokasi_id,
                'kabel_odc_id'   => $foOdp->kabel_odc_id,
                'nama_odp'       => $foOdp->nama_odp,
                'tipe_splitter'  => $foOdp->tipe_splitter,
                'created_at'     => $foOdp->created_at->toDateTimeString(),
                'updated_at'     => $foOdp->updated_at->toDateTimeString(),
            ],
            'message' => 'ODP updated.',
        ], 200);
    }

    /**
     * Delete an ODP.
     */
    public function destroy(FoOdp $foOdp)
    {
        $foOdp->delete();

        return response()->json([
            'status'  => 'success',
            'message' => 'ODP deleted.',
        ], 200);
    }
}
