<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        /*
         * 1. Lead pipelines
         */
        Schema::create('lead_pipelines', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150);
            $table->string('slug', 160)->unique();
            $table->text('description')->nullable();
            $table->boolean('is_default')->default(false);
            $table->boolean('is_active')->default(true);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });

        /*
         * 2. Pipeline stages
         */
        Schema::create('lead_pipeline_stages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pipeline_id')->constrained('lead_pipelines')->cascadeOnDelete();
            $table->string('name', 100);
            $table->string('slug', 120);
            $table->string('color', 20)->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->decimal('probability', 5, 2)->default(0);
            $table->boolean('is_won')->default(false);
            $table->boolean('is_lost')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->unique(['pipeline_id', 'slug']);
            $table->index(['pipeline_id', 'sort_order']);
        });

        /*
         * 3. Statuses
         */
        Schema::create('lead_statuses', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('slug', 100)->unique();
            $table->string('color', 20)->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_default')->default(false);
            $table->boolean('is_won')->default(false);
            $table->boolean('is_lost')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        /*
         * 4. Sources
         */
        Schema::create('lead_sources', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('slug', 100)->unique();
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        /*
         * 5. Leads
         */
        Schema::create('leads', function (Blueprint $table) {
            $table->id();
            $table->string('first_name', 100);
            $table->string('last_name', 100)->nullable();
            $table->string('email', 191)->nullable()->index();
            $table->string('phone', 30)->nullable()->index();
            $table->string('alternate_phone', 30)->nullable();
            $table->string('job_title', 150)->nullable();

            $table->string('company_name', 191)->nullable()->index();
            $table->string('company_website', 255)->nullable();
            $table->string('industry', 100)->nullable();
            $table->string('company_size', 50)->nullable();

            $table->string('address_line_1')->nullable();
            $table->string('address_line_2')->nullable();
            $table->string('city', 100)->nullable();
            $table->string('state', 100)->nullable();
            $table->string('postal_code', 20)->nullable();
            $table->string('country', 100)->nullable();

            $table->foreignId('status_id')->nullable()->constrained('lead_statuses')->nullOnDelete();
            $table->foreignId('source_id')->nullable()->constrained('lead_sources')->nullOnDelete();
            $table->foreignId('pipeline_id')->nullable()->constrained('lead_pipelines')->nullOnDelete();
            $table->foreignId('pipeline_stage_id')->nullable()->constrained('lead_pipeline_stages')->nullOnDelete();

            $table->decimal('estimated_value', 15, 2)->nullable();
            $table->char('currency', 3)->default('INR');
            $table->unsignedTinyInteger('score')->default(0);
            $table->string('priority', 20)->default('medium');

            $table->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('converted_by')->nullable()->constrained('users')->nullOnDelete();

            $table->string('capture_method', 50)->default('manual');
            $table->string('external_id', 191)->nullable()->index();
            $table->string('landing_page', 2048)->nullable();
            $table->string('referrer', 2048)->nullable();
            $table->string('utm_source')->nullable();
            $table->string('utm_medium')->nullable();
            $table->string('utm_campaign')->nullable();
            $table->string('utm_term')->nullable();
            $table->string('utm_content')->nullable();

            $table->boolean('email_consent')->default(false);
            $table->boolean('sms_consent')->default(false);
            $table->timestamp('consent_at')->nullable();

            $table->timestamp('last_contacted_at')->nullable();
            $table->timestamp('next_follow_up_at')->nullable();
            $table->timestamp('converted_at')->nullable();
            $table->text('description')->nullable();
            $table->text('lost_reason')->nullable();
            $table->json('metadata')->nullable();

            $table->softDeletes();
            $table->timestamps();

            $table->index(['status_id', 'assigned_to']);
            $table->index(['source_id', 'created_at']);
            $table->index(['priority', 'created_at']);
            $table->index(['next_follow_up_at', 'assigned_to']);
            $table->index(['created_at', 'deleted_at']);
            $table->index(['capture_method', 'created_at']);
            $table->index(['converted_at']);
            $table->index(['utm_source', 'utm_campaign']);
        });

        /*
         * 6. Status history
         */
        Schema::create('lead_status_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lead_id')->constrained('leads')->cascadeOnDelete();
            $table->foreignId('from_status_id')->nullable()->constrained('lead_statuses')->nullOnDelete();
            $table->foreignId('to_status_id')->constrained('lead_statuses')->restrictOnDelete();
            $table->foreignId('changed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('remarks')->nullable();
            $table->timestamp('changed_at')->useCurrent();
            $table->timestamps();
            $table->index(['lead_id', 'changed_at']);
        });

        /*
         * 7. Tags
         */
        Schema::create('lead_tags', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('slug', 120)->unique();
            $table->string('color', 20)->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        /*
         * 8. Lead-tag pivot
         */
        Schema::create('lead_lead_tag', function (Blueprint $table) {
            $table->foreignId('lead_id')->constrained('leads')->cascadeOnDelete();
            $table->foreignId('lead_tag_id')->constrained('lead_tags')->cascadeOnDelete();
            $table->foreignId('added_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('created_at')->nullable();
            $table->primary(['lead_id', 'lead_tag_id']);
        });

        /*
         * 9. Notes
         */
        Schema::create('lead_notes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lead_id')->constrained('leads')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->text('body');
            $table->boolean('is_pinned')->default(false);
            $table->timestamps();
            $table->index(['lead_id', 'created_at']);
        });

        /*
         * 10. Activities
         */
        Schema::create('lead_activities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lead_id')->constrained('leads')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('type', 50);
            $table->string('subject', 191)->nullable();
            $table->text('description')->nullable();
            $table->string('outcome', 100)->nullable();
            $table->timestamp('occurred_at')->useCurrent();
            $table->unsignedInteger('duration_seconds')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamps();
            $table->index(['lead_id', 'occurred_at']);
            $table->index(['type', 'occurred_at']);
        });

        /*
         * 11. Tasks and follow-ups
         */
        Schema::create('lead_tasks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lead_id')->constrained('leads')->cascadeOnDelete();
            $table->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('title', 191);
            $table->text('description')->nullable();
            $table->string('type', 50)->default('follow_up');
            $table->string('priority', 20)->default('medium');
            $table->string('status', 30)->default('pending');
            $table->timestamp('due_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['assigned_to', 'status', 'due_at']);
            $table->index(['lead_id', 'due_at']);
        });

        /*
         * 12. CSV import batches
         */
        Schema::create('lead_imports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('original_filename', 255);
            $table->string('file_path', 1024)->nullable();
            $table->string('file_disk', 50)->default('local');
            $table->string('status', 30)->default('pending');
            $table->string('duplicate_action', 30)->default('skip');
            $table->unsignedInteger('total_rows')->default(0);
            $table->unsignedInteger('processed_rows')->default(0);
            $table->unsignedInteger('successful_rows')->default(0);
            $table->unsignedInteger('failed_rows')->default(0);
            $table->unsignedInteger('duplicate_rows')->default(0);
            $table->unsignedInteger('skipped_rows')->default(0);
            $table->json('column_mapping')->nullable();
            $table->json('options')->nullable();
            $table->text('error_message')->nullable();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
            $table->index(['status', 'created_at']);
            $table->index(['uploaded_by', 'created_at']);
        });

        /*
         * 13. CSV import rows
         */
        Schema::create('lead_import_rows', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lead_import_id')->constrained('lead_imports')->cascadeOnDelete();
            $table->unsignedInteger('row_number');
            $table->json('row_data')->nullable();
            $table->string('status', 30)->default('pending');
            $table->foreignId('lead_id')->nullable()->constrained('leads')->nullOnDelete();
            $table->json('validation_errors')->nullable();
            $table->text('error_message')->nullable();
            $table->timestamps();
            $table->unique(['lead_import_id', 'row_number']);
            $table->index(['lead_import_id', 'status']);
        });

        /*
         * 14. Capture forms
         */
        Schema::create('lead_capture_forms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('name', 191);
            $table->string('slug', 191)->unique();
            $table->text('description')->nullable();
            $table->string('success_message', 500)->nullable();
            $table->string('redirect_url', 2048)->nullable();
            $table->foreignId('default_status_id')->nullable()->constrained('lead_statuses')->nullOnDelete();
            $table->foreignId('default_source_id')->nullable()->constrained('lead_sources')->nullOnDelete();
            $table->foreignId('default_assignee_id')->nullable()->constrained('users')->nullOnDelete();
            $table->json('field_configuration')->nullable();
            $table->json('settings')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();
            $table->index(['is_active', 'created_at']);
        });

        /*
         * 15. Capture submissions
         */
        Schema::create('lead_capture_submissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('form_id')->nullable()->constrained('lead_capture_forms')->nullOnDelete();
            $table->foreignId('lead_id')->nullable()->constrained('leads')->nullOnDelete();
            $table->uuid('submission_uuid')->unique();
            $table->string('ip_hash', 64)->nullable();
            $table->string('user_agent', 1024)->nullable();
            $table->json('submitted_data')->nullable();
            $table->string('status', 30)->default('received');
            $table->text('error_message')->nullable();
            $table->timestamp('submitted_at')->useCurrent();
            $table->timestamps();
            $table->index(['form_id', 'submitted_at']);
            $table->index(['status', 'submitted_at']);
        });

        /*
         * 16. Custom field definitions
         */
        Schema::create('lead_custom_fields', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('key', 100)->unique();
            $table->string('type', 30)->default('text');
            $table->json('options')->nullable();
            $table->boolean('is_required')->default(false);
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        /*
         * 17. Custom field values
         */
        Schema::create('lead_custom_field_values', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lead_id')->constrained('leads')->cascadeOnDelete();
            $table->foreignId('custom_field_id')->constrained('lead_custom_fields')->cascadeOnDelete();
            $table->longText('value')->nullable();
            $table->timestamps();
            $table->unique(['lead_id', 'custom_field_id']);
        });

        /*
         * 18. Deals
         */
        Schema::create('lead_deals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lead_id')->constrained('leads')->cascadeOnDelete();
            $table->foreignId('pipeline_id')->nullable()->constrained('lead_pipelines')->nullOnDelete();
            $table->foreignId('stage_id')->nullable()->constrained('lead_pipeline_stages')->nullOnDelete();
            $table->foreignId('owner_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('title', 191);
            $table->text('description')->nullable();
            $table->decimal('amount', 15, 2)->default(0);
            $table->char('currency', 3)->default('INR');
            $table->decimal('probability', 5, 2)->default(0);
            $table->date('expected_close_date')->nullable();
            $table->timestamp('won_at')->nullable();
            $table->timestamp('lost_at')->nullable();
            $table->text('lost_reason')->nullable();
            $table->string('status', 30)->default('open');
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['owner_id', 'status']);
            $table->index(['expected_close_date', 'status']);
        });

        /*
         * 19. Attachments
         */
        Schema::create('lead_attachments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lead_id')->constrained('leads')->cascadeOnDelete();
            $table->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('disk', 50)->default('local');
            $table->string('path', 1024);
            $table->string('original_name', 255);
            $table->string('mime_type', 150)->nullable();
            $table->unsignedBigInteger('size_bytes')->default(0);
            $table->string('checksum', 64)->nullable();
            $table->text('description')->nullable();
            $table->timestamps();
            $table->index(['lead_id', 'created_at']);
        });

        /*
         * 20. Lead watchers
         */
        Schema::create('lead_watchers', function (Blueprint $table) {
            $table->foreignId('lead_id')->constrained('leads')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->timestamp('created_at')->nullable();
            $table->primary(['lead_id', 'user_id']);
        });

        /*
         * 21. Task comments
         */
        Schema::create('lead_tasks_comments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lead_task_id')->constrained('lead_tasks')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->text('body');
            $table->timestamps();
            $table->index(['lead_task_id', 'created_at']);
        });

        /*
         * 22. Workflows
         */
        Schema::create('lead_workflows', function (Blueprint $table) {
            $table->id();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('name', 191);
            $table->text('description')->nullable();
            $table->string('trigger_event', 100);
            $table->json('conditions')->nullable();
            $table->json('actions')->nullable();
            $table->boolean('is_active')->default(false);
            $table->unsignedInteger('version')->default(1);
            $table->timestamps();
            $table->softDeletes();
            $table->index(['trigger_event', 'is_active']);
        });

        /*
         * 23. Workflow runs
         */
        Schema::create('lead_workflow_runs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('workflow_id')->constrained('lead_workflows')->cascadeOnDelete();
            $table->foreignId('lead_id')->nullable()->constrained('leads')->nullOnDelete();
            $table->string('status', 30)->default('pending');
            $table->json('input_data')->nullable();
            $table->json('result_data')->nullable();
            $table->text('error_message')->nullable();
            $table->unsignedSmallInteger('attempts')->default(0);
            $table->timestamp('started_at')->nullable();
            $table->timestamp('finished_at')->nullable();
            $table->timestamps();
            $table->index(['status', 'created_at']);
            $table->index(['workflow_id', 'created_at']);
        });

        /*
         * 24. Reminders
         */
        Schema::create('lead_reminders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lead_id')->nullable()->constrained('leads')->cascadeOnDelete();
            $table->foreignId('task_id')->nullable()->constrained('lead_tasks')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('title', 191);
            $table->text('message')->nullable();
            $table->timestamp('remind_at');
            $table->timestamp('sent_at')->nullable();
            $table->string('channel', 30)->default('in_app');
            $table->string('status', 30)->default('pending');
            $table->timestamps();
            $table->index(['status', 'remind_at']);
            $table->index(['user_id', 'remind_at']);
        });

        /*
         * 25. Email logs
         */
        Schema::create('lead_email_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lead_id')->nullable()->constrained('leads')->nullOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('provider_message_id', 191)->nullable()->index();
            $table->string('from_email', 191)->nullable();
            $table->string('to_email', 191);
            $table->string('subject', 255)->nullable();
            $table->longText('body')->nullable();
            $table->string('status', 30)->default('queued');
            $table->text('failure_reason')->nullable();
            $table->timestamp('sent_at')->nullable();
            $table->timestamp('opened_at')->nullable();
            $table->timestamp('clicked_at')->nullable();
            $table->timestamps();
            $table->index(['lead_id', 'created_at']);
            $table->index(['status', 'created_at']);
        });

        /*
         * 26. Call logs
         */
        Schema::create('lead_call_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lead_id')->constrained('leads')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('direction', 20)->default('outbound');
            $table->string('phone_number', 30)->nullable();
            $table->string('outcome', 50)->nullable();
            $table->unsignedInteger('duration_seconds')->nullable();
            $table->text('notes')->nullable();
            $table->timestamp('called_at')->useCurrent();
            $table->string('provider_call_id', 191)->nullable();
            $table->timestamps();
            $table->index(['lead_id', 'called_at']);
            $table->index(['user_id', 'called_at']);
        });

        /*
         * 27. Webhooks
         */
        Schema::create('lead_webhooks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('name', 150);
            $table->text('endpoint_url');
            $table->text('secret_encrypted')->nullable();
            $table->json('events')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedSmallInteger('timeout_seconds')->default(10);
            $table->timestamps();
            $table->softDeletes();
        });

        /*
         * 28. Webhook deliveries
         */
        Schema::create('lead_webhook_deliveries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('webhook_id')->constrained('lead_webhooks')->cascadeOnDelete();
            $table->string('event_name', 100);
            $table->string('event_uuid', 36)->index();
            $table->json('payload')->nullable();
            $table->unsignedSmallInteger('attempt_number')->default(1);
            $table->unsignedSmallInteger('http_status')->nullable();
            $table->text('response_body')->nullable();
            $table->string('status', 30)->default('pending');
            $table->text('error_message')->nullable();
            $table->timestamp('next_attempt_at')->nullable();
            $table->timestamp('delivered_at')->nullable();
            $table->timestamps();
            $table->index(['webhook_id', 'status']);
            $table->index(['status', 'next_attempt_at']);
        });

        /*
         * 29. Audit logs
         */
        Schema::create('lead_audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lead_id')->nullable()->constrained('leads')->nullOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('action', 100);
            $table->string('entity_type', 100)->nullable();
            $table->unsignedBigInteger('entity_id')->nullable();
            $table->json('old_values')->nullable();
            $table->json('new_values')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->string('user_agent', 1024)->nullable();
            $table->timestamp('occurred_at')->useCurrent();
            $table->index(['lead_id', 'occurred_at']);
            $table->index(['user_id', 'occurred_at']);
            $table->index(['entity_type', 'entity_id']);
        });

        /*
         * 30. Saved filters
         */
        Schema::create('lead_saved_filters', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('name', 150);
            $table->json('filters');
            $table->boolean('is_shared')->default(false);
            $table->boolean('is_default')->default(false);
            $table->timestamps();
            $table->index(['user_id', 'is_default']);
        });

        /*
         * 31. Duplicate groups
         */
        Schema::create('lead_duplicate_groups', function (Blueprint $table) {
            $table->id();
            $table->string('fingerprint', 64)->index();
            $table->string('match_type', 30)->default('email_phone');
            $table->string('status', 30)->default('pending');
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->text('resolution_notes')->nullable();
            $table->timestamps();
            $table->index(['status', 'created_at']);
        });

        /*
         * 32. Duplicate group members
         */
        Schema::create('lead_duplicate_group_members', function (Blueprint $table) {
            $table->foreignId('duplicate_group_id')->constrained('lead_duplicate_groups')->cascadeOnDelete();
            $table->foreignId('lead_id')->constrained('leads')->cascadeOnDelete();
            $table->boolean('is_primary')->default(false);
            $table->timestamp('created_at')->nullable();
            $table->primary(['duplicate_group_id', 'lead_id']);
            $table->index(['lead_id']);
        });

        /*
         * 33. Merge histories
         */
        Schema::create('lead_merge_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('primary_lead_id')->nullable()->constrained('leads')->nullOnDelete();
            $table->unsignedBigInteger('merged_lead_id');
            $table->json('merged_snapshot')->nullable();
            $table->foreignId('merged_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('merged_at')->useCurrent();
            $table->text('reason')->nullable();
            $table->timestamps();
            $table->index(['primary_lead_id', 'merged_at']);
            $table->index(['merged_lead_id']);
        });

        /*
         * 34. Assignment rules
         */
        Schema::create('lead_assignment_rules', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150);
            $table->unsignedSmallInteger('priority')->default(100);
            $table->json('conditions')->nullable();
            $table->string('assignment_method', 30)->default('round_robin');
            $table->json('assignee_user_ids')->nullable();
            $table->foreignId('fallback_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->boolean('is_active')->default(true);
            $table->timestamp('last_assigned_at')->nullable();
            $table->unsignedBigInteger('last_assigned_user_id')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->index(['is_active', 'priority']);
        });

        /*
         * 35. SLA policies
         */
        Schema::create('lead_sla_policies', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150);
            $table->unsignedInteger('first_response_minutes')->default(60);
            $table->unsignedInteger('resolution_minutes')->nullable();
            $table->string('priority', 20)->nullable();
            $table->json('conditions')->nullable();
            $table->foreignId('escalate_to_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->boolean('business_hours_only')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->index(['is_active', 'priority']);
        });

        /*
         * 36. SLA tracking per lead
         */
        Schema::create('lead_sla_tracking', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lead_id')->constrained('leads')->cascadeOnDelete();
            $table->foreignId('sla_policy_id')->nullable()->constrained('lead_sla_policies')->nullOnDelete();
            $table->timestamp('response_due_at')->nullable();
            $table->timestamp('responded_at')->nullable();
            $table->timestamp('resolution_due_at')->nullable();
            $table->timestamp('resolved_at')->nullable();
            $table->string('status', 30)->default('on_track');
            $table->timestamp('escalated_at')->nullable();
            $table->timestamps();
            $table->index(['status', 'response_due_at']);
            $table->index(['lead_id', 'status']);
        });

        /*
         * 37. Consent records
         */
        Schema::create('lead_consent_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lead_id')->constrained('leads')->cascadeOnDelete();
            $table->string('channel', 30);
            $table->string('purpose', 100);
            $table->boolean('granted')->default(false);
            $table->string('collection_method', 50)->nullable();
            $table->string('source', 100)->nullable();
            $table->string('policy_version', 50)->nullable();
            $table->string('ip_hash', 64)->nullable();
            $table->timestamp('recorded_at')->useCurrent();
            $table->timestamp('withdrawn_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->index(['lead_id', 'channel', 'purpose']);
            $table->index(['granted', 'withdrawn_at']);
        });

        /*
         * 38. Default statuses and sources
         */
        $now = now();

        DB::table('lead_statuses')->insert([
            ['name' => 'New', 'slug' => 'new', 'color' => '#64748b', 'sort_order' => 1, 'is_default' => true, 'is_won' => false, 'is_lost' => false, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Contacted', 'slug' => 'contacted', 'color' => '#0ea5e9', 'sort_order' => 2, 'is_default' => false, 'is_won' => false, 'is_lost' => false, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Qualified', 'slug' => 'qualified', 'color' => '#8b5cf6', 'sort_order' => 3, 'is_default' => false, 'is_won' => false, 'is_lost' => false, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Proposal', 'slug' => 'proposal', 'color' => '#f59e0b', 'sort_order' => 4, 'is_default' => false, 'is_won' => false, 'is_lost' => false, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Won', 'slug' => 'won', 'color' => '#16a34a', 'sort_order' => 5, 'is_default' => false, 'is_won' => true, 'is_lost' => false, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Lost', 'slug' => 'lost', 'color' => '#dc2626', 'sort_order' => 6, 'is_default' => false, 'is_won' => false, 'is_lost' => true, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Spam', 'slug' => 'spam', 'color' => '#71717a', 'sort_order' => 7, 'is_default' => false, 'is_won' => false, 'is_lost' => true, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
        ]);

        DB::table('lead_sources')->insert([
            ['name' => 'Website', 'slug' => 'website', 'description' => 'Website lead capture', 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Manual', 'slug' => 'manual', 'description' => 'Manually created lead', 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'CSV Import', 'slug' => 'csv-import', 'description' => 'Imported from CSV', 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Referral', 'slug' => 'referral', 'description' => 'Referral lead', 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Social Media', 'slug' => 'social-media', 'description' => 'Social media campaign', 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
        ]);

        $pipelineId = DB::table('lead_pipelines')->insertGetId([
            'name' => 'Default Sales Pipeline',
            'slug' => 'default-sales-pipeline',
            'description' => 'Default lead sales pipeline',
            'is_default' => true,
            'is_active' => true,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        DB::table('lead_pipeline_stages')->insert([
            ['pipeline_id' => $pipelineId, 'name' => 'New', 'slug' => 'new', 'color' => '#64748b', 'sort_order' => 1, 'probability' => 10, 'is_won' => false, 'is_lost' => false, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['pipeline_id' => $pipelineId, 'name' => 'Qualified', 'slug' => 'qualified', 'color' => '#8b5cf6', 'sort_order' => 2, 'probability' => 30, 'is_won' => false, 'is_lost' => false, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['pipeline_id' => $pipelineId, 'name' => 'Proposal', 'slug' => 'proposal', 'color' => '#f59e0b', 'sort_order' => 3, 'probability' => 60, 'is_won' => false, 'is_lost' => false, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['pipeline_id' => $pipelineId, 'name' => 'Won', 'slug' => 'won', 'color' => '#16a34a', 'sort_order' => 4, 'probability' => 100, 'is_won' => true, 'is_lost' => false, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['pipeline_id' => $pipelineId, 'name' => 'Lost', 'slug' => 'lost', 'color' => '#dc2626', 'sort_order' => 5, 'probability' => 0, 'is_won' => false, 'is_lost' => true, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('lead_consent_records');
        Schema::dropIfExists('lead_sla_tracking');
        Schema::dropIfExists('lead_sla_policies');
        Schema::dropIfExists('lead_assignment_rules');
        Schema::dropIfExists('lead_merge_histories');
        Schema::dropIfExists('lead_duplicate_group_members');
        Schema::dropIfExists('lead_duplicate_groups');
        Schema::dropIfExists('lead_saved_filters');
        Schema::dropIfExists('lead_audit_logs');
        Schema::dropIfExists('lead_webhook_deliveries');
        Schema::dropIfExists('lead_webhooks');
        Schema::dropIfExists('lead_call_logs');
        Schema::dropIfExists('lead_email_logs');
        Schema::dropIfExists('lead_reminders');
        Schema::dropIfExists('lead_workflow_runs');
        Schema::dropIfExists('lead_workflows');
        Schema::dropIfExists('lead_tasks_comments');
        Schema::dropIfExists('lead_watchers');
        Schema::dropIfExists('lead_attachments');
        Schema::dropIfExists('lead_deals');
        Schema::dropIfExists('lead_custom_field_values');
        Schema::dropIfExists('lead_custom_fields');
        Schema::dropIfExists('lead_capture_submissions');
        Schema::dropIfExists('lead_capture_forms');
        Schema::dropIfExists('lead_import_rows');
        Schema::dropIfExists('lead_imports');
        Schema::dropIfExists('lead_tasks');
        Schema::dropIfExists('lead_activities');
        Schema::dropIfExists('lead_notes');
        Schema::dropIfExists('lead_lead_tag');
        Schema::dropIfExists('lead_tags');
        Schema::dropIfExists('lead_status_histories');
        Schema::dropIfExists('leads');
        Schema::dropIfExists('lead_sources');
        Schema::dropIfExists('lead_statuses');
        Schema::dropIfExists('lead_pipeline_stages');
        Schema::dropIfExists('lead_pipelines');
    }
};
