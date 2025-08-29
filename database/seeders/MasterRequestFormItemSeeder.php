<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\MasterRequestFormItem;
use Illuminate\Support\Facades\DB;

class MasterRequestFormItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        try {
            $maxId = MasterRequestFormItem::max('id');
            $sequenceValue = $maxId !== null ? $maxId + 1 : 1;
            DB::statement("SELECT setval('master_request_form_item_id_seq', $sequenceValue, false)");
            $items = [
                [
                    'name' => 'Laptop',
                    'item_category_id' => '1',
                ],
                [
                    'name' => 'Handphone',
                    'item_category_id' => '1',
                ],
                [
                    'name' => 'Telephone Meja',
                    'item_category_id' => '1',
                ],
                [
                    'name' => 'Komputer',
                    'item_category_id' => '1',
                ],
                [
                    'name' => 'Headset Callcenter',
                    'item_category_id' => '1',
                ],
                [
                    'name' => 'Printer',
                    'item_category_id' => '1',
                ],
                [
                    'name' => 'Monitor LCD',
                    'item_category_id' => '1',
                ],
                [
                    'name' => 'Mouse',
                    'item_category_id' => '1',
                ],
                [
                    'name' => 'Keyboard',
                    'item_category_id' => '1',
                ],
                [
                    'name' => 'Camera',
                    'item_category_id' => '1',
                ],
                [
                    'name' => 'Signpad',
                    'item_category_id' => '1',
                ],
                [
                    'name' => 'Other',
                    'item_category_id' => '1',
                ],
                [
                    'name' => 'SAP Install',
                    'item_category_id' => '2',
                ],
                [
                    'name' => 'Office 365 Install',
                    'item_category_id' => '2',
                ],
                [
                    'name' => 'Qiscuss',
                    'item_category_id' => '2',
                ],
                [
                    'name' => 'Other',
                    'item_category_id' => '2',
                ],
                [
                    'name' => 'Account User',
                    'item_category_id' => '3',
                ],
                [
                    'name' => 'VPN',
                    'item_category_id' => '3',
                ],
                [
                    'name' => 'Quota Printer Warna',
                    'item_category_id' => '3',
                ],
                [
                    'name' => 'File Sharing',
                    'item_category_id' => '3',
                ],
                [
                    'name' => 'Allow USB',
                    'item_category_id' => '3',
                ],
                [
                    'name' => 'CCTV Install',
                    'item_category_id' => '3',
                ],
                [
                    'name' => 'Application',
                    'item_category_id' => '3',
                ],
                [
                    'name' => 'Other',
                    'item_category_id' => '3',
                ],
            ];

            $createdSubcategory = [];
            foreach ($items as $itemsData) {
                $createditems[] = MasterRequestFormItem::create($itemsData);
            }
        } catch (\Throwable $th) {
            dd($th->getMessage());
        }
    }
}
