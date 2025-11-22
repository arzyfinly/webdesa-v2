<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('menus', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('route')->nullable(); // optional: nama route Laravel
            $table->string('url')->nullable();   // optional: URL jika tidak pakai route
            $table->text('icon', 3000)->nullable();  // kalau mau pakai icon menu
            $table->unsignedBigInteger('parent_id')->nullable(); // untuk nested menu
            $table->string('section')->nullable(); // NAMA LABEL DI SIDEBAR
            $table->string('visibility')->default('public'); // public, role, permission
            $table->string('role_name')->nullable();         // kalau visibility = role
            $table->string('permission_name')->nullable();   // kalau visibility = permission
            $table->integer('order')->default(0); // urutan tampilan
            $table->timestamps();
        });
    }


    public function down()
    {
        Schema::dropIfExists('menus');
    }
};
