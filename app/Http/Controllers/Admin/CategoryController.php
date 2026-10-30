<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        $categories = Category::query()
            ->withCount('items')
            ->orderBy('name')
            ->paginate(10);

        return view('admin.categories.index', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('categories', 'name'),
            ],
            'description' => ['nullable', 'string', 'max:1000'],
        ], $this->messages());

        // معرّف ثابت وفريد، بدون الحاجة لإدخاله يدوياً.
        $data['slug'] = (string) Str::uuid();
        $data['is_active'] = true;

        Category::create($data);

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'تمت إضافة التصنيف بنجاح.');
    }

    public function edit(Category $category): View
    {
        return view('admin.categories.edit', compact('category'));
    }

    public function update(
        Request $request,
        Category $category
    ): RedirectResponse {
        $data = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('categories', 'name')->ignore($category),
            ],
            'description' => ['nullable', 'string', 'max:1000'],
            'is_active' => ['required', 'boolean'],
        ], $this->messages());

        $category->update($data);

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'تم تحديث التصنيف بنجاح.');
    }

    private function messages(): array
    {
        return [
            'name.required' => 'اكتبي اسم التصنيف.',
            'name.string' => 'اسم التصنيف يجب أن يكون نصاً.',
            'name.max' => 'اسم التصنيف يجب ألا يتجاوز 100 حرف.',
            'name.unique' => 'يوجد تصنيف بهذا الاسم بالفعل.',
            'description.string' => 'الوصف يجب أن يكون نصاً.',
            'description.max' => 'الوصف يجب ألا يتجاوز 1000 حرف.',
            'is_active.required' => 'حددي حالة التصنيف.',
            'is_active.boolean' => 'حالة التصنيف غير صحيحة.',
        ];
    }
}
