<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            // Mantém o valor cobrado mesmo que o preço do serviço mude no futuro.
            $table->decimal('price', 10, 2)->nullable()->after('service_id');

            $table->timestamp('confirmation_email_sent_at')->nullable();
            $table->timestamp('confirmation_whatsapp_sent_at')->nullable();

            // Impede que o Scheduler coloque o mesmo lembrete na fila mais de uma vez.
            $table->timestamp('reminder_queued_at')->nullable()->index();
            $table->timestamp('reminder_sent_at')->nullable();

            $table->text('email_error')->nullable();
            $table->text('whatsapp_error')->nullable();
            $table->text('reminder_error')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            $table->dropIndex(['reminder_queued_at']);
            $table->dropColumn([
                'price',
                'confirmation_email_sent_at',
                'confirmation_whatsapp_sent_at',
                'reminder_queued_at',
                'reminder_sent_at',
                'email_error',
                'whatsapp_error',
                'reminder_error',
            ]);
        });
    }
};
