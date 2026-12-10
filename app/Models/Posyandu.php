<?php

namespace App\Models;

use App\Enums\PublicationStatus;
use App\Enums\ScheduleStatus;
use App\Enums\UserRole;
use Database\Factories\PosyanduFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * @property int $id
 * @property string $name
 * @property string $slug
 * @property bool $is_active
 */
class Posyandu extends Model
{
    /** @use HasFactory<PosyanduFactory> */
    use HasFactory;

    protected $table = 'posyandus';

    /**
     * slug dihasilkan oleh service; is_active diisi melalui Form Request admin.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'slug',
        'description',
        'province',
        'city',
        'district',
        'village',
        'address',
        'activity_location',
        'contact_email',
        'additional_info',
        'photo_path',
        'latitude',
        'longitude',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
        ];
    }

    /** Akun Kader yang ditugaskan ke Posyandu ini. */
    public function kaders(): HasMany
    {
        return $this->hasMany(User::class)->where('role', UserRole::Kader->value);
    }

    public function schedules(): HasMany
    {
        return $this->hasMany(Schedule::class);
    }

    public function services(): HasMany
    {
        return $this->hasMany(Service::class);
    }

    /** Jadwal terbit berikutnya (kartu "Jadwal berikutnya" di Cari Posyandu). */
    public function nextPublicSchedule(): HasOne
    {
        return $this->hasOne(Schedule::class)->ofMany(
            ['date' => 'min', 'id' => 'min'],
            function (Builder $query) {
                $query->where('publication_status', PublicationStatus::Published->value)
                    ->where('status', ScheduleStatus::Upcoming->value)
                    ->whereDate('date', '>=', today());
            }
        );
    }

    public function activityLogs(): HasMany
    {
        return $this->hasMany(ActivityLog::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /** "Kel. Merjosari, Kec. Lowokwaru, Kota Malang" */
    public function regionLabel(): string
    {
        return "Kel. {$this->village}, Kec. {$this->district}, {$this->city}";
    }
}
