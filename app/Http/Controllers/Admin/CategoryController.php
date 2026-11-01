<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CategoryController extends Controller
{
    public function index(Request $request): View
    {
        $data = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
        ]);

        $search = trim($data['search'] ?? '');

        $categories = Category::query()
            ->withCount('items')
            ->when($search !== '', function ($query) use ($search) {
                $query->where('name', 'like', '%' . $search . '%');
            })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.categories.index', compact('categories', 'search'));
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

    public function destroy(Category $category): RedirectResponse
    {
        DB::transaction(function () use ($category) {
            $lockedCategory = Category::query()
                ->whereKey($category->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedCategory->items()->exists()) {
                throw ValidationException::withMessages([
                    'delete' => 'لا يمكن حذف تصنيف مرتبط بأدوات. يمكنك إيقافه من صفحة التعديل.',
                ]);
            }

            $lockedCategory->delete();
        });

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'تم حذف التصنيف بنجاح.');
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

    public function destroyAllUnused(): RedirectResponse
    {
        $deletedCount = DB::transaction(function () {
            $categories = Category::query()
                ->whereDoesntHave('items')
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            $count = 0;

            foreach ($categories as $category) {
                // إعادة التحقق قبل الحذف.
                if ($category->items()->exists()) {
                    continue;
                }

                $category->delete();
                $count++;
            }

            return $count;
        });

        return redirect()
            ->route('admin.categories.index')
            ->with(
                'success',
                $deletedCount > 0
                    ? "تم حذف {$deletedCount} تصنيف غير مرتبط بأدوات."
                    : 'لا توجد تصنيفات غير مرتبطة بأدوات لحذفها.'
            );
    }
}
