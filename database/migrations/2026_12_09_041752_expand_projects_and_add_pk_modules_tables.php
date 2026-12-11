<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('projects')) {
            Schema::table('projects', function (Blueprint $table) {
                if (! Schema::hasColumn('projects', 'user_id')) {
                    $table->foreignId('user_id')->nullable()->after('id')->constrained('users')->cascadeOnDelete();
                }
                if (! Schema::hasColumn('projects', 'client_name')) {
                    $table->string('client_name')->nullable()->after('name');
                }
                if (! Schema::hasColumn('projects', 'budget')) {
                    $table->decimal('budget', 15, 2)->default(0)->after('client_name');
                }
                if (! Schema::hasColumn('projects', 'start_date')) {
                    $table->date('start_date')->nullable()->after('description');
                }
                if (! Schema::hasColumn('projects', 'target_date')) {
                    $table->date('target_date')->nullable()->after('start_date');
                }
                if (! Schema::hasColumn('projects', 'deadline')) {
                    $table->date('deadline')->nullable()->after('target_date');
                }
                if (! Schema::hasColumn('projects', 'status')) {
                    $table->string('status', 30)->default('rencana')->after('deadline');
                }
                if (! Schema::hasColumn('projects', 'progress')) {
                    $table->unsignedTinyInteger('progress')->default(0)->after('status');
                }
                if (! Schema::hasColumn('projects', 'is_completed')) {
                    $table->boolean('is_completed')->default(false)->after('progress');
                }
                if (! Schema::hasColumn('projects', 'completed_at')) {
                    $table->timestamp('completed_at')->nullable()->after('is_completed');
                }
            });
        }

        if (! Schema::hasTable('project_members')) {
            Schema::create('project_members', function (Blueprint $table) {
                $table->id();
                $table->foreignId('project_id')->constrained('projects')->cascadeOnDelete();
                $table->string('member_name');
                $table->string('role_title')->default('Penanggung Jawab');
                $table->timestamps();
            });
        } else {
            Schema::table('project_members', function (Blueprint $table) {
                if (! Schema::hasColumn('project_members', 'project_id')) {
                    $table->foreignId('project_id')->nullable()->after('id')->constrained('projects')->cascadeOnDelete();
                }
                if (! Schema::hasColumn('project_members', 'member_name')) {
                    $table->string('member_name')->nullable()->after('project_id');
                }
                if (! Schema::hasColumn('project_members', 'role_title')) {
                    $table->string('role_title')->default('Penanggung Jawab')->after('member_name');
                }
            });
        }

        if (! Schema::hasTable('tasks')) {
            Schema::create('tasks', function (Blueprint $table) {
                $table->id();
                $table->foreignId('project_id')->constrained('projects')->cascadeOnDelete();
                $table->string('title');
                $table->string('assignee_name')->nullable();
                $table->date('due_date')->nullable();
                $table->string('status', 30)->default('rencana');
                $table->boolean('is_completed')->default(false);
                $table->timestamps();
            });
        } else {
            Schema::table('tasks', function (Blueprint $table) {
                if (! Schema::hasColumn('tasks', 'project_id')) {
                    $table->foreignId('project_id')->nullable()->after('id')->constrained('projects')->cascadeOnDelete();
                }
                if (! Schema::hasColumn('tasks', 'title')) {
                    $table->string('title')->nullable()->after('project_id');
                }
                if (! Schema::hasColumn('tasks', 'assignee_name')) {
                    $table->string('assignee_name')->nullable()->after('title');
                }
                if (! Schema::hasColumn('tasks', 'due_date')) {
                    $table->date('due_date')->nullable()->after('assignee_name');
                }
                if (! Schema::hasColumn('tasks', 'status')) {
                    $table->string('status', 30)->default('rencana')->after('due_date');
                }
                if (! Schema::hasColumn('tasks', 'is_completed')) {
                    $table->boolean('is_completed')->default(false)->after('status');
                }
            });
        }

        if (! Schema::hasTable('milestones')) {
            Schema::create('milestones', function (Blueprint $table) {
                $table->id();
                $table->foreignId('project_id')->constrained('projects')->cascadeOnDelete();
                $table->string('title');
                $table->date('target_date')->nullable();
                $table->unsignedTinyInteger('progress')->default(0);
                $table->boolean('is_completed')->default(false);
                $table->timestamps();
            });
        } else {
            Schema::table('milestones', function (Blueprint $table) {
                if (! Schema::hasColumn('milestones', 'project_id')) {
                    $table->foreignId('project_id')->nullable()->after('id')->constrained('projects')->cascadeOnDelete();
                }
                if (! Schema::hasColumn('milestones', 'title')) {
                    $table->string('title')->nullable()->after('project_id');
                }
                if (! Schema::hasColumn('milestones', 'target_date')) {
                    $table->date('target_date')->nullable()->after('title');
                }
                if (! Schema::hasColumn('milestones', 'progress')) {
                    $table->unsignedTinyInteger('progress')->default(0)->after('target_date');
                }
                if (! Schema::hasColumn('milestones', 'is_completed')) {
                    $table->boolean('is_completed')->default(false)->after('progress');
                }
            });
        }

        if (! Schema::hasTable('attachments')) {
            Schema::create('attachments', function (Blueprint $table) {
                $table->id();
                $table->foreignId('project_id')->constrained('projects')->cascadeOnDelete();
                $table->string('title');
                $table->string('file_url')->nullable();
                $table->string('notes')->nullable();
                $table->timestamps();
            });
        } else {
            Schema::table('attachments', function (Blueprint $table) {
                if (! Schema::hasColumn('attachments', 'project_id')) {
                    $table->foreignId('project_id')->nullable()->after('id')->constrained('projects')->cascadeOnDelete();
                }
                if (! Schema::hasColumn('attachments', 'title')) {
                    $table->string('title')->nullable()->after('project_id');
                }
                if (! Schema::hasColumn('attachments', 'file_url')) {
                    $table->string('file_url')->nullable()->after('title');
                }
                if (! Schema::hasColumn('attachments', 'notes')) {
                    $table->string('notes')->nullable()->after('file_url');
                }
            });
        }

        if (! Schema::hasTable('activity_logs')) {
            Schema::create('activity_logs', function (Blueprint $table) {
                $table->id();
                $table->foreignId('project_id')->constrained('projects')->cascadeOnDelete();
                $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
                $table->string('action');
                $table->text('description')->nullable();
                $table->timestamps();
            });
        } else {
            Schema::table('activity_logs', function (Blueprint $table) {
                if (! Schema::hasColumn('activity_logs', 'project_id')) {
                    $table->foreignId('project_id')->nullable()->after('id')->constrained('projects')->cascadeOnDelete();
                }
                if (! Schema::hasColumn('activity_logs', 'user_id')) {
                    $table->foreignId('user_id')->nullable()->after('project_id')->constrained('users')->nullOnDelete();
                }
                if (! Schema::hasColumn('activity_logs', 'action')) {
                    $table->string('action')->nullable()->after('user_id');
                }
                if (! Schema::hasColumn('activity_logs', 'description')) {
                    $table->text('description')->nullable()->after('action');
                }
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
        Schema::dropIfExists('attachments');
        Schema::dropIfExists('milestones');
        Schema::dropIfExists('tasks');
        Schema::dropIfExists('project_members');
    }
};