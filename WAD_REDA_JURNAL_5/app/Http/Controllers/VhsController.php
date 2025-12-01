<?php

namespace App\Http\Controllers;

use App\Models\Vhs;
use App\Http\Resources\VhsResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class VhsController extends Controller
{
    /**
     * ===========1================
     * Buat fungsi index yang mengembalikan semua data vhs
     */
    public function index()
    {
        // ambil semua data vhs
        // $vhss = ....

        // return koleksi vhs
        // return ....
        $vhs = Vhs::all();
        return VhsResource::collection($vhss);
    }

    /**
     * ===========2================
     * Buat fungsi store untuk menambahkan data vhs baru
     */
    public function store(Request $request)
    {
        // Request body berisi title, director dan year
        $validator = Validator::make($request->all(), [
            'title'=>'required|string|max:255',
            'director'=>'nullable|string',
            'year'=>'required|integer|min:1990:' . date('Y')
        ]);

        if ($validator->fails()) {
            return response()->json([
                // 'success' => false,
                // 'errors' => ....
                'message'=>'please check your request',
                'errors' => $validator->errors()
            ], 422);
        }

        // Buat data vhs
        // $vhs = ....
        $vhs = Vhs::create($validator->validated());
        // return vhs yang dibuat sebagai resource
        // return ....
        return (new VhsResource($vhs))
            ->additional(['message'=> 'vhs created successfully'])
            ->response()
            ->setStatusCode(201);
    }

    /**
     * ===========3================
     * Buat fungsi show untuk menampilkan satu data vhs berdasarkan ID
     */
    public function show(string $id)
    {
        // Cari data vhs berdasarkan ID
        // $vhs = ....
        $vhs = Vhs::find($id);
        if (!$vhs) {
            return response()->json([
                'success' => false,
                // 'message' => ....
                'message'=>'vhs not found'
            ], 404);
        }
        return new VhsResource($vhs);
        // return vhs sebagai resource
        // return ....
    }

    /**
     * ===========4================
     * Buat fungsi update untuk mengubah data vhs yang ada
     */
    public function update(Request $request, string $id)
    {
        // Request body berisi title, director dan year
        $validator = Validator::make($request->all(), [
            'title'=>'required|string|max:255',
            'director'=>'nullable|string',
            'year'=>'required|integer|min:1990:' . date('Y')
        ]);
        $vhs = Vhs::find($id);
        // Cari data vhs berdasarkan ID
        // $vhs = ....

        if (!$vhs) {
            return response()->json([
                // 'success' => false,
                // 'message' => ....
                'success' => false,
                'message'=>'vhs not found'
            ], 404);
        }


        if ($validator->fails()) {
            return response()->json([
                // 'success' => false,
                // 'errors' => ....
                'message'=>'please check your request',
                'errors' => $validator->errors()
            ], 422);
        }

        // Update data vhs
        // $vhs->....

        // return vhs yang diupdate sebagai resource
        // return ....
    }

    /**
     * ===========5================
     * Buat fungsi destroy untuk menghapus data vhs
     */
    public function destroy(string $id)
    {
        // Cari data vhs berdasarkan ID
        // $vhs = ....
        $vhs = Vhs::find($id);
        if (!$vhs) {
            return response()->json([
                // 'success' => false,
                // 'message' => ....
                'success' => false,
                'message'=>'vhs not found'
            ], 404);
        }
        $vhs->delete();
        // Hapus data vhs
        // $vhs->....
        return response()->json(['message'=>'vhs deleted succsessfully'],200);
        // return message sukses
        // return ....
    }
}
