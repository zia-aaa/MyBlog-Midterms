<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void {
        Schema::create('categories', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name')->unique();
            $table->timestamps();
        });

        Schema::create('tags', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name')->unique();
            $table->timestamps();
        });

        Schema::table('blogs', function (Blueprint $table) {
            $table->unsignedInteger('category_id')->nullable()->after('user_id');

            $table->foreign('category_id')
                ->references('id')
                ->on('categories')
                ->nullOnDelete();
        });

        DB::statement(
            'ALTER TABLE blogs MODIFY title VARCHAR(255) NOT NULL'
        );

        DB::statement(
            'ALTER TABLE blogs MODIFY description TEXT NULL'
        );

        Schema::create('blog_tag', function (Blueprint $table) {
            $table->integer('blog_id');
            $table->unsignedInteger('tag_id');

            $table->primary(['blog_id', 'tag_id']);

            $table->foreign('blog_id')
                ->references('id')
                ->on('blogs')
                ->cascadeOnDelete();

            $table->foreign('tag_id')
                ->references('id')
                ->on('tags')
                ->cascadeOnDelete();
        });

        $now = now();

        DB::table('categories')->insert([
            ['name' => 'Lifestyle', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Technology', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Entertainment', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Campus Life', 'created_at' => $now, 'updated_at' => $now],
        ]);

        DB::table('tags')->insert([
            ['name' => 'Trending', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'News', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Opinion', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Tips', 'created_at' => $now, 'updated_at' => $now],
        ]);
    }

    public function down(): void {
        Schema::dropIfExists('blog_tag');

        Schema::table('blogs', function (Blueprint $table) {
            $table->dropForeign(['category_id']);
            $table->dropColumn('category_id');
        });

        Schema::dropIfExists('tags');
        Schema::dropIfExists('categories');



    }
    
};
