<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Supplier\StoreSupplierRequest;
use App\Http\Requests\Supplier\UpdateSupplierRequest;
use App\Http\Resources\SupplierResource;
use App\Services\SupplierService;
use Illuminate\Http\JsonResponse;

class SupplierController extends Controller
{
    public function __construct(
        protected SupplierService $supplierService
    ) {}

    public function index()
    {
        return SupplierResource::collection(
            $this->supplierService->getAll()
        );
    }

    public function store(StoreSupplierRequest $request): JsonResponse
    {
        $supplier = $this->supplierService->create(
            $request->validated()
        );

        return response()->json([
            'success' => true,
            'message' => 'Supplier created successfully.',
            'data'    => new SupplierResource($supplier),
        ], 201);
    }

    public function show(int $id)
    {
        return new SupplierResource(
            $this->supplierService->findById($id)
        );
    }

    public function update(UpdateSupplierRequest $request, int $id): JsonResponse
    {
        $supplier = $this->supplierService->update(
            $id,
            $request->validated()
        );

        return response()->json([
            'success' => true,
            'message' => 'Supplier updated successfully.',
            'data'    => new SupplierResource($supplier),
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $this->supplierService->delete($id);

        return response()->json([
            'success' => true,
            'message' => 'Supplier deleted successfully.',
        ]);
    }
}