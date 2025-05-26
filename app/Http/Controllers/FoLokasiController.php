<?php

namespace App\Http\Controllers;

use App\Models\FoLokasi;
use Illuminate\Http\Request;

class FoLokasiController extends Controller
{
    /**
     * List all locations.
     */
    public function index()
    {
        $items = FoLokasi::all()->map(function ($lokasi) {
            return [
                'id'           => $lokasi->id,
                'nama_lokasi'  => $lokasi->nama_lokasi,
                'deskripsi'    => $lokasi->deskripsi,
                'latitude'     => $lokasi->latitude,
                'longitude'    => $lokasi->longitude,
                'created_at'   => $lokasi->created_at->toDateTimeString(),
                'updated_at'   => $lokasi->updated_at->toDateTimeString(),
            ];
        });

        return response()->json([
            'status' => 'success',
            'data'   => $items,
        ], 200);
    }

    /**
     * Create a new location.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_lokasi' => 'required|string|max:255',
            'deskripsi'    => 'required|nullable|string|max:255',
            'latitude'     => 'required|numeric',
            'longitude'    => 'required|numeric',
        ]);

        $lokasi = FoLokasi::create($data);

        return response()->json([
            'status'  => 'success',
            'data'    => [
                'id'           => $lokasi->id,
                'nama_lokasi'  => $lokasi->nama_lokasi,
                'deskripsi'    => $lokasi->deskripsi,
                'latitude'     => $lokasi->latitude,
                'longitude'    => $lokasi->longitude,
                'created_at'   => $lokasi->created_at->toDateTimeString(),
                'updated_at'   => $lokasi->updated_at->toDateTimeString(),
            ],
            'message' => 'Location created.',
        ], 201);
    }

    /**
     * Show a single location.
     */
    public function show(FoLokasi $foLokasi)
    {
        return response()->json([
            'status' => 'success',
            'data'   => [
                'id'           => $foLokasi->id,
                'nama_lokasi'  => $foLokasi->nama_lokasi,
                'deskripsi'    => $foLokasi->deskripsi,
                'latitude'     => $foLokasi->latitude,
                'longitude'    => $foLokasi->longitude,
                'created_at'   => $foLokasi->created_at->toDateTimeString(),
                'updated_at'   => $foLokasi->updated_at->toDateTimeString(),
            ],
        ], 200);
    }

    /**
     * Update an existing location.
     */
    public function update(Request $request, FoLokasi $foLokasi)
    {
        $data = $request->validate([
            'nama_lokasi' => 'sometimes|string|max:255',
            'deskripsi'    => 'nullable|string|max:255',
            'latitude'     => 'sometimes|numeric',
            'longitude'    => 'sometimes|numeric',
        ]);

        $foLokasi->update($data);

        return response()->json([
            'status'  => 'success',
            'data'    => [
                'id'           => $foLokasi->id,
                'nama_lokasi'  => $foLokasi->nama_lokasi,
                'deskripsi'    => $foLokasi->deskripsi,
                'latitude'     => $foLokasi->latitude,
                'longitude'    => $foLokasi->longitude,
                'created_at'   => $foLokasi->created_at->toDateTimeString(),
                'updated_at'   => $foLokasi->updated_at->toDateTimeString(),
            ],
            'message' => 'Location updated.',
        ], 200);
    }

    /**
     * Delete a location.
     */
    public function destroy(FoLokasi $foLokasi)
    {
        $foLokasi->delete();

        return response()->json([
            'status'  => 'success',
            'message' => 'Location deleted.',
        ], 200);
    }
}
