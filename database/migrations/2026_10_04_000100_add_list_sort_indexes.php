<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Indeks komposit untuk pola list publik yang paling umum.
 *
 * Hampir semua halaman profil/daftar memanggil scope "aktif" lalu mengurutkan
 * berdasarkan `sort_order`, mis. Organization::active(), Teacher::ordered(),
 * StudyProgram::active(), Facility::available(). Tanpa indeks gabungan, MySQL
 * harus memilah baris hasil filter di memori (filesort) setiap kali halaman
 * dibuka. Indeks (status, sort_order) memungkinkan filter + sort ditangani
 * langsung oleh indeks sehingga query list tetap O(log n) seiring bertambahnya
 * data.
 *
 * Pembatasan skema per tabel dihormati: tabel tanpa kolom status (pkl_partners,
 * business_units) hanya diindeks `sort_order` karena itu satu-satunya kolom
 * urut yang tersedia. Guard hasIndex membuat migration aman dijalankan ulang.
 */
return new class extends Migration
{
    public function up(): void
    {
        $this->compositeIndex('organizations', ['status', 'sort_order'], 'organizations_status_sort_order_index');
        $this->compositeIndex('distinguished_alumni', ['status', 'sort_order'], 'distinguished_alumni_status_sort_order_index');
        $this->compositeIndex('facilities', ['status', 'sort_order'], 'facilities_status_sort_order_index');
        $this->compositeIndex('teachers', ['is_active', 'sort_order'], 'teachers_active_sort_order_index');
        $this->compositeIndex('study_programs', ['is_active', 'sort_order'], 'study_programs_active_sort_order_index');
        $this->compositeIndex('partners', ['status', 'sort_order'], 'partners_status_sort_order_index');
        $this->compositeIndex('extracurriculars', ['status', 'sort_order'], 'extracurriculars_status_sort_order_index');
        $this->compositeIndex('teaching_factories', ['status', 'sort_order'], 'teaching_factories_status_sort_order_index');

        $this->simpleIndex('pkl_partners', 'sort_order', 'pkl_partners_sort_order_index');
        $this->simpleIndex('business_units', 'sort_order', 'business_units_sort_order_index');
    }

    public function down(): void
    {
        $this->dropIndex('organizations', 'organizations_status_sort_order_index');
        $this->dropIndex('distinguished_alumni', 'distinguished_alumni_status_sort_order_index');
        $this->dropIndex('facilities', 'facilities_status_sort_order_index');
        $this->dropIndex('teachers', 'teachers_active_sort_order_index');
        $this->dropIndex('study_programs', 'study_programs_active_sort_order_index');
        $this->dropIndex('partners', 'partners_status_sort_order_index');
        $this->dropIndex('extracurriculars', 'extracurriculars_status_sort_order_index');
        $this->dropIndex('teaching_factories', 'teaching_factories_status_sort_order_index');
        $this->dropIndex('pkl_partners', 'pkl_partners_sort_order_index');
        $this->dropIndex('business_units', 'business_units_sort_order_index');
    }

    private function compositeIndex(string $table, array $columns, string $name): void
    {
        if (Schema::hasIndex($table, $name)) {
            return;
        }

        Schema::table($table, function (Blueprint $table) use ($columns, $name): void {
            $table->index($columns, $name);
        });
    }

    private function simpleIndex(string $table, string $column, string $name): void
    {
        if (Schema::hasIndex($table, $name)) {
            return;
        }

        Schema::table($table, function (Blueprint $table) use ($column, $name): void {
            $table->index([$column], $name);
        });
    }

    private function dropIndex(string $table, string $name): void
    {
        if (! Schema::hasIndex($table, $name)) {
            return;
        }

        Schema::table($table, function (Blueprint $table) use ($name): void {
            $table->dropIndex($name);
        });
    }
};
