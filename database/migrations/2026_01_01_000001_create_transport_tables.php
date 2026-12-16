<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  Schema::table('users', fn(Blueprint $t)=>$t->string('role')->default('fleet_manager'));
  Schema::create('vehicles', function(Blueprint $t){$t->id();$t->string('plate_number')->unique();$t->string('type');$t->string('make')->nullable();$t->string('model')->nullable();$t->unsignedInteger('capacity_tons')->nullable();$t->string('status')->default('available');$t->timestamps();});
  Schema::create('drivers', function(Blueprint $t){$t->id();$t->string('name');$t->string('phone');$t->string('cnic')->nullable();$t->string('license_number')->nullable();$t->string('status')->default('available');$t->timestamps();});
  Schema::create('clients', function(Blueprint $t){$t->id();$t->string('name');$t->string('company')->nullable();$t->string('phone');$t->string('email')->nullable();$t->string('city')->nullable();$t->timestamps();});
  Schema::create('bookings', function(Blueprint $t){$t->id();$t->foreignId('client_id')->constrained()->cascadeOnDelete();$t->foreignId('vehicle_id')->nullable()->constrained()->nullOnDelete();$t->foreignId('driver_id')->nullable()->constrained()->nullOnDelete();$t->string('from_city');$t->string('to_city');$t->string('cargo');$t->decimal('freight_amount',12,2);$t->string('status')->default('pending');$t->date('booking_date');$t->date('delivery_date')->nullable();$t->text('notes')->nullable();$t->timestamps();});
  Schema::create('trip_expenses', function(Blueprint $t){$t->id();$t->foreignId('booking_id')->constrained()->cascadeOnDelete();$t->string('category');$t->decimal('amount',12,2);$t->date('expense_date');$t->string('description')->nullable();$t->timestamps();});
  Schema::create('payments', function(Blueprint $t){$t->id();$t->foreignId('booking_id')->constrained()->cascadeOnDelete();$t->decimal('amount',12,2);$t->string('method')->default('cash');$t->date('payment_date');$t->string('reference')->nullable();$t->timestamps();});
 }
 public function down(): void {
  Schema::dropIfExists('payments');Schema::dropIfExists('trip_expenses');Schema::dropIfExists('bookings');Schema::dropIfExists('clients');Schema::dropIfExists('drivers');Schema::dropIfExists('vehicles');
  Schema::table('users', fn(Blueprint $t)=>$t->dropColumn('role'));
 }
};
