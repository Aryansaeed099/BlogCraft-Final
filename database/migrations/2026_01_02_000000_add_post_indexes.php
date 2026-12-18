<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void { Schema::table('posts',function(Blueprint $t){$t->longText('content')->change();$t->index(['category','created_at']);$t->index(['user_id','created_at']);$t->index('created_at');}); }
 public function down(): void { Schema::table('posts',function(Blueprint $t){$t->dropIndex(['category','created_at']);$t->dropIndex(['user_id','created_at']);$t->dropIndex(['created_at']);}); }
};
