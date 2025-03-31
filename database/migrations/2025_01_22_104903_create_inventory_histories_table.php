<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('inventory_histories', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->nullable()->index();
            $table->integer('inventory_id')->nullable()->index();
            $table->integer('type')->comment('1 For Add Inventory, 2 For Restock Inventory, 3 for out Inventory, 4 for Good Return, 5 Extra Fabric')->nullable()->index();
            $table->integer('order_type')->comment('1 For Normal order, 2 For Fabric selling if type = 3 for out Inventory')->nullable()->index();
            $table->integer('item_id')->comment('order item id or fabric selling item id on behalf of order type')->nullable()->index();
            $table->integer('customer_id')->comment('customer id if type = 3 for out Inventory')->nullable()->index();
            $table->integer('good_return_id')->comment('if type is 4 then pass good return id')->nullable()->index();
            $table->integer('good_return_item_id')->comment('if type is 4 & good_return_id then pass good return item id')->nullable()->index();
            $table->integer('extra_fabric_id')->comment('if type is 5 then pass extra fabric id')->nullable()->index();
            $table->date('in_date')->comment('inventory added/restock date')->nullable()->index();
            $table->date('out_date')->comment('inventory outdate')->nullable()->index();
            $table->bigInteger('qty')->nullable()->index();
            $table->bigInteger('total_qty')->nullable()->index();
            $table->decimal('amount', 15, 2)->nullable()->index();
            $table->integer('added_by')->nullable()->index();
            $table->integer('updated_by')->nullable()->index();
            $table->integer('deleted_by')->nullable()->index();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inventory_histories');
    }
};
