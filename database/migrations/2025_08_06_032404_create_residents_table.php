<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateResidentsTable extends Migration
{
    public function up()
    {
        Schema::create('residents', function (Blueprint $table) {
            $table->id();
            $table->string('nik', 16)->unique(); // NIK
            $table->string('name', 100); // Nama
            $table->enum('gender', ['Laki-laki', 'Perempuan']); // Jenis Kelamin
            $table->string('birth_place', 100); // Tempat Lahir
            $table->date('birth_date'); // Tanggal Lahir
            $table->text('address'); // Alamat
            $table->string('religion', 50); // Agama
            $table->string('marital_status', 50); // Status Perkawinan
            $table->string('job', 100); // Pekerjaan
            $table->string('phone', 20)->nullable(); // Telepon
            $table->string('resident_status', 50); // Status Penduduk
            $table->timestamps(); // created_at & updated_at
        });
    }

    public function down()
    {
        Schema::dropIfExists('residents');
    }
}
