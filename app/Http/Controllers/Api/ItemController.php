<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Item;
use Illuminate\Http\JsonResponse;
use Exception;

class ItemController extends BaseController
{
    protected $svc;

    // Inject ItemService tetap dipertahankan
    public function __construct(\App\Services\ItemService $svc)
    {
        $this->svc = $svc;
    }

    public function index(Request $request): JsonResponse
    {
        // Mengambil query dasar item beserta data relasi kategorinya
        $query = Item::with('category');

        // Cek jika parameter category_id dikirimkan di URL Postman dan tidak kosong
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Mengembalikan response sukses bawaan BaseController proyekmu
        return $this->success($query->get(), 'Berhasil menarik semua data Item');
    }

    public function store(Request $req): JsonResponse
    {
        dd($req->all());
        // FIX: Mengubah $req->validated() menjadi $req->all() agar tidak error
        $item = $this->svc->create($req->all());
        
        // Menggunakan $this->success(data, message, HTTP_STATUS_CODE)
        return $this->success($item, 'Item berhasil dibuat', 201);
    }

    public function show($id): JsonResponse
    {
        try {
            $item = $this->svc->find($id);
            return $this->success($item, 'Berhasil menarik satu data Item');
        } catch (Exception $e) {
            // Menggunakan $this->error(message, HTTP_STATUS_CODE) jika ID tidak ketemu
            return $this->error($e->getMessage(), 404);
        }
    }

    public function update(\App\Http\Requests\UpdateItemRequest $req, $id): JsonResponse
    {
        try {
            $item = $this->svc->update($id, $req->validated());
            return $this->success($item, 'Item berhasil diperbarui');
        } catch (Exception $e) {
            return $this->error($e->getMessage(), 404);
        }
    }

    public function destroy($id): JsonResponse
    {
        try {
            $this->svc->delete($id);
            return $this->success(null, 'Item berhasil dihapus');
        } catch (Exception $e) {
            return $this->error($e->getMessage(), 404);
        }
    }
}