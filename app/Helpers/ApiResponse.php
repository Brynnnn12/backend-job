<?php

namespace App\Helpers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Http\Resources\Json\ResourceCollection;
use Illuminate\Pagination\LengthAwarePaginator;

class ApiResponse
{
    public static function success($data = null, $message = 'Success', $code = 200): JsonResponse
    {
        $response = [
            'success' => true,
            'message' => $message,
        ];

        // Jika data adalah API Resource (Single atau Collection)
        if ($data instanceof JsonResource || $data instanceof ResourceCollection) {
            // Ubah resource menjadi array response standar Laravel
            // resolve() akan otomatis menangani pagination (meta & links) jika ada
            $resourceData = $data->response()->getData(true);

            // --- CLEAN CODE TRICK ---
            // Hapus bagian 'links' di dalam 'meta' yang berisi HTML aneh (&laquo;)
            // Karena Frontend Next.js biasanya generate UI pagination sendiri
            if (isset($resourceData['meta']['links'])) {
                unset($resourceData['meta']['links']);
            }
            // ------------------------

            // Gabungkan hasil resource ke response kita
            // Jika ada pagination, 'data', 'meta', 'links' akan otomatis masuk
            $response = array_merge($response, $resourceData);
        }
        // Jika data adalah Paginator murni (tanpa Resource)
        elseif ($data instanceof LengthAwarePaginator) {
            $response['data'] = $data->items();
            $response['meta'] = [
                'current_page' => $data->currentPage(),
                'per_page' => $data->perPage(),
                'total' => $data->total(),
                'last_page' => $data->lastPage(),
                'from' => $data->firstItem(),
                'to' => $data->lastItem(),
            ];
            // Kita tidak menyertakan 'links' HTML di sini
        }
        // Jika data biasa (Array/Object)
        else {
            $response['data'] = $data;
        }

        return response()->json($response, $code);
    }

    public static function error($message, $code = 400, $errors = null): JsonResponse
    {
        $response = [
            'success' => false,
            'message' => $message,
        ];

        if ($errors) {
            $response['errors'] = $errors;
        }

        return response()->json($response, $code);
    }
}
