<?php

use Illuminate\Database\Schema\Blueprint;

require_once __DIR__.'/support/ReconstructedMigration.php';

return new class extends ReconstructedMigration
{
    /**
     * REVIEW: bank_id and transaction_id appear only in Expense::$fillable. The
     * project has no bank or transaction model, so they have no foreign key.
     */
    public function up(): void
    {
        $this->createIfMissing('expenses', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->date('date');
            $table->decimal('by_employee_or_office', 15, 2); // the expense amount, despite its name
            $table->text('details')->nullable();
            $table->string('attachment')->nullable();
            $table->unsignedBigInteger('bank_id')->nullable();
            $table->unsignedBigInteger('transaction_id')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        $this->dropIfReconstructed('expenses');
    }
};
