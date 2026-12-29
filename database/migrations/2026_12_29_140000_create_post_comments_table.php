<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('post_comments')) {
            Schema::create('post_comments', function (Blueprint $table) {
                $table->id();
                $table->string('post_slug', 191)->index();
                $table->string('post_title', 255)->nullable();
                $table->string('post_type', 30)->default('berita')->index();
                $table->string('unit_code', 30)->nullable()->index();
                $table->unsignedBigInteger('parent_id')->nullable()->index();
                $table->string('author_name', 100);
                $table->string('author_email', 150)->nullable();
                $table->string('author_role', 60)->default('Pembaca');
                $table->text('body');
                $table->boolean('is_approved')->default(true)->index();
                $table->boolean('is_admin_reply')->default(false);
                $table->string('ip_hash', 64)->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('post_comments');
    }
};
