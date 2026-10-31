<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreItemRequest;
use App\Models\Category;
use App\Models\Item;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\UpdateItemRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use App\Models\BorrowRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ItemController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'category' => ['nullable', 'integer', 'exists:categories,id'],
        ]);

        $search = trim($filters['search'] ?? '');
        $categoryId = $filters['category'] ?? null;

        $categories = Category::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        $items = Item::query()
            ->with(['category', 'owner', 'images'])
            ->where('status', 'published')
            ->whereNull('hidden_at')
            ->whereHas('owner', function ($query) {
                $query->where('status', 'active');
            })
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', '%' . $search . '%')
                        ->orWhere('description', 'like', '%' . $search . '%');
                });
            })
            ->when($categoryId, function ($query) use ($categoryId) {
                $query->where('category_id', $categoryId);
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('items.index', compact('items', 'categories'));
    }

    public function create(): View
    {
        $categories = Category::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('items.create', compact('categories'));
    }

    public function store(StoreItemRequest $request): RedirectResponse
    {
        $data = $request->validated();

        // الصورة تُحفظ منفصلة عن بيانات جدول الأدوات.
        unset($data['image']);

        $data['status'] = 'published';
        $imagePath = null;

        try {
            if ($request->hasFile('image')) {
                $imagePath = $request->file('image')
                    ->store('items', 'public');

                if ($imagePath === false) {
                    throw new \RuntimeException('تعذر حفظ الصورة.');
                }
            }

            DB::transaction(function () use ($request, $data, $imagePath) {
                $item = $request->user()->items()->create($data);

                if ($imagePath !== null) {
                    $item->images()->create([
                        'path' => $imagePath,
                        'sort_order' => 0,
                    ]);
                }
            });
        } catch (\Throwable $exception) {
            // إذا فشل حفظ البيانات، نحذف الملف الذي رُفع.
            if (is_string($imagePath)) {
                Storage::disk('public')->delete($imagePath);
            }

            throw $exception;
        }

        return redirect()
            ->route('items.index')
            ->with('success', 'تمت إضافة الأداة بنجاح.');
    }

    public function show(Item $item): View
    {
        abort_if(
            $item->status !== 'published' || $item->hidden_at !== null,
            404
        );

        $item->load(['category', 'owner', 'images']);
        abort_if($item->owner->status !== 'active', 404);
        $item->loadAvg('reviews', 'rating');
        $item->loadCount('reviews');

        $reviews = $item->reviews()
            ->with('borrowRequest.borrower')
            ->orderByDesc('reviews.created_at')
            ->paginate(5, ['reviews.*'], 'reviews_page');

        return view('items.show', compact('item', 'reviews'));
    }

    public function mine(Request $request): View
    {
        $items = $request->user()
            ->items()
            ->with(['category', 'images'])
            ->latest()
            ->paginate(12);

        return view('items.mine', compact('items'));
    }

    public function edit(Item $item): View
    {
        Gate::authorize('update', $item);
        $item->load('images');
        $categories = Category::query()
            ->where(function ($query) use ($item) {
                $query->where('is_active', true)
                    ->orWhere('id', $item->category_id);
            })
            ->orderBy('name')
            ->get();

        return view('items.edit', compact('item', 'categories'));
    }

    public function update(
        UpdateItemRequest $request,
        Item $item
    ): RedirectResponse {
        $data = $request->validated();
        unset($data['image']);

        $newImagePath = null;
        $oldImagePath = null;

        try {
            if ($request->hasFile('image')) {
                $newImagePath = $request->file('image')
                    ->store('items', 'public');

                if ($newImagePath === false) {
                    throw new \RuntimeException('تعذر حفظ الصورة الجديدة.');
                }
            }

            DB::transaction(function () use (
                $item,
                $data,
                $newImagePath,
                &$oldImagePath
            ) {
                $lockedItem = Item::query()
                    ->whereKey($item->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $lockedItem->update($data);

                if (is_string($newImagePath)) {
                    $cover = $lockedItem->images()
                        ->where('sort_order', 0)
                        ->first();

                    $oldImagePath = $cover?->path;

                    $lockedItem->images()->updateOrCreate(
                        ['sort_order' => 0],
                        ['path' => $newImagePath]
                    );
                }
            });
        } catch (\Throwable $exception) {
            // إذا فشل التحديث، نحذف الصورة الجديدة ونحتفظ بالقديمة.
            if (is_string($newImagePath)) {
                Storage::disk('public')->delete($newImagePath);
            }

            throw $exception;
        }

        // نحذف الملف القديم فقط بعد نجاح تحديث قاعدة البيانات.
        if ($oldImagePath !== null) {
            try {
                if (! Storage::disk('public')->delete($oldImagePath)) {
                    report(new \RuntimeException(
                        'تعذر حذف ملف صورة الغلاف السابقة للأداة رقم ' . $item->id
                    ));
                }
            } catch (\Throwable $exception) {
                report($exception);
            }
        }

        return redirect()
            ->route('items.mine')
            ->with('success', 'تم تحديث الأداة بنجاح.');
    }

    public function changeStatus(
        Request $request,
        Item $item
    ): RedirectResponse {
        Gate::authorize('update', $item);

        $data = $request->validate([
            'status' => [
                'required',
                Rule::in(['published', 'paused', 'archived']),
            ],
        ], [
            'status.required' => 'حددي حالة الأداة.',
            'status.in' => 'حالة الأداة غير صحيحة.',
        ]);

        DB::transaction(function () use ($item, $data) {
            $lockedItem = Item::query()
                ->whereKey($item->id)
                ->lockForUpdate()
                ->firstOrFail();

            Gate::authorize('update', $lockedItem);

            if ($data['status'] === 'archived') {
                $hasOpenRequests = BorrowRequest::query()
                    ->where('item_id', $lockedItem->id)
                    ->whereIn('status', ['pending', 'approved', 'active'])
                    ->exists();

                if ($hasOpenRequests) {
                    throw ValidationException::withMessages([
                        'status' => 'لا يمكن الأرشفة مع وجود طلبات مفتوحة. '
                            . 'عالجي الطلبات وانتظري إرجاع الأداة، '
                            . 'أو أوقفيها مؤقتاً لمنع الطلبات الجديدة.',
                    ]);
                }
            }

            $lockedItem->status = $data['status'];
            $lockedItem->save();
        });

        return redirect()
            ->route('items.mine')
            ->with('success', 'تم تحديث حالة الأداة.');
    }
}
