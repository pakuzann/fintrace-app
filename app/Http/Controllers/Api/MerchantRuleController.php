<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\MerchantRule;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MerchantRuleController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $rules = MerchantRule::with('category')
            ->where('user_id', $request->user()->id)
            ->latest()
            ->get();

        return response()->json([
            'data' => $rules,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $userId = $request->user()->id;

        $validated = $request->validate([
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'merchant_pattern' => ['required', 'string', 'max:150'],
            'match_type' => ['nullable', Rule::in(['contains', 'exact', 'regex'])],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $categoryAllowed = Category::where('id', $validated['category_id'])
            ->where(function ($q) use ($userId) {
                $q->whereNull('user_id')->orWhere('user_id', $userId);
            })
            ->exists();

        if (! $categoryAllowed) {
            return response()->json([
                'message' => 'Kategori tidak valid atau bukan milikmu.',
            ], 422);
        }

        $matchType = $validated['match_type'] ?? 'contains';
        if ($matchType === 'regex' && ! $this->isValidRegex($validated['merchant_pattern'])) {
            return response()->json([
                'message' => 'Pola regex tidak valid.',
            ], 422);
        }

        $rule = MerchantRule::create([
            'user_id' => $userId,
            'category_id' => $validated['category_id'],
            'merchant_pattern' => $validated['merchant_pattern'],
            'match_type' => $validated['match_type'] ?? 'contains',
            'is_active' => $validated['is_active'] ?? true,
        ]);

        return response()->json([
            'message' => 'Aturan merchant berhasil ditambahkan.',
            'data' => $rule->load('category'),
        ], 201);
    }

    public function update(Request $request, MerchantRule $merchantRule): JsonResponse
    {
        $userId = $request->user()->id;

        if ($merchantRule->user_id !== $userId) {
            return response()->json([
                'message' => 'Kamu tidak punya akses ke aturan merchant ini.',
            ], 403);
        }

        $validated = $request->validate([
            'category_id' => ['sometimes', 'required', 'integer', 'exists:categories,id'],
            'merchant_pattern' => ['sometimes', 'required', 'string', 'max:150'],
            'match_type' => ['sometimes', 'required', Rule::in(['contains', 'exact', 'regex'])],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        if (isset($validated['category_id'])) {
            $categoryAllowed = Category::where('id', $validated['category_id'])
                ->where(function ($q) use ($userId) {
                    $q->whereNull('user_id')->orWhere('user_id', $userId);
                })
                ->exists();

            if (! $categoryAllowed) {
                return response()->json([
                    'message' => 'Kategori tidak valid atau bukan milikmu.',
                ], 422);
            }
        }

        $effectiveMatchType = $validated['match_type'] ?? $merchantRule->match_type;
        $effectivePattern = $validated['merchant_pattern'] ?? $merchantRule->merchant_pattern;
        if ($effectiveMatchType === 'regex' && ! $this->isValidRegex($effectivePattern)) {
            return response()->json([
                'message' => 'Pola regex tidak valid.',
            ], 422);
        }

        $merchantRule->update($validated);

        return response()->json([
            'message' => 'Aturan merchant berhasil diperbarui.',
            'data' => $merchantRule->fresh()->load('category'),
        ]);
    }

    public function destroy(Request $request, MerchantRule $merchantRule): JsonResponse
    {
        if ($merchantRule->user_id !== $request->user()->id) {
            return response()->json([
                'message' => 'Kamu tidak punya akses ke aturan merchant ini.',
            ], 403);
        }

        $merchantRule->delete();

        return response()->json([
            'message' => 'Aturan merchant berhasil dihapus.',
        ]);

        
    }
    private function isValidRegex(string $pattern): bool
    {
        return @preg_match('~' . str_replace('~', '\~', $pattern) . '~i', '') !== false;
    }
}