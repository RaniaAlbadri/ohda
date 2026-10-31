<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminAction;
use App\Models\Item;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ItemController extends Controller
{
    public function index(): View
    {
        $items = Item::query()
            ->with(['owner', 'category'])
            ->latest()
            ->paginate(10);

        $recentActions = AdminAction::query()
        ->whereNotNull('item_id')
        ->with(['admin', 'item'])
        ->latest('id')
        ->limit(10)
        ->get();

        return view(
            'admin.items.index',
            compact('items', 'recentActions')
        );
    }

    public function visibility(
        Request $request,
        Item $item
    ): RedirectResponse {
        $data = $request->validate([
            'action' => ['required', Rule::in(['hide', 'restore'])],
            'reason' => ['required', 'string', 'max:1000'],
        ], [
            'action.required' => 'حددي الإجراء.',
            'action.in' => 'الإجراء غير صحيح.',
            'reason.required' => 'اكتبي سبب الإجراء.',
            'reason.string' => 'السبب يجب أن يكون نصاً.',
            'reason.max' => 'السبب يجب ألا يتجاوز 1000 حرف.',
        ]);

        $changed = DB::transaction(function () use ($request, $item, $data) {
            $lockedItem = Item::query()
                ->whereKey($item->id)
                ->lockForUpdate()
                ->firstOrFail();

            $shouldHide = $data['action'] === 'hide';
            $isHidden = $lockedItem->hidden_at !== null;

            if ($shouldHide === $isHidden) {
                return false;
            }

            $lockedItem->hidden_at = $shouldHide ? now() : null;
            $lockedItem->save();

            AdminAction::create([
                'admin_id' => $request->user()->id,
                'item_id' => $lockedItem->id,
                'action' => $data['action'],
                'reason' => $data['reason'],
            ]);

            return true;
        });

        return redirect()
            ->route('admin.items.index')
            ->with(
                'success',
                $changed
                    ? 'تم تنفيذ الإجراء وتسجيل سببه.'
                    : 'الأداة بهذه الحالة بالفعل؛ لم يحصل تغيير جديد.'
            );
    }
}
