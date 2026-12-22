<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        /*
        |--------------------------------------------------------------------------
        | Extend existing donors table
        |--------------------------------------------------------------------------
        */

        Schema::table('donors', function (Blueprint $table) {
            $table->string('donor_type')->nullable();
            $table->string('mapping_status')->default('prospect')->index();

            $table->string('country')->nullable();
            $table->string('city')->nullable();
            $table->string('website')->nullable();

            $table->string('contact_person')->nullable();
            $table->string('contact_designation')->nullable();
            $table->string('contact_email')->nullable();
            $table->string('contact_phone')->nullable();

            $table->text('funding_interests')->nullable();
            $table->text('geographical_focus')->nullable();

            $table->decimal('funding_minimum', 15, 2)->nullable();
            $table->decimal('funding_maximum', 15, 2)->nullable();
            $table->string('funding_currency', 3)->default('KES');

            $table->string('funding_cycle')->nullable();
            $table->text('application_method')->nullable();
            $table->text('eligibility_requirements')->nullable();

            $table->string('mapping_priority')->default('medium')->index();
            $table->unsignedTinyInteger('mapping_score')->default(0);

            $table->timestamp('last_contacted_at')->nullable();
            $table->timestamp('next_follow_up_at')->nullable()->index();

            $table->text('mapping_notes')->nullable();
        });

        /*
        |--------------------------------------------------------------------------
        | Donor team assignments
        |--------------------------------------------------------------------------
        */

        Schema::create('donor_user', function (Blueprint $table) {
            $table->id();

            $table->foreignId('donor_id')
                ->constrained('donors')
                ->cascadeOnDelete();

            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->string('role')->default('member');
            // lead, member, supervisor

            $table->foreignId('assigned_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('assigned_at')->nullable();

            $table->timestamps();

            $table->unique(['donor_id', 'user_id']);
            $table->index(['user_id', 'role']);
        });

        /*
        |--------------------------------------------------------------------------
        | Donor relationship communications
        |--------------------------------------------------------------------------
        */

        Schema::create('donor_communications', function (Blueprint $table) {
            $table->id();

            $table->foreignId('donor_id')
                ->constrained('donors')
                ->restrictOnDelete();

            $table->foreignId('recorded_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->string('channel');
            // email, phone, meeting, whatsapp, sms, video, letter, event, other

            $table->string('direction')->default('outgoing');
            // incoming, outgoing, internal

            $table->string('subject')->nullable();
            $table->longText('content');

            $table->text('outcome')->nullable();
            $table->text('commitments')->nullable();
            $table->text('next_actions')->nullable();

            $table->timestamp('communicated_at')->index();
            $table->timestamp('next_communication_at')->nullable()->index();

            $table->string('email_message_id')->nullable();
            $table->string('email_thread_id')->nullable();
            $table->string('provider')->nullable();

            $table->json('participants')->nullable();

            $table->timestamps();

            $table->index(['donor_id', 'communicated_at']);
        });

        /*
        |--------------------------------------------------------------------------
        | Donor tasks and follow-ups
        |--------------------------------------------------------------------------
        */

        Schema::create('donor_tasks', function (Blueprint $table) {
            $table->id();

            $table->foreignId('donor_id')
                ->constrained('donors')
                ->restrictOnDelete();

            $table->foreignId('communication_id')
                ->nullable()
                ->constrained('donor_communications')
                ->nullOnDelete();

            $table->foreignId('assigned_to')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->string('title');
            $table->longText('description')->nullable();

            $table->string('priority')->default('medium');
            // low, medium, high, urgent

            $table->string('status')->default('pending');
            // pending, in_progress, completed, cancelled

            $table->timestamp('due_at')->nullable()->index();
            $table->timestamp('remind_at')->nullable()->index();

            $table->timestamp('last_reminded_at')->nullable();
            $table->unsignedInteger('reminder_count')->default(0);

            $table->timestamp('completed_at')->nullable();
            $table->text('completion_notes')->nullable();

            $table->timestamps();

            $table->index(['assigned_to', 'status']);
            $table->index(['donor_id', 'status']);
        });

        /*
        |--------------------------------------------------------------------------
        | Donor engagement assessments
        |--------------------------------------------------------------------------
        */

        Schema::create('donor_engagement_assessments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('donor_id')
                ->constrained('donors')
                ->restrictOnDelete();

            $table->foreignId('assessed_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->unsignedTinyInteger('responsiveness')->default(0);
            $table->unsignedTinyInteger('programme_interest')->default(0);
            $table->unsignedTinyInteger('willingness_to_engage')->default(0);
            $table->unsignedTinyInteger('information_requests')->default(0);
            $table->unsignedTinyInteger('meeting_participation')->default(0);
            $table->unsignedTinyInteger('funding_alignment')->default(0);
            $table->unsignedTinyInteger('demonstrated_commitment')->default(0);

            $table->unsignedTinyInteger('total_score')->default(0)->index();

            $table->text('evidence')->nullable();
            $table->text('notes')->nullable();

            $table->timestamp('assessed_at')->nullable()->index();

            $table->timestamps();

            $table->index(['donor_id', 'assessed_at']);
        });

        /*
        |--------------------------------------------------------------------------
        | Donor funding opportunities
        |--------------------------------------------------------------------------
        */

        Schema::create('donor_funding_opportunities', function (Blueprint $table) {
            $table->id();

            $table->foreignId('donor_id')
                ->constrained('donors')
                ->restrictOnDelete();

            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->string('title');
            $table->string('programme')->nullable();

            $table->decimal('requested_amount', 15, 2)->nullable();
            $table->string('currency', 3)->default('KES');

            $table->string('status')->default('identified');
            // identified, researching, planned, submitted, shortlisted,
            // awarded, declined, withdrawn, closed

            $table->date('opening_date')->nullable();
            $table->date('deadline')->nullable()->index();

            $table->date('submission_date')->nullable();

            $table->decimal('awarded_amount', 15, 2)->nullable();

            $table->text('requirements')->nullable();
            $table->text('notes')->nullable();

            $table->timestamps();

            $table->index(['donor_id', 'status']);
        });

        /*
        |--------------------------------------------------------------------------
        | Donor documents
        |--------------------------------------------------------------------------
        */

        Schema::create('donor_documents', function (Blueprint $table) {
            $table->id();

            $table->foreignId('donor_id')
                ->constrained('donors')
                ->restrictOnDelete();

            $table->foreignId('uploaded_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->foreignId('opportunity_id')
                ->nullable()
                ->constrained('donor_funding_opportunities')
                ->nullOnDelete();

            $table->string('title');
            $table->string('category')->nullable();

            $table->string('original_filename');
            $table->string('file_path');
            $table->string('mime_type')->nullable();
            $table->unsignedBigInteger('file_size')->nullable();

            $table->text('description')->nullable();

            $table->timestamps();

            $table->index(['donor_id', 'category']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('donor_documents');
        Schema::dropIfExists('donor_funding_opportunities');
        Schema::dropIfExists('donor_engagement_assessments');
        Schema::dropIfExists('donor_tasks');
        Schema::dropIfExists('donor_communications');
        Schema::dropIfExists('donor_user');

        Schema::table('donors', function (Blueprint $table) {
            $table->dropIndex(['mapping_status']);
            $table->dropIndex(['mapping_priority']);
            $table->dropIndex(['next_follow_up_at']);

            $table->dropColumn([
                'donor_type',
                'mapping_status',
                'country',
                'city',
                'website',
                'contact_person',
                'contact_designation',
                'contact_email',
                'contact_phone',
                'funding_interests',
                'geographical_focus',
                'funding_minimum',
                'funding_maximum',
                'funding_currency',
                'funding_cycle',
                'application_method',
                'eligibility_requirements',
                'mapping_priority',
                'mapping_score',
                'last_contacted_at',
                'next_follow_up_at',
                'mapping_notes',
            ]);
        });
    }
};
