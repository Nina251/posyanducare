<?php

namespace App\Services;

use App\Enums\UserRole;
use App\Models\Posyandu;
use App\Models\User;
use App\Repositories\UserRepository;
use App\Support\ImageStorage;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Pengelolaan akun Kader oleh Admin (UC-12). role selalu 'kader', ditetapkan server.
 */
class KaderService
{
    public function __construct(
        private readonly UserRepository $users,
        private readonly ActivityLogService $activity,
        private readonly ImageStorage $images,
    ) {}

    public function paginate(array $filters): LengthAwarePaginator
    {
        return $this->users->paginateKaders($filters, config('posyanducare.per_page.admin'));
    }

    public function create(array $data, User $actor): User
    {
        return DB::transaction(function () use ($data, $actor) {
            $kader = $this->users->create([
                'name' => $data['name'],
                'email' => Str::lower(trim($data['email'])),
                'password' => $data['password'],
                'role' => UserRole::Kader,
                'posyandu_id' => (int) $data['posyandu_id'],
                'is_active' => (bool) $data['is_active'],
            ]);

            $posyandu = Posyandu::query()->findOrFail($kader->posyandu_id);
            $this->activity->record($actor, 'created', 'kader', $kader->id, "membuat akun kader {$kader->name} untuk {$posyandu->name}", $posyandu->id);

            return $kader;
        });
    }

    public function update(User $kader, array $data, User $actor): User
    {
        return DB::transaction(function () use ($kader, $data, $actor) {
            $oldPosyanduId = $kader->posyandu_id;
            $wasActive = $kader->is_active;

            $attributes = [
                'name' => $data['name'],
                'email' => Str::lower(trim($data['email'])),
                'posyandu_id' => (int) $data['posyandu_id'],
                'is_active' => (bool) $data['is_active'],
            ];

            if (filled($data['password'] ?? null)) {
                $attributes['password'] = $data['password'];
            }

            $this->users->update($kader, $attributes);

            if ($oldPosyanduId !== $kader->posyandu_id) {
                $target = Posyandu::query()->findOrFail($kader->posyandu_id);
                $this->activity->record($actor, 'reassigned', 'kader', $kader->id, "memindahkan penugasan {$kader->name} ke {$target->name}", $target->id);
            }

            if ($wasActive !== $kader->is_active) {
                $verb = $kader->is_active ? 'mengaktifkan' : 'menonaktifkan';
                $this->activity->record($actor, $kader->is_active ? 'activated' : 'deactivated', 'kader', $kader->id, "{$verb} akun kader {$kader->name}", $kader->posyandu_id);
            } elseif ($oldPosyanduId === $kader->posyandu_id) {
                $this->activity->record($actor, 'updated', 'kader', $kader->id, "memperbarui akun kader {$kader->name}", $kader->posyandu_id);
            }

            return $kader;
        });
    }

    /** BR-021: jadwal/layanan buatan kader tetap ada (FK SET NULL). */
    public function delete(User $kader, User $actor): void
    {
        DB::transaction(function () use ($kader, $actor) {
            $name = $kader->name;
            $id = $kader->id;
            $posyanduId = $kader->posyandu_id;
            $avatar = $kader->avatar_path;

            $this->users->delete($kader);
            $this->images->delete($avatar);

            $this->activity->record($actor, 'deleted', 'kader', $id, "menghapus akun kader {$name}", $posyanduId);
        });
    }
}
