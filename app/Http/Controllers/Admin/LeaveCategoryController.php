<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LeaveCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class LeaveCategoryController extends Controller
{
    public function index(): View
    {
        return view('admin.categories.index', ['categories' => LeaveCategory::withCount('leaveRequests')->orderBy('name')->get()]);
    }

    public function create(): View
    {
        return view('admin.categories.create');
    }

    public function store(Request $request): RedirectResponse
    {
        LeaveCategory::create($this->validated($request));

        return redirect()->route('admin.categories.index')->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function edit(LeaveCategory $category): View
    {
        return view('admin.categories.edit', ['category' => $category]);
    }

    public function update(Request $request, LeaveCategory $category): RedirectResponse
    {
        $category->update($this->validated($request, $category));

        return redirect()->route('admin.categories.index')->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(LeaveCategory $category): RedirectResponse
    {
        abort_if($category->leaveRequests()->exists(), 409, 'Kategori yang sudah digunakan tidak dapat dihapus.');
        $category->delete();

        return back()->with('success', 'Kategori berhasil dihapus.');
    }

    private function validated(Request $request, ?LeaveCategory $category = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('leave_categories')->ignore($category)],
            'description' => ['nullable', 'string', 'max:2000'],
            'requires_attachment' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $data['requires_attachment'] = $request->boolean('requires_attachment');
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}
