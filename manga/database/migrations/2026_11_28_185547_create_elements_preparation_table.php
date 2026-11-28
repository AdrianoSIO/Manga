
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('elements_preparation', function (Blueprint $table) {
            $table->id();

            $table->foreignId('categorie_preparation_id')
                ->constrained('categories_preparation')
                ->cascadeOnDelete();

            $table->string('nom');
            $table->text('description')->nullable();
            $table->boolean('termine')->default(false);
            $table->unsignedInteger('ordre')->default(0);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('elements_preparation');
    }
};
