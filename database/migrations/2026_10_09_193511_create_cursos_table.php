<?php declare(strict_types=1);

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
        Schema::create('cursos', function (Blueprint $table) {  
            $table->id();
            $table->string('nombre');
            $table->string('slug');// termino que se utliza para nombrar la  url relativa de un recurso en los cms, en este caso el curso
            $table->text('descripcion');
            $table->text('categoria');
            $table->timestamps();
            });
        }

    /**
     * Reverse the migrations.
     */
    public function down(): void
        {
        Schema::dropIfExists('cursos');
        }
    };
