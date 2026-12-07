<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transport_routes', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('stops');
            $table->string('driver_name')->nullable();
            $table->string('vehicle_registration')->nullable();
            $table->unsignedInteger('capacity');
            $table->decimal('monthly_fee', 10, 2)->default(0);
            $table->foreignId('school_year_id')->nullable()->constrained()->nullOnDelete();
            $table->string('status', 20)->default('active');
            $table->timestamps();
        });

        Schema::create('transport_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transport_route_id')->constrained()->cascadeOnDelete();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->foreignId('school_year_id')->nullable()->constrained()->nullOnDelete();
            $table->string('pickup_stop');
            $table->string('status', 20)->default('active');
            $table->timestamps();
            $table->unique(['student_id', 'school_year_id']);
        });

        Schema::create('canteen_menus', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->date('menu_date');
            $table->text('description')->nullable();
            $table->decimal('price', 10, 2);
            $table->unsignedInteger('servings_total');
            $table->timestamps();
        });

        Schema::create('canteen_orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('canteen_menu_id')->constrained()->cascadeOnDelete();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('quantity')->default(1);
            $table->decimal('amount_paid', 10, 2)->default(0);
            $table->string('status', 20)->default('pending');
            $table->timestamps();
            $table->unique(['canteen_menu_id', 'student_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('canteen_orders');
        Schema::dropIfExists('canteen_menus');
        Schema::dropIfExists('transport_assignments');
        Schema::dropIfExists('transport_routes');
    }
};
