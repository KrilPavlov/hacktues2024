<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MigrateB2bOrders extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $this->migrateUsers();
        $this->migrateOrders();
    }

    private function migrateOrders()
    {
        $oldB2bOrders = DB::connection('old_db')
            ->table('orders')
            ->whereNotNull('b2b_delivery_method')
            ->where('user', '<', 10096)
            ->where('id', '>', 37358)
            ->get();

        foreach ($oldB2bOrders->toArray() as $oldB2bOrder) {
            $orderArray = $this->turnToArray($oldB2bOrder);
            $orderId = DB::connection('test_db')->table('orders')->insertGetId($orderArray);

            $this->migrateOrdersItems($oldB2bOrder->id, $orderId);
            $this->migrateOrdersUsers($oldB2bOrder->id, $orderId);
            $this->migrateUserShippings($oldB2bOrder->id, $orderId);
            $this->migrateUserBillings($oldB2bOrder->id, $orderId);
            $this->migrateOrdersBillings($oldB2bOrder->id, $orderId);
            $this->migrateOrdersShippings($oldB2bOrder->id, $orderId);
            $this->migrateOrdersHistory($oldB2bOrder->id, $orderId);
        }
    }

    private function migrateUserOrders($oldUserId, $newUserId)
    {
//        $oldB2bOrders = DB::connection('old_db')->table('orders')->whereNotNull('b2b_delivery_method')->where('id', '>', 37358)->get();
        $oldB2bOrders = DB::connection('old_db')->table('orders')->whereNotNull('b2b_delivery_method')->where('user',  $oldUserId)->get();

        foreach ($oldB2bOrders->toArray() as $oldB2bOrder) {
            $orderArray = $this->turnToArray($oldB2bOrder);
            $orderArray['user'] = $newUserId;
            $orderId = DB::connection('test_db')->table('orders')->insertGetId($orderArray);

            $this->migrateOrdersItems($oldB2bOrder->id, $orderId);
            $this->migrateOrdersUsers($oldB2bOrder->id, $orderId);
            $this->migrateUserShippings($oldB2bOrder->id, $orderId);
            $this->migrateUserBillings($oldB2bOrder->id, $orderId);
            $this->migrateOrdersBillings($oldB2bOrder->id, $orderId);
            $this->migrateOrdersShippings($oldB2bOrder->id, $orderId);
            $this->migrateOrdersHistory($oldB2bOrder->id, $orderId);
        }
    }

    private function migrateOrdersUsers($oldOrderId, $newOrderId)
    {
        $oldOrdersUsers = DB::connection('old_db')->table('orders_users')->where('order', $oldOrderId)->get();

        foreach ($oldOrdersUsers as $oldOrdersUser) {
            $orderUserArray = $this->turnToArray($oldOrdersUser);
            $orderUserArray['order'] = $newOrderId;
            $orderUserId = DB::connection('test_db')->table('orders_users')->insertGetId($orderUserArray);
        }
    }

    private function migrateOrdersItems($oldOrderId, $newOrderId)
    {
        $oldOrdersItems = DB::connection('old_db')->table('orders_items')->where('order', $oldOrderId)->get();

        foreach ($oldOrdersItems as $oldOrderItem) {
            $orderItemArray = $this->turnToArray($oldOrderItem);
            $orderItemArray['order'] = $newOrderId;
            $orderItemId = DB::connection('test_db')->table('orders_items')->insertGetId($orderItemArray);
        }
    }

    private function migrateOrdersShippings($oldOrderId, $newOrderId)
    {
        $oldOrdersShippings = DB::connection('old_db')->table('orders_shippings')->where('order', $oldOrderId)->get();

        foreach ($oldOrdersShippings as $oldOrdersShipping) {
            $orderShippingArray = $this->turnToArray($oldOrdersShipping);
            $orderShippingArray['order'] = $newOrderId;
            $orderShippingId = DB::connection('test_db')->table('orders_shippings')->insertGetId($orderShippingArray);
        }
    }

    private function migrateOrdersBillings($oldOrderId, $newOrderId)
    {
        $oldOrdersBillings = DB::connection('old_db')->table('orders_billings')->where('order', $oldOrderId)->get();

        foreach ($oldOrdersBillings as $oldOrdersBilling) {
            $orderBillingArray = $this->turnToArray($oldOrdersBilling);
            $orderBillingArray['order'] = $newOrderId;
            $orderBillingId = DB::connection('test_db')->table('orders_billings')->insertGetId($orderBillingArray);
        }
    }

    private function migrateOrdersHistory($oldOrderId, $newOrderId)
    {
        $oldOrderHistories = DB::connection('old_db')->table('orders_history')->where('orders', $oldOrderId)->get();

        foreach ($oldOrderHistories as $oldOrderHistory) {
            $orderHistoryArray = $this->turnToArray($oldOrderHistory);
            $orderHistoryArray['orders'] = $newOrderId;
            $orderHistoryId = DB::connection('test_db')->table('orders_history')->insertGetId($orderHistoryArray);
        }
    }

    private function migrateUsers()
    {
        $oldUsers = DB::connection('old_db')->table('users')->where('id', '>', 10096)->get();

        foreach ($oldUsers as $oldUser) {
            $userArray = $this->turnToArray($oldUser);
            $userId = DB::connection('test_db')->table('users')->insertGetId($userArray);

            $this->migrateUserShippings($oldUser->id, $userId);
            $this->migrateUserBillings($oldUser->id, $userId);
            $this->migrateUserOrders($oldUser->id, $userId);
        }
    }

    private function migrateUserShippings($oldUserId, $newUserId)
    {
        $oldUserShippings = DB::connection('old_db')->table('users_shippings')->where('user',  $oldUserId)->get();

        foreach ($oldUserShippings as $oldShipping) {
            $shipping = $this->turnToArray($oldShipping);
            $shipping['user'] = $newUserId;
            DB::connection('test_db')->table('users_shippings')->insert($shipping);
        }
    }

    private function migrateUserBillings($oldUserId, $newUserId)
    {
        $oldUserBillings = DB::connection('old_db')->table('users_billings')->where('user',  $oldUserId)->get();

        foreach ($oldUserBillings as $oldBilling) {
            $billing = $this->turnToArray($oldBilling);
            $billing['user'] = $newUserId;
            DB::connection('test_db')->table('users_billings')->insert($billing);
        }
    }

    private function turnToArray($object)
    {
        $a = [];
        foreach ($object as $key => $value) {
            if ($key != 'id') {
                $a[$key] = $value;
            }
        }

        return $a;
    }
}
