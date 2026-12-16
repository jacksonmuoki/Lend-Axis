
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('company_profiles', function (Blueprint $table) {
            $table->id();

            // Company information
            $table->string('company_name');
            $table->string('trading_name')->nullable();
            $table->string('registration_number')->nullable();
            $table->string('tax_pin')->nullable();
            $table->string('business_type')->nullable();
            $table->text('description')->nullable();
            $table->string('logo')->nullable();

            // Contact information
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->string('alternative_phone')->nullable();
            $table->string('website')->nullable();
            $table->string('contact_person')->nullable();

            // Address
            $table->string('country')->default('Kenya');
            $table->string('county')->nullable();
            $table->string('town')->nullable();
            $table->string('physical_address')->nullable();
            $table->string('postal_address')->nullable();

            // Operational settings
            $table->string('currency', 10)->default('KES');
            $table->string('timezone')->default('Africa/Nairobi');
            $table->string('date_format')->default('d/m/Y');
            $table->string('financial_year_start')->default('01-01');

            // Status
            $table->boolean('is_active')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('company_profiles');
    }
};
