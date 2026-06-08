<?php

namespace App\Http\Controllers\Api;

// 1. WAJIB: Hubungkan ke BaseController yang baru dibuat
use App\Http\Controllers\Api\BaseController; 
use App\Http\Requests\StoreItemRequest;
use App\Http\Requests\UpdateItemRequest;
use App\Services\ItemService;
use Illuminate\Http\JsonResponse;
use Exception;

// 2. WAJIB: Ubah extend dari Controller menjadi BaseController
class ItemController extends BaseController
{
    protected ItemService $svc;

    // Inject ItemService tetap dipertahankan
    public function __construct(ItemService $svc)
    {
        $this->svc = $svc;
    }

    public function index(): JsonResponse
    {
        // Menggunakan $this->success(data, message)
        return $this->success($this->svc->all(), 'Berhasil menarik semua data Item');
    }

    public function store(StoreItemRequest $req): JsonResponse
    {
        $item = $this->svc->create($req->validated());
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

    public function update(UpdateItemRequest $req, $id): JsonResponse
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