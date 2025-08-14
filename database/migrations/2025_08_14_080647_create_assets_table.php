<?php

use App\Enums\AssetStatusEnum;
use App\Enums\AssetTypeEnum;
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
        Schema::create('assets', function (Blueprint $table) {
            $table->id();
            $table->string('asset_number')->unique();
            $table->enum('type',AssetTypeEnum::all());
            $table->enum('status',AssetStatusEnum::all())->default('Not Assigned');
            $table->date('purchased_date');
            $table->foreignId('staff_id')->nullable()->constrained('staff')->onDelete('cascade');
            $table->date('assigned_date')->nullable();
            $table->date('discarded_date')->nullable();
            $table->date('last_returned_date')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('assets');
    }
};
