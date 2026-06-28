<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\BaseController; // Import BaseController
use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Services\CategoryService;
use Exception;

class CategoryController extends BaseController // Ganti extend ke BaseController
{
    protected $svc;

    public function __construct(CategoryService $svc)
    {
        $this->svc = $svc;
    }
    public function index()
    {
        return $this->success($this->svc->all(), 'Categories retrieved successfully');
    }
    public function store(StoreCategoryRequest $req)
    {
        $cat = $this->svc->create($req->validated());
        return $this->success($cat, "Kategori dibuat", 201);
    }
    public function show($id)
    {
        try {
            $cat = $this->svc->find($id);
            return $this->success($cat, "Kategori ditemukan");
        } catch (Exception $e) {
            return $this->error("Kategori tidak ditemukan atau " . $e->getMessage(), 404);
        }
    }

    public function update(UpdateCategoryRequest $req, $id)
    {
        $cat = $this->svc->update($id, $req->validated());
        return $this->success($cat, "Kategori diperbarui");
    }
    public function destroy($id)
    {
        $this->svc->delete($id);
        // Status code diubah ke 200 agar body JSON muncul di Postman
        return $this->success(null, "Kategori dihapus", 200);
    }
}


