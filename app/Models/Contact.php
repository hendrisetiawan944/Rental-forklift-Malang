<?php

namespace App\Models;

use App\Models\Concerns\SchemaInspectable;
use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    use SchemaInspectable;

    protected $table = 'contacts';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'is_read' => 'boolean',
        ];
    }

    public function getFullNameAttribute(): string
    {
        return (string) $this->firstFilledAttribute(['full_name', 'name', 'sender_name'], 'Pengunjung');
    }

    public function getWhatsappAttribute(): string
    {
        return (string) $this->firstFilledAttribute(['whatsapp', 'phone', 'phone_number', 'contact_number'], '-');
    }

    public function getSubjectAttribute(): ?string
    {
        $val = $this->firstFilledAttribute(['subject', 'topic', 'title']);

        return $val !== null ? (string) $val : null;
    }

    public function getMessageAttribute(): string
    {
        return (string) $this->firstFilledAttribute(['message', 'content', 'body', 'notes'], '');
    }

    public function getIsReadAttribute(): bool
    {
        if (array_key_exists('is_read', $this->attributes)) {
            return (bool) $this->attributes['is_read'];
        }

        if (array_key_exists('status', $this->attributes)) {
            return in_array(strtolower((string) $this->attributes['status']), ['read', 'replied', 'done', 'closed'], true);
        }

        return false;
    }

    /**
     * @param  array{full_name: string, whatsapp: string, subject?: ?string, message: string}  $validated
     */
    public static function createFromRequest(array $validated, ?string $ipAddress = null): self
    {
        $columns = static::tableColumns();
        $payload = [];

        $nameCol = static::firstExistingColumn(['full_name', 'name', 'sender_name']);
        if ($nameCol !== null) {
            $payload[$nameCol] = $validated['full_name'];
        }

        $phoneCol = static::firstExistingColumn(['whatsapp', 'phone', 'phone_number', 'contact_number']);
        if ($phoneCol !== null) {
            $payload[$phoneCol] = $validated['whatsapp'];
        }

        $subjectCol = static::firstExistingColumn(['subject', 'topic', 'title']);
        if ($subjectCol !== null) {
            $payload[$subjectCol] = $validated['subject'] ?? 'Pertanyaan Umum';
        }

        $messageCol = static::firstExistingColumn(['message', 'content', 'body', 'notes']);
        if ($messageCol !== null) {
            $payload[$messageCol] = $validated['message'];
        }

        if (in_array('ip_address', $columns, true) && $ipAddress !== null) {
            $payload['ip_address'] = $ipAddress;
        }

        if (in_array('is_read', $columns, true)) {
            $payload['is_read'] = false;
        }

        if (in_array('status', $columns, true)) {
            $payload['status'] = 'new';
        }

        return static::create($payload);
    }
}
