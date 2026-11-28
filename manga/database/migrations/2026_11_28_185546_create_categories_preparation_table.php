
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categories_preparation', function (Blueprint $table) {
            $table->id();

            $table->foreignId('possibilite_projet_id')
                ->constrained('possibilite_projets')
                ->cascadeOnDelete();

            $table->string('nom');
            $table->unsignedInteger('ordre')->default(0);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('categories_preparation');
    }
};
