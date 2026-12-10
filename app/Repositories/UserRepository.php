<?php

namespace App\Repositories;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

class UserRepository
{
    /**
     * @param  array{search?: string|null, posyandu_id?: int|string|null, status?: string|null}  $filters
     */
    public function paginateKaders(array $filters, int $perPage): LengthAwarePaginator
    {
        return User::query()
            ->kader()
            ->with('posyandu:id,name')
            ->when($filters['search'] ?? null, fn (Builder $q, string $s) => $q->where(function (Builder $q) use ($s) {
                $like = '%'.addcslashes($s, '\\%_').'%';
                $q->where('name', 'like', $like)->orWhere('email', 'like', $like);
            }))
            ->when($filters['posyandu_id'] ?? null, fn (Builder $q, $id) => $q->where('posyandu_id', (int) $id))
            ->when(($filters['status'] ?? null) === 'aktif', fn (Builder $q) => $q->where('is_active', true))
            ->when(($filters['status'] ?? null) === 'nonaktif', fn (Builder $q) => $q->where('is_active', false))
            ->orderBy('name')
            ->paginate($perPage)
            ->withQueryString();
    }

    public function create(array $attributes): User
    {
        $user = new User;
        $user->forceFill($attributes)->save();

        return $user;
    }

    /** forceFill dipakai karena kolom role/posyandu/is_active tidak fillable (NFR-SEC-007). */
    public function update(User $user, array $attributes): User
    {
        $user->forceFill($attributes)->save();

        return $user;
    }

    public function delete(User $user): void
    {
        $user->delete();
    }

    /** @return array{total: int, active: int} */
    public function countKaders(): array
    {
        return [
            'total' => User::query()->kader()->count(),
            'active' => User::query()->kader()->where('is_active', true)->count(),
        ];
    }

    public function isKader(User $user): bool
    {
        return $user->role === UserRole::Kader;
    }
}
