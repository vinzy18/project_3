<?php
namespace App\Helpers;
use Carbon\Carbon;

use App\Models\ICT\MasterItemICT;
use App\Models\ICT\MasterItemICTStock;
use App\Models\StockOpnameActivity;

class StockItemHelper
{
    public static function checkStock($itemId, $department_id)
    {
        $stockOpnameActivity = StockOpnameActivity::where('stock_opname_activities.department_id', $department_id)
                                ->where('stock_opname_activities.status_so', 'finished')
                                ->join('stock_opname_items as soi', 'stock_opname_activities.id', '=', 'soi.stock_opname_id')
                                ->where('soi.item_id', $itemId)
                                ->orderBy('stock_opname_activities.id', 'desc')
                                ->first();

        $tgl_so = $stockOpnameActivity->transaction_date ?? null;

        if(!empty($tgl_so)){
            // Get Begin Stock
            $queryBeginStock = MasterItemICTStock::where('item_id', $itemId)
                                ->where('department_id', $department_id)
                                ->where('transaction_date', $tgl_so)
                                ->where('activity_type', 'Stock Opname')
                                ->orderBy('transaction_date', 'ASC')
                                ->first();
            $beginStock = $queryBeginStock->instock ?? 0;
            $SumInStock = 0;
            $SumOutStock = 0;

            // Sum InStock
            $sum_instock = MasterItemICTStock::where('item_id', $itemId)
                                ->where('department_id', $department_id)
                                ->where('transaction_date', '>=', $tgl_so)
                                ->where('activity_type', '!=' , 'Stock Opname')
                                ->sum('instock');
            // Sum OuStock
            $sum_outstock = MasterItemICTStock::where('item_id', $itemId)
                                ->where('department_id', $department_id)
                                ->where('transaction_date', '>=', $tgl_so)
                                ->where('activity_type', '!=' , 'Stock Opname')
                                ->sum('outstock');

            $SumInStock = $SumInStock + intval($sum_instock);
            $SumOutStock = $SumOutStock + intval($sum_outstock);

            $LastStock = intval($beginStock) + (intval($SumInStock) - intval($SumOutStock));
        } else {
            $BeginStock=0;

            $CurrentDate = Carbon::now()->setTimezone(env('APP_TIMEZONE'))->format('Y-m-d H:i:s');
            $SumInStock = 0;
            $SumOutStock = 0;

            // Sum InStock
            $sum_instock = MasterItemICTStock::where('item_id', $itemId)
                                ->where('department_id', $department_id)
                                ->where('transaction_date', '<=', $CurrentDate)
                                ->where('activity_type', '!=' , 'Stock Opname')
                                ->sum('instock');
            // Sum OuStock
            $sum_outstock = MasterItemICTStock::where('item_id', $itemId)
                                ->where('department_id', $department_id)
                                ->where('transaction_date', '<=', $CurrentDate)
                                ->where('activity_type', '!=' , 'Stock Opname')
                                ->sum('outstock');

            $SumInStock = $SumInStock + intval($sum_instock);
            $SumOutStock = $SumOutStock + intval($sum_outstock);

            $LastStock = intval($BeginStock) + (intval($SumInStock) - intval($SumOutStock));
        }

        return $LastStock;
    }
}
