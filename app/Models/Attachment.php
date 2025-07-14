<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class Attachment extends Model
{
    use HasFactory;

    protected $fillable = [
        'voyage_id',
        'user_id',
        'type',
        'original_name',
        'file_path',
        'file_type',
        'file_size',
    ];

    // Constants for attachment types
    const TYPE_ATTRIBUTION = 'attribution';
    const TYPE_DECROCHAGE = 'decrochage';
    const TYPE_RECEPTION_CMR = 'reception_cmr';

    // Relationships
    public function voyage(): BelongsTo
    {
        return $this->belongsTo(Voyage::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Store new attachment
    public static function storeFile(
        UploadedFile $file,
        string $type,
        string $voyageId,
        int $userId
    ): self {
        // Generate unique file path
        $path = $file->store("voyages/{$voyageId}/{$type}", 's3');

        // Create attachment record
        return self::create([
            'voyage_id' => $voyageId,
            'user_id' => $userId,
            'type' => $type,
            'original_name' => $file->getClientOriginalName(),
            'file_path' => $path,
            'file_type' => $file->getMimeType(),
            'file_size' => $file->getSize(),
        ]);
    }

    // Get download URL (with expiration)
    public function getDownloadUrl(int $expiresInMinutes = 60): string
    {
        return Storage::disk('s3')->temporaryUrl(
            $this->file_path,
            now()->addMinutes($expiresInMinutes)
        );
    }

    // Delete file from storage when model is deleted
    protected static function booted()
    {
        static::deleting(function (self $attachment) {
            Storage::disk('s3')->delete($attachment->file_path);
        });
    }

    // Scopes for filtering
    public function scopeByType($query, string $type)
    {
        return $query->where('type', $type);
    }

    public function scopeByVoyage($query, string $voyageId)
    {
        return $query->where('voyage_id', $voyageId);
    }

    public function scopeRecent($query)
    {
        return $query->orderBy('created_at', 'desc');
    }

    // Helper methods for type checking
    public function isAttribution(): bool
    {
        return $this->type === self::TYPE_ATTRIBUTION;
    }

    public function isDecrochage(): bool
    {
        return $this->type === self::TYPE_DECROCHAGE;
    }

    public function isReceptionCmr(): bool
    {
        return $this->type === self::TYPE_RECEPTION_CMR;
    }

    // Get human-readable file size
    public function getHumanFileSizeAttribute(): string
    {
        $bytes = $this->file_size;
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        
        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);
        
        return round($bytes / pow(1024, $pow), 2) . ' ' . $units[$pow];
    }
}
