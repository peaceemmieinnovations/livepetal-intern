<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  Schema::create('email_preferences', function (Blueprint $table) {
   $table->id(); $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
   $table->boolean('course_updates')->default(true); $table->boolean('quiz_results')->default(true);
   $table->boolean('certificates')->default(true); $table->boolean('weekly_digest')->default(true);
   $table->boolean('newsletter')->default(true); $table->timestamps();
  });
  Schema::create('newsletter_subscribers', function (Blueprint $table) {
   $table->id(); $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
   $table->string('name')->nullable(); $table->string('email')->unique();
   $table->string('status')->default('subscribed')->index(); $table->string('source')->default('website');
   $table->string('token', 80)->unique(); $table->timestamp('subscribed_at')->nullable();
   $table->timestamp('unsubscribed_at')->nullable(); $table->timestamps();
  });
  Schema::create('newsletter_campaigns', function (Blueprint $table) {
   $table->id(); $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
   $table->string('subject'); $table->string('preheader')->nullable(); $table->string('heading');
   $table->longText('body'); $table->string('cta_label')->nullable(); $table->string('cta_url')->nullable();
   $table->string('audience')->default('subscribers'); $table->string('status')->default('draft')->index();
   $table->timestamp('scheduled_at')->nullable(); $table->timestamp('queued_at')->nullable(); $table->timestamp('sent_at')->nullable();
   $table->unsignedInteger('recipients_count')->default(0); $table->unsignedInteger('sent_count')->default(0);
   $table->unsignedInteger('failed_count')->default(0); $table->timestamps();
  });
  Schema::create('newsletter_deliveries', function (Blueprint $table) {
   $table->id(); $table->foreignId('newsletter_campaign_id')->constrained()->cascadeOnDelete();
   $table->foreignId('newsletter_subscriber_id')->constrained()->cascadeOnDelete();
   $table->string('status')->default('queued')->index(); $table->timestamp('sent_at')->nullable();
   $table->text('error')->nullable(); $table->timestamps();
   $table->unique(['newsletter_campaign_id','newsletter_subscriber_id']);
  });
  Schema::create('email_automation_logs', function (Blueprint $table) {
   $table->id(); $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
   $table->string('email'); $table->string('event')->index(); $table->string('dedupe_key')->unique();
   $table->json('metadata')->nullable(); $table->timestamp('queued_at')->nullable(); $table->timestamps();
  });
 }
 public function down(): void {
  Schema::dropIfExists('email_automation_logs'); Schema::dropIfExists('newsletter_deliveries');
  Schema::dropIfExists('newsletter_campaigns'); Schema::dropIfExists('newsletter_subscribers');
  Schema::dropIfExists('email_preferences');
 }
};
