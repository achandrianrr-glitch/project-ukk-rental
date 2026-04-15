<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Guarantee;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class GuaranteeController extends Controller
{
    public function index(Request $request): Response
    {
        $guarantees = Guarantee::query()
            ->with([
                'rental:id,rental_code,user_id,status',
                'rental.user:id,name,email',
            ])
            ->when($request->filled('type'), fn($q) => $q->where('type', $request->type))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return Inertia::render('Admin/Guarantees/Index', [
            'guarantees' => $guarantees,
            'filters' => $request->only(['type']),
        ]);
    }

    public function update(Request $request, Guarantee $guarantee)
    {
        $data = $request->validate([
            'is_returned' => ['required', 'boolean'],
            'notes' => ['nullable', 'string'],
        ]);

        $guarantee->update([
            'is_returned' => $data['is_returned'],
            'returned_at' => $data['is_returned'] ? now() : null,
            'returned_by' => $data['is_returned'] ? $request->user()->id : null,
            'notes' => $data['notes'] ?? $guarantee->notes,
        ]);

        return back()->with('success', 'Status jaminan berhasil diperbarui.');
    }
}
