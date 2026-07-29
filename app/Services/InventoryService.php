<?php
    namespace App\Services;


use App\Models\Inventories;
use App\Repositories\InventoryRepository;
use App\Helpers\CodeGenerator;
use App\Services\BarcodeService;
use Illuminate\Support\Facades\DB;

class InventoryService
{
    protected InventoryRepository $inventoryRepository;

    public function __construct(
        InventoryRepository $inventoryRepository
    
    ){
        $this->inventoryRepository = $inventoryRepository;
    }


public function create(array $data): Inventories
{
    $data['inventory_code'] = CodeGenerator::inventory();

    $data['barcode'] = BarcodeService::generate();

    return DB::transaction(function () use ($data){

        return $this->inventoryRepository->create($data);

    });

    }
}