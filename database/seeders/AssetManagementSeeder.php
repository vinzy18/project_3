<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class AssetManagementSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->call([
            AccessMenuMasterItemICTSeeder::class,
            RouteInventoryTransferTempSeeder::class,
            RouteInventoryTransferPenerimaanSeeder::class,
            RouteInventoryTransferPengeluaranSeeder::class,
            AccessMenuStockOpnameSeeder::class,
            AccessMasterDataSAPSeeder::class,
            AccessMenuAssetManagementSeeder::class,
            AccessReceiptMDCSeeder::class,
            AccessAssetsMasterSeeder::class,
            RouteFixAssetMasterSeeder::class,
            RouteDeliverAssetSeeder::class,
            AccessHandoverAssetICTSeeder::class,
            RouteAssetHandoverTempSeeder::class,
            RouteSearchEmployeeHandoverAssetSeeder::class,
            AccessReturningAssetSeeder::class,
            RouteAssetIndexSeeder::class,
            AccessHandoverAssetApprovalSeeder::class,
            GetDatatableAssetProfileSeeder::class,
            RouteReturnFormUserSeeder::class,
            RouteApprovalManagerReturnAssetSeeder::class,
            RouteIndexApprovalManagerPengembalianAssetSeeder::class,
            RouteDatatableAssetPIC::class,
            RouteQRCodePICHandoverAssetSeeder::class,
            GetDatatablePICAssetSeeder::class,
            RouteIndexApprovalManagerPengembalianAssetSeeder::class,
            RouteDatatablePengembalianAssetPIC::class,
            RouteDeactiveUserSiteSeeder::class,
            RouteShowPICSeeder::class,
            StatusApprovalSeeder::class,

            // Disposal Asset
            RouteDisposalAssetSeeder::class,
            RouteDisposalAssetPlusSeeder::class,
            RouteDisposalAssetApprovalAdditionalAddSeeder::class,
            RouteDisposalAssetApprovalAddSeeder::class,
            RouteForDisposalAssetTempSeeder::class,

            // Fix Asset Master Approval
            RouteFixAssetMasterApprovalAddSeeder::class,
            RouteQRCodeFixAssetSeeder::class,
            RouteAssetTrackingMDCSeeder::class,

            AccessMasterDataWarehouseSAPSeeder::class,
            RouteSAPItemStockOpname::class,
            PermissionStockOpnameSeeder::class,
            CreateRoleMDCAssetManagementManager::class,
            CreateRoleMDCAssetManagementUser::class,
        ]);
    }
}

