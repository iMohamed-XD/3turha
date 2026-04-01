<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */

    
    public function up(): void
    {
        DB::table('perfumes_types')->truncate();
        Schema::table('perfumes_types', function (Blueprint $table) {
            $table->unsignedBigInteger('user_id')->after('id');
            $table->string('name');
            $table->integer('price');
            $table->string('tags')->nullable();
            $table->enum('season',['winter','summer','neutral'])->default('neutral');
            $table->float('discount')->default(0.0);
            $table->text('ingreadiants')->nullable();
            $table->string('company_name');
            $table->string('address')->nullable();
            $table->string('city');
            $table->string('state');
            $table->string('zipcode')->nullable();
            $table->string('contact_email');
            $table->string('contact_phone')->nullable();
            $table->text('company_description')->nullable();
            $table->string('company_logo')->nullable();
            $table->string('perfume_image');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('perfumes_types', function (Blueprint $table) {
        $table->dropForeign(['user_id']);
        $table->dropColumn('user_id');
        $table->dropColumn([
                'name',
                'price',
                'tags',
                'season',
                'discount',
                'ingreadiants',
                'company_name',
                'address',
                'city',
                'state',
                'zipcode',
                'contact_email',
                'contact_phone',
                'company_description',
                'company_logo',
                'perfume_image',
            ]);
        });
    }
};
