<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(){
        Schema::create('images', function(Blueprint $table){
            $table->id();
            $table->string('upload_id')->index();
            $table->string('entity_type')->nullable();
            $table->unsignedBigInteger('entity_id')->nullable();
            $table->string('path');
            $table->json('variants')->nullable();
            $table->boolean('is_primary')->default(false);
            $table->timestamps();
        });
    }
    public function down(){ Schema::dropIfExists('images'); }
};
