<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateNewsPostsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('news_posts', function (Blueprint $table) {
        $table->id();
        $table->string('title', 191);
        $table->string('slug', 191)->unique();
        $table->string('cover', 191)->nullable(); // images/news/xxx.jpg
        $table->text('excerpt')->nullable();
        $table->longText('content')->nullable();
        $table->date('published_at')->nullable();
        $table->boolean('is_published')->default(true);
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('news_posts');
    }
}
