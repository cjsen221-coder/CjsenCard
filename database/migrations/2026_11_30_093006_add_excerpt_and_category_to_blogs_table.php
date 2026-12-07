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
    // add_excerpt_and_category_to_blogs_table
    public function up(): void
    {
        Schema::table('blogs', function (Blueprint $table) {
            $table->string('excerpt', 500)->nullable()->after('title');
            $table->foreignId('blog_category_id')->nullable()->after('excerpt')
                ->constrained('blog_categories')->nullOnDelete();
        });
        DB::table('blogs')->whereNull('published_at')->update(['published_at' => DB::raw('DATE(created_at)')]);
    }

    public function down(): void
    {
        Schema::table('blogs', function (Blueprint $table) {
            $table->dropConstrainedForeignId('blog_category_id');
            $table->dropColumn('excerpt');
        });
    }
};
