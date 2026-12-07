<?php

use App\Http\Controllers\Api\Master\{
    AddressTypeController,
    CityController,
    ColorTypeController,
    CompanyTypeController,
    CoolingMethodController,
    CostCenterController,
    CountryController,
    CustomerAddressController,
    CustomerController,
    CustomerGroupController,
    DriverController,
    MachineInjectionController,
    MachinePressingController,
    MachineStatusController,
    MoldInjectionController,
    MoldMakingController,
    MoldPressingController,
    MoldStatusController,
    PackagingController,
    ProductAppearanceController,
    ProductEquivalentController,
    StateController,
    SteelTypeController,
    UOMController,
    ProductBrandController,
    ProductController,
    ProductDesignController,
    ProductDictionaryController,
    ProductGroupController,
    ProductItemController,
    ProductLicenseTypeController,
    ProductSeriesController,
    ProductTypeController,
    ProductVariantController,
    RetailTypeController,
    SupplierController,
    VehicleController,
    WarehouseController,
    WarehouseGroupController,
    WorkcenterController,
};
use Illuminate\Support\Facades\Route;

// Address Type
Route::prefix('address-types')->group(function () {
    Route::get('/', [AddressTypeController::class, 'index']);
    Route::get('check', [AddressTypeController::class, 'check']);
    Route::get('{id}', [AddressTypeController::class, 'show']);
    Route::post('/', [AddressTypeController::class, 'store']);
    Route::put('{id}', [AddressTypeController::class, 'update']);
});

Route::prefix('cities')->group(function () {
    Route::get('/', [CityController::class, 'index']);
    Route::get('check', [CityController::class, 'check']);
    Route::get('{id}', [CityController::class, 'show']);
    Route::post('/', [CityController::class, 'store']);
    Route::put('{id}', [CityController::class, 'update']);
});

Route::prefix('color-types')->group(function () {
    Route::get('/', [ColorTypeController::class, 'index']);
    Route::get('check', [ColorTypeController::class, 'check']);
    Route::get('{id}', [ColorTypeController::class, 'show']);
    Route::post('/', [ColorTypeController::class, 'store']);
    Route::put('{id}', [ColorTypeController::class, 'update']);
    Route::delete('{id}', [ColorTypeController::class, 'delete']);
});

// Company Type
Route::prefix('company-types')->group(function () {
    Route::get('/', [CompanyTypeController::class, 'index']);
    Route::get('check', [CompanyTypeController::class, 'check']);
    Route::get('{id}', [CompanyTypeController::class, 'show']);
    Route::post('/', [CompanyTypeController::class, 'store']);
    Route::put('{id}', [CompanyTypeController::class, 'update']);
});

// Cooling Method
Route::prefix('cooling-methods')->group(function () {
    Route::get('/', [CoolingMethodController::class, 'index']);
    Route::get('check', [CoolingMethodController::class, 'check']);
    Route::get('{id}', [CoolingMethodController::class, 'show']);
    Route::post('/', [CoolingMethodController::class, 'store']);
    Route::put('{id}', [CoolingMethodController::class, 'update']);
});

Route::prefix('cost-centers')->group(function () {
    Route::get('/', [CostCenterController::class, 'index']);
    Route::get('check', [CostCenterController::class, 'check']);
    Route::get('{id}', [CostCenterController::class, 'show']);
    Route::post('/', [CostCenterController::class, 'store']);
    Route::put('{id}', [CostCenterController::class, 'update']);
});

// Country
Route::prefix('countries')->group(function () {
    Route::get('/', [CountryController::class, 'index']);
    Route::get('check', [CountryController::class, 'check']);
    Route::get('{id}', [CountryController::class, 'show']);
    Route::post('/', [CountryController::class, 'store']);
    Route::put('{id}', [CountryController::class, 'update']);
});

Route::prefix('customers')->group(function () {
    Route::get('/', [CustomerController::class, 'index']);
    Route::get('check', [CustomerController::class, 'check']);
    Route::get('{id}', [CustomerController::class, 'show']);
    Route::get('{customerIDs}/addresses', [CustomerController::class, 'findWithAddresses']);
    Route::post('/', [CustomerController::class, 'store']);
    Route::put('{id}', [CustomerController::class, 'update']);
});

Route::prefix('customer-addresses')->group(function () {
    Route::get('/', [CustomerAddressController::class, 'index']);
    Route::get('{id}', [CustomerAddressController::class, 'show']);
    Route::post('/', [CustomerAddressController::class, 'store']);
    Route::put('{id}', [CustomerAddressController::class, 'update']);
    Route::delete('{id}', [CustomerAddressController::class, 'delete']);
});

Route::prefix('customer-groups')->group(function () {
    Route::get('/', [CustomerGroupController::class, 'index']);
    Route::get('check', [CustomerGroupController::class, 'check']);
    Route::get('{id}', [CustomerGroupController::class, 'show']);
    Route::post('/', [CustomerGroupController::class, 'store']);
    Route::put('{id}', [CustomerGroupController::class, 'update']);
});

Route::prefix('drivers')->group(function () {
    Route::get('/', [DriverController::class, 'index']);
    Route::get('check', [DriverController::class, 'check']);
    Route::get('{id}', [DriverController::class, 'show']);
    Route::post('/', [DriverController::class, 'store']);
    Route::put('{id}', [DriverController::class, 'update']);
});

Route::prefix('machine-injections')->group(function () {
    Route::get('/', [MachineInjectionController::class, 'index']);
    Route::get('check', [MachineInjectionController::class, 'check']);
    Route::get('{id}', [MachineInjectionController::class, 'show']);
    Route::post('/', [MachineInjectionController::class, 'store']);
    Route::put('{id}', [MachineInjectionController::class, 'update']);
});

Route::prefix('machine-pressings')->group(function () {
    Route::get('/', [MachinePressingController::class, 'index']);
    Route::get('check', [MachinePressingController::class, 'check']);
    Route::get('{id}', [MachinePressingController::class, 'show']);
    Route::get('{id}/last-activity', [MachinePressingController::class, 'showLastActivity']);
    Route::post('/', [MachinePressingController::class, 'store']);
    Route::put('{id}', [MachinePressingController::class, 'update']);
});

Route::prefix('machine-statuses')->group(function () {
    Route::get('/', [MachineStatusController::class, 'index']);
    Route::get('check', [MachineStatusController::class, 'check']);
    Route::get('{id}', [MachineStatusController::class, 'show']);
    Route::post('/', [MachineStatusController::class, 'store']);
    Route::put('{id}', [MachineStatusController::class, 'update']);
});

Route::prefix('mold-injections')->group(function () {
    Route::get('/', [MoldInjectionController::class, 'index']);
    // Route::get('check', [MoldInjectionController::class, 'check']);
    Route::get('{id}', [MoldInjectionController::class, 'show']);
    Route::post('/', [MoldInjectionController::class, 'store']);
    // Route::put('{id}', [MoldInjectionController::class, 'update']);
});

Route::prefix('mold-makings')->group(function () {
    Route::get('/', [MoldMakingController::class, 'index']);
    Route::get('{id}', [MoldMakingController::class, 'show']);
    Route::post('/', [MoldMakingController::class, 'store']);
    Route::put('{id}', [MoldMakingController::class, 'update']);
});

Route::prefix('mold-pressings')->group(function () {
    Route::get('/', [MoldPressingController::class, 'index']);
    Route::get('check', [MoldPressingController::class, 'check']);
    Route::get('{id}', [MoldPressingController::class, 'show']);
    Route::post('/', [MoldPressingController::class, 'store']);
    Route::put('{id}', [MoldPressingController::class, 'update']);
});

Route::prefix('mold-statuses')->group(function () {
    Route::get('/', [MoldStatusController::class, 'index']);
    Route::get('{id}', [MoldStatusController::class, 'show']);
    Route::post('/', [MoldStatusController::class, 'store']);
    Route::put('{id}', [MoldStatusController::class, 'update']);
});

Route::prefix('packagings')->group(function () {
    Route::get('/', [PackagingController::class, 'index']);
    Route::get('check', [PackagingController::class, 'check']);
    Route::get('{id}', [PackagingController::class, 'show']);
    Route::post('/', [PackagingController::class, 'store']);
    Route::put('{id}', [PackagingController::class, 'update']);
});

Route::prefix('products')->group(function () {
    Route::get('/', [ProductController::class, 'index']);
    // Route::get('{id}', [ProductController::class, 'show']);
    // Route::post('/', [ProductController::class, 'store']);
    // Route::put('{id}', [ProductController::class, 'update']);
    // Route::delete('{id}', [ProductController::class, 'delete']);
});

Route::prefix('product-appearances')->group(function () {
    Route::get('/', [ProductAppearanceController::class, 'index']);
    Route::get('{id}', [ProductAppearanceController::class, 'show']);
    Route::post('/', [ProductAppearanceController::class, 'store']);
    Route::put('{id}', [ProductAppearanceController::class, 'update']);
});

Route::prefix('product-brands')->group(function () {
    Route::get('/', [ProductBrandController::class, 'index']);
    Route::get('check', [ProductBrandController::class, 'check']);
    Route::get('{id}', [ProductBrandController::class, 'show']);
    Route::post('/', [ProductBrandController::class, 'store']);
    Route::put('{id}', [ProductBrandController::class, 'update']);
});

Route::prefix('product-designs')->group(function () {
    Route::get('/', [ProductDesignController::class, 'index']);
    Route::get('check', [ProductDesignController::class, 'check']);
    Route::get('{id}', [ProductDesignController::class, 'show']);
    Route::post('/', [ProductDesignController::class, 'store']);
    Route::put('{id}', [ProductDesignController::class, 'update']);
    Route::delete('{id}', [ProductDesignController::class, 'delete']);
});

Route::prefix('product-dictionaries')->group(function () {
    Route::get('/', [ProductDictionaryController::class, 'index']);
    // Route::get('check', [ProductDictionaryController::class, 'check']);
    Route::get('{id}', [ProductDictionaryController::class, 'show']);
    // Route::post('/', [ProductDictionaryController::class, 'store']);
    // Route::put('{id}', [ProductDictionaryController::class, 'update']);
});

Route::prefix('product-equivalents')->group(function () {
    Route::get('/', [ProductEquivalentController::class, 'index']);
    Route::get('check', [ProductEquivalentController::class, 'check']);
    Route::get('{id}', [ProductEquivalentController::class, 'show']);
    Route::post('/', [ProductEquivalentController::class, 'store']);
    Route::put('{id}', [ProductEquivalentController::class, 'update']);
});

Route::prefix('product-groups')->group(function () {
    Route::get('/', [ProductGroupController::class, 'index']);
    Route::get('check', [ProductGroupController::class, 'check']);
    Route::get('{id}', [ProductGroupController::class, 'show']);
    Route::post('/', [ProductGroupController::class, 'store']);
    Route::put('{id}', [ProductGroupController::class, 'update']);
});

Route::prefix('product-items')->group(function () {
    Route::get('/', [ProductItemController::class, 'index']);
    // Route::get('check', [ProductItemController::class, 'check']);
    Route::get('{id}', [ProductItemController::class, 'show']);
    // Route::post('/', [ProductItemController::class, 'store']);
    // Route::put('{id}', [ProductItemController::class, 'update']);
});

Route::prefix('product-license-types')->group(function () {
    Route::get('/', [ProductLicenseTypeController::class, 'index']);
    Route::get('check', [ProductLicenseTypeController::class, 'check']);
    Route::get('{id}', [ProductLicenseTypeController::class, 'show']);
    Route::post('/', [ProductLicenseTypeController::class, 'store']);
    Route::put('{id}', [ProductLicenseTypeController::class, 'update']);
});

Route::prefix('product-series')->group(function () {
    Route::get('/', [ProductSeriesController::class, 'index']);
    Route::get('check', [ProductSeriesController::class, 'check']);
    Route::get('{id}', [ProductSeriesController::class, 'show']);
    Route::post('/', [ProductSeriesController::class, 'store']);
    Route::put('{id}', [ProductSeriesController::class, 'update']);
});

Route::prefix('product-types')->group(function () {
    Route::get('/', [ProductTypeController::class, 'index']);
    Route::get('check', [ProductTypeController::class, 'check']);
    Route::get('{id}', [ProductTypeController::class, 'show']);
    Route::post('/', [ProductTypeController::class, 'store']);
    Route::put('{id}', [ProductTypeController::class, 'update']);
});

Route::prefix('product-variants')->group(function () {
    Route::get('/', [ProductVariantController::class, 'index']);
    Route::get('{id}', [ProductVariantController::class, 'show']);
    Route::post('/', [ProductVariantController::class, 'store']);
    Route::put('{id}', [ProductVariantController::class, 'update']);
    Route::delete('{id}', [ProductVariantController::class, 'delete']);
});

Route::prefix('retail-types')->group(function () {
    Route::get('/', [RetailTypeController::class, 'index']);
    Route::get('check', [RetailTypeController::class, 'check']);
    Route::get('{id}', [RetailTypeController::class, 'show']);
    Route::post('/', [RetailTypeController::class, 'store']);
    Route::put('{id}', [RetailTypeController::class, 'update']);
});

// State
Route::prefix('states')->group(function () {
    Route::get('/', [StateController::class, 'index']);
    Route::get('check', [StateController::class, 'check']);
    Route::get('{id}', [StateController::class, 'show']);
    Route::post('/', [StateController::class, 'store']);
    Route::put('{id}', [StateController::class, 'update']);
});

// Steel Type
Route::prefix('steel-types')->group(function () {
    Route::get('/', [SteelTypeController::class, 'index']);
    Route::get('check', [SteelTypeController::class, 'check']);
    Route::get('{id}', [SteelTypeController::class, 'show']);
    Route::post('/', [SteelTypeController::class, 'store']);
    Route::put('{id}', [SteelTypeController::class, 'update']);
});

Route::prefix('suppliers')->group(function () {
    Route::get('/', [SupplierController::class, 'index']);
    Route::get('check', [SupplierController::class, 'check']);
    Route::get('{id}', [SupplierController::class, 'show']);
    Route::post('/', [SupplierController::class, 'store']);
    Route::put('{id}', [SupplierController::class, 'update']);
});

// UOM
Route::prefix('uoms')->group(function () {
    Route::get('/', [UOMController::class, 'index']);
    Route::get('check', [UOMController::class, 'check']);
    Route::get('{id}', [UOMController::class, 'show']);
    Route::post('/', [UOMController::class, 'store']);
    Route::put('{id}', [UOMController::class, 'update']);
});

// Vehicle
Route::prefix('vehicles')->group(function () {
    Route::get('/', [VehicleController::class, 'index']);
    Route::get('check', [VehicleController::class, 'check']);
    Route::get('license-number/{licenseNumber}', [VehicleController::class, 'findByLicenseNumber']);
    Route::get('{id}', [VehicleController::class, 'show']);
    Route::post('/', [VehicleController::class, 'store']);
    Route::put('{id}', [VehicleController::class, 'update']);
});

Route::prefix('warehouses')->group(function () {
    Route::get('/', [WarehouseController::class, 'index']);
    Route::get('check', [WarehouseController::class, 'check']);
    Route::get('{id}', [WarehouseController::class, 'show']);
    Route::post('/', [WarehouseController::class, 'store']);
    Route::put('{id}', [WarehouseController::class, 'update']);
    Route::delete('{id}', [WarehouseController::class, 'delete']);
});

Route::prefix('warehouse-groups')->group(function () {
    Route::get('/', [WarehouseGroupController::class, 'index']);
    Route::get('check', [WarehouseGroupController::class, 'check']);
    Route::get('{id}', [WarehouseGroupController::class, 'show']);
    Route::post('/', [WarehouseGroupController::class, 'store']);
    Route::put('{id}', [WarehouseGroupController::class, 'update']);
});

Route::prefix('workcenters')->group(function () {
    Route::get('/', [WorkcenterController::class, 'index']);
    Route::get('check', [WorkcenterController::class, 'check']);
    Route::get('{id}', [WorkcenterController::class, 'show']);
    Route::post('/', [WorkcenterController::class, 'store']);
    Route::put('{id}', [WorkcenterController::class, 'update']);
    Route::delete('{id}', [WorkcenterController::class, 'delete']);
});
