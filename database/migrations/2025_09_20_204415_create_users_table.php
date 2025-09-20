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
Schema::create('users', function (Blueprint $table) {
$table->id(); // bigint unsigned auto-increment
$table->string('username', 10);
$table->string('fullname', 30);
$table->string('email', 254);
$table->string('language', 191)->nullable();
$table->string('timezone', 191)->nullable();
$table->string('telephone', 13);
$table->string('password', 191);

$table->string('profile_photo', 191)->nullable();
$table->timestamp('created_at')->nullable();
$table->timestamp('updated_at')->nullable();
});

DB::table('users')->insert([
            'username'      => 'admin',
            'fullname'      => 'Admin Utama',
            'email'         => 'gundo@ki.com',
            'telephone'     => '081272802541',
            'password'      => Hash::make('Wijoyo123'),
            'profile_photo' => null,
            'created_at'    => now(),
            'updated_at'    => now(),
        ]);
	
}

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
    
};


