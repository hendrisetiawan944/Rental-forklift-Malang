<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('contact_messages')) {
            Schema::create('contact_messages', function (Blueprint $table) {
                $table->id();
                $table->string('full_name');
                $table->string('whatsapp', 50);
                $table->string('subject')->nullable();
                $table->text('message');
                $table->boolean('is_read')->default(false)->index();
                $table->string('ip_address', 45)->nullable();
                $table->timestamps();
            });
        }

        if (Schema::hasTable('contacts')) {
            $existingIds = DB::table('contact_messages')->pluck('id')->all();

            DB::table('contacts')
                ->when($existingIds !== [], fn ($query) => $query->whereNotIn('id', $existingIds))
                ->orderBy('id')
                ->chunk(200, function ($contacts) {
                    foreach ($contacts as $contact) {
                        DB::table('contact_messages')->insertOrIgnore([
                            'id' => $contact->id,
                            'full_name' => $contact->full_name,
                            'whatsapp' => $contact->whatsapp,
                            'subject' => $contact->subject,
                            'message' => $contact->message,
                            'is_read' => $contact->is_read,
                            'ip_address' => $contact->ip_address,
                            'created_at' => $contact->created_at,
                            'updated_at' => $contact->updated_at,
                        ]);
                    }
                });
        }
    }

    public function down(): void
    {
        // Keep production messages intact during rollback.
    }
};
