<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Request\Inventory\StoreInventoryRequest;
use App\Http\Requests\Inventory\UpdateInventoryRequest;
use App\Http\Resources\InventoryResource;
use App\Services\InventoryService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    use ApiResponse;

    public function __construct(
        protected InventoryService $inventoryService
    ) {}

    public function index(Request $request)
    {
        $perPage = $request->integer('per_page', 10);

        $inventories = $this->inventoryService->getAll($perPage);

        return InventoryResource::collection($inventories);
    }

    public function store(StoreInventoryRequest $request): JsonResponse
    {
        $inventory = $this->inventoryService->create(
            $request->validated()
        );

        return $this->success(
            new InventoryResource($inventory),
            'Inventory created successfully.',
            201
        );
    }

    public function show(int $id)
    {
        $inventory = $this->inventoryService->findById($id);

        return $this->success(
            new InventoryResource($inventory),
            'Inventory detail.'
        );
    }

    public function update(
        UpdateInventoryRequest $request,
        int $id
    ): JsonResponse {

        $inventory = $this->inventoryService->update(
            $id,
            $request->validated()
        );

        return $this->success(
            new InventoryResource($inventory),
            'Inventory updated successfully.'
        );
    }

    public function destroy(int $id): JsonResponse
    {
        $this->inventoryService->delete($id);

        return $this->success(
            null,
            'Inventory deleted successfully.'
        );
    }
}