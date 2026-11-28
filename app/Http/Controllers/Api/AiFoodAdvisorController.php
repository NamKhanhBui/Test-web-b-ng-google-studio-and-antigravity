<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\GeminiFoodAdvisorService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use RuntimeException;

class AiFoodAdvisorController extends Controller
{
    public function __invoke(Request $request, GeminiFoodAdvisorService $advisor): JsonResponse
    {
        $validated = $request->validate([
            'message' => ['required', 'string', 'min:2', 'max:500'],
            'history' => ['nullable', 'array', 'max:10'],
            'history.*.role' => ['required_with:history', 'string', 'in:user,model'],
            'history.*.text' => ['required_with:history', 'string', 'max:800'],
        ], [
            'message.required' => 'Vui lòng nhập nội dung bạn muốn AI tư vấn.',
            'message.min' => 'Câu hỏi hơi ngắn, bạn nhập thêm chút thông tin nhé.',
            'message.max' => 'Câu hỏi tối đa 500 ký tự.',
        ]);

        try {
            $result = $advisor->advise(
                $validated['message'],
                $validated['history'] ?? []
            );

            return response()->json([
                'success' => true,
                'reply' => $result['reply'],
                'recommended_foods' => $result['recommended_foods'],
            ]);
        } catch (RuntimeException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 503);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Có lỗi xảy ra khi kết nối Trợ lý AI. Vui lòng thử lại sau.',
            ], 500);
        }
    }
}
