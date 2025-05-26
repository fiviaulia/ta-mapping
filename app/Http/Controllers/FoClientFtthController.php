<?php

namespace App\Http\Controllers;

use App\Models\FoClientFtth;
use Illuminate\Http\Request;

class FoClientFtthController extends Controller
{
    public function index()
    {
        $items = FoClientFtth::with(['lokasi', 'kabelOdp'])->get()->map(function ($c) {
            return [
                'id'             => $c->id,
                'lokasi_id'      => $c->lokasi_id,
                'lokasi'         => [
                    'id'          => $c->lokasi->id,
                    'nama_lokasi' => $c->lokasi->nama_lokasi,
                ],
                'kabel_odp_id'   => $c->kabel_odp_id,
                'kabel_odp'      => [
                    'id'               => $c->kabelOdp->id,
                    'nama_kabel_odp'   => $c->kabelOdp->nama_kabel_odp,
                ],
                'nama_client'    => $c->nama_client,
                'alamat'         => $c->alamat,
                'created_at'     => $c->created_at->toDateTimeString(),
                'updated_at'     => $c->updated_at->toDateTimeString(),
            ];
        });

        return response()->json([
            'status' => 'success',
            'data'   => $items,
        ], 200);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'lokasi_id'     => 'required|exists:fo_lokasis,id',
            'kabel_odp_id'  => 'required|exists:fo_kabel_odps,id',
            'nama_client'   => 'required|string|max:255',
            'alamat'        => 'required|string|max:255',
        ]);

        $c = FoClientFtth::create($data);

        return response()->json([
            'status'  => 'success',
            'data'    => [
                'id'           => $c->id,
                'lokasi_id'    => $c->lokasi_id,
                'kabel_odp_id' => $c->kabel_odp_id,
                'nama_client'  => $c->nama_client,
                'alamat'       => $c->alamat,
                'created_at'   => $c->created_at->toDateTimeString(),
                'updated_at'   => $c->updated_at->toDateTimeString(),
            ],
            'message' => 'Client FTTH created.',
        ], 201);
    }

    public function show(FoClientFtth $foClientFtth)
    {
        $foClientFtth->load(['lokasi', 'kabelOdp']);

        return response()->json([
            'status' => 'success',
            'data'   => [
                'id'             => $foClientFtth->id,
                'lokasi_id'      => $foClientFtth->lokasi_id,
                'lokasi'         => [
                    'id'          => $foClientFtth->lokasi->id,
                    'nama_lokasi' => $foClientFtth->lokasi->nama_lokasi,
                ],
                'kabel_odp_id'   => $foClientFtth->kabel_odp_id,
                'kabel_odp'      => [
                    'id'               => $foClientFtth->kabelOdp->id,
                    'nama_kabel_odp'   => $foClientFtth->kabelOdp->nama_kabel_odp,
                ],
                'nama_client'    => $foClientFtth->nama_client,
                'alamat'         => $foClientFtth->alamat,
                'created_at'     => $foClientFtth->created_at->toDateTimeString(),
                'updated_at'     => $foClientFtth->updated_at->toDateTimeString(),
            ],
        ], 200);
    }

    public function update(Request $request, FoClientFtth $foClientFtth)
    {
        $data = $request->validate([
            'lokasi_id'     => 'sometimes|exists:fo_lokasis,id',
            'kabel_odp_id'  => 'sometimes|exists:fo_kabel_odps,id',
            'nama_client'   => 'sometimes|string|max:255',
            'alamat'        => 'sometimes|string|max:255',
        ]);

        $foClientFtth->update($data);

        return response()->json([
            'status'  => 'success',
            'data'    => [
                'id'           => $foClientFtth->id,
                'lokasi_id'    => $foClientFtth->lokasi_id,
                'kabel_odp_id' => $foClientFtth->kabel_odp_id,
                'nama_client'  => $foClientFtth->nama_client,
                'alamat'       => $foClientFtth->alamat,
                'created_at'   => $foClientFtth->created_at->toDateTimeString(),
                'updated_at'   => $foClientFtth->updated_at->toDateTimeString(),
            ],
            'message' => 'Client FTTH updated.',
        ], 200);
    }

    public function destroy(FoClientFtth $foClientFtth)
    {
        $foClientFtth->delete();

        return response()->json([
            'status'  => 'success',
            'message' => 'Client FTTH deleted.',
        ], 200);
    }
}
