<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('urgency')->default('normal'); // low, normal, high, critical
            $table->string('default_department')->default('Production');
            $table->timestamps();
        });

        Schema::create('inventory_items', function (Blueprint $table) {
            $table->id();
            $table->string('item_code')->unique();
            $table->string('part_number')->nullable()->index();
            $table->string('description');
            $table->string('uom', 32)->default('NOS');
            $table->string('specification')->nullable();
            $table->unsignedInteger('quantity_on_hand')->default(0);
            $table->unsignedInteger('quantity_reserved')->default(0);
            $table->timestamps();
        });

        Schema::create('bom_headers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->string('reference_number')->index();
            $table->unsignedInteger('version')->default(1);
            $table->string('original_filename');
            $table->string('stored_path');
            $table->string('format_detected', 32)->nullable(); // rev1, rev2, csv_template
            $table->string('processing_status')->default('pending'); // pending, parsing, parsed, processing, completed, failed
            $table->unsignedInteger('total_lines')->default(0);
            $table->unsignedInteger('processed_lines')->default(0);
            $table->text('failure_reason')->nullable();
            $table->json('metadata')->nullable();
            $table->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('uploaded_at');
            $table->timestamp('processed_at')->nullable();
            $table->timestamps();

            $table->unique(['project_id', 'reference_number', 'version']);
        });

        Schema::create('bom_line_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bom_header_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('line_number');
            $table->string('part_number')->nullable();
            $table->string('item_code')->nullable()->index();
            $table->string('description');
            $table->string('uom', 32)->default('NOS');
            $table->decimal('required_quantity', 12, 3);
            $table->text('specification')->nullable();
            $table->string('allocated_to')->nullable();
            $table->string('inventory_status')->default('pending'); // pending, in_stock, partial_stock, out_of_stock
            $table->decimal('available_quantity', 12, 3)->nullable();
            $table->decimal('allocated_quantity', 12, 3)->default(0);
            $table->decimal('shortfall_quantity', 12, 3)->default(0);
            $table->timestamps();

            $table->unique(['bom_header_id', 'line_number']);
        });

        Schema::create('purchase_intent_batches', function (Blueprint $table) {
            $table->id();
            $table->string('batch_number')->unique();
            $table->foreignId('bom_header_id')->constrained()->cascadeOnDelete();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('intent_count')->default(0);
            $table->timestamps();
        });

        Schema::create('purchase_intents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('purchase_intent_batch_id')->constrained()->cascadeOnDelete();
            $table->foreignId('bom_header_id')->constrained()->cascadeOnDelete();
            $table->foreignId('bom_line_item_id')->constrained()->cascadeOnDelete();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->string('bom_reference_number');
            $table->string('item_code')->nullable();
            $table->string('description');
            $table->text('specification')->nullable();
            $table->decimal('required_quantity', 12, 3);
            $table->decimal('available_quantity', 12, 3);
            $table->decimal('shortfall_quantity', 12, 3);
            $table->string('priority')->default('normal');
            $table->string('status')->default('pending'); // pending, acknowledged, po_raised
            $table->timestamp('raised_at');
            $table->timestamps();

            $table->index(['status', 'priority']);
        });

        Schema::create('material_allocations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bom_header_id')->constrained()->cascadeOnDelete();
            $table->foreignId('bom_line_item_id')->constrained()->cascadeOnDelete();
            $table->foreignId('inventory_item_id')->constrained()->cascadeOnDelete();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->string('item_code')->nullable();
            $table->string('description');
            $table->decimal('allocated_quantity', 12, 3);
            $table->string('allocated_to');
            $table->string('bom_reference_number');
            $table->string('allocated_by')->default('System – Auto');
            $table->timestamp('allocated_at');
            $table->timestamps();
        });

        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->string('action');
            $table->string('subject_type')->nullable();
            $table->unsignedBigInteger('subject_id')->nullable();
            $table->json('properties')->nullable();
            $table->foreignId('actor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('actor_name')->nullable();
            $table->timestamps();

            $table->index(['subject_type', 'subject_id']);
            $table->index('action');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('material_allocations');
        Schema::dropIfExists('purchase_intents');
        Schema::dropIfExists('purchase_intent_batches');
        Schema::dropIfExists('bom_line_items');
        Schema::dropIfExists('bom_headers');
        Schema::dropIfExists('inventory_items');
        Schema::dropIfExists('projects');
        Schema::dropIfExists('audit_logs');
    }
};
