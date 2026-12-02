<?php

namespace App\Controllers;

use App\Models\EventCategoryModel;
use App\Services\ActivityLogService;

class CategoryController extends BaseController
{
    public function index()
    {
        $categories = (new EventCategoryModel())
            ->select('event_categories.*, (SELECT COUNT(*) FROM events e WHERE e.category_id = event_categories.id AND e.deleted_at IS NULL) AS event_count', false)
            ->orderBy('event_categories.id', 'ASC')
            ->findAll();

        return view('admin/categories/index', [
            'title'      => 'Kategori Acara — TIKETIN',
            'categories' => $categories,
        ]);
    }

    public function store()
    {
        if (!$this->validate(['category_name' => 'required|min_length[3]|max_length[100]|is_unique[event_categories.category_name]'])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        (new EventCategoryModel())->insert([
            'category_name' => trim((string) $this->request->getPost('category_name')),
            'description'   => trim((string) $this->request->getPost('description')),
        ]);

        (new ActivityLogService())->log((int) session()->get('user_id'), 'category.create', 'Menambah kategori acara: ' . $this->request->getPost('category_name'));

        return redirect()->to('/admin/categories')->with('success', 'Kategori acara berhasil ditambahkan');
    }

    public function update(int $id)
    {
        $model = new EventCategoryModel();
        if (!$model->find($id)) {
            return redirect()->to('/admin/categories')->with('error', 'Kategori tidak ditemukan');
        }

        $model->update($id, [
            'category_name' => trim((string) $this->request->getPost('category_name')),
            'description'   => trim((string) $this->request->getPost('description')),
        ]);

        return redirect()->to('/admin/categories')->with('success', 'Kategori berhasil diperbarui');
    }

    public function delete(int $id)
    {
        (new EventCategoryModel())->delete($id);
        return redirect()->to('/admin/categories')->with('success', 'Kategori acara berhasil dihapus');
    }
}
