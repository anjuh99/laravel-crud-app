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
        Schema::create('calculations', function (Blueprint $table) {
        $table->id(); // මේකෙන් Auto Increment ID එක හැදෙනවා
        
        // අපිට ඕන අනිත් Columns ටික
            $table->integer('length'); // දිග (ඉලක්කමක් නිසා integer)
            $table->integer('width');  // පළල
            $table->integer('area');   // වර්ගඵලය
            
            $table->timestamps(); // මේක මැජික් එකක්! created_at සහ updated_at දෙකම මේකෙන් හැදෙනවා.
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('calculations');
    }
};
