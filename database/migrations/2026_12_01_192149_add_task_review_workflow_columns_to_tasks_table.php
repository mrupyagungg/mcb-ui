<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            $table->string('source_type', 20)
                ->default('hrd');

            $table->string('review_stage', 20)
                ->nullable();

            $table->unsignedBigInteger('coordinator_reviewed_by')
                ->nullable();

            $table->timestamp('coordinator_reviewed_at')
                ->nullable();

            $table->text('coordinator_review_note')
                ->nullable();

            $table->unsignedBigInteger('hrd_reviewed_by')
                ->nullable();

            $table->timestamp('hrd_reviewed_at')
                ->nullable();

            $table->text('hrd_review_note')
                ->nullable();

            $table->index(
                ['source_type', 'review_stage', 'status'],
                'tasks_review_workflow_index'
            );
        });

        // Menandai tugas lama yang dibuat oleh karyawan untuk dirinya sendiri.
        DB::table('tasks')
            ->whereColumn('created_by', 'assigned_to')
            ->update([
                'source_type' => 'self',
            ]);

        // Tugas mandiri yang sudah dikirim diarahkan ke pemeriksaan Coordinator.
        DB::table('tasks')
            ->where('source_type', 'self')
            ->whereIn('status', ['submitted', 'revision'])
            ->update([
                'review_stage' => 'coordinator',
            ]);
    }

    public function down(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            $table->dropIndex('tasks_review_workflow_index');

            $table->dropColumn([
                'source_type',
                'review_stage',
                'coordinator_reviewed_by',
                'coordinator_reviewed_at',
                'coordinator_review_note',
                'hrd_reviewed_by',
                'hrd_reviewed_at',
                'hrd_review_note',
            ]);
        });
    }
};