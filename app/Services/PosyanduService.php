<?php

namespace App\Services;

use App\Exceptions\BusinessRuleException;
use App\Models\Posyandu;
use App\Models\User;
use App\Repositories\PosyanduRepository;
use App\Support\ImageStorage;
use App\Support\SlugGenerator;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class PosyanduService
{
    public function __construct(
        private readonly PosyanduRepository $posyandus,
        private readonly ActivityLogService $activity,
        private readonly ImageStorage $images,
        private readonly SlugGenerator $slugs,
    ) {}

    public function paginate(array $filters): LengthAwarePaginator
    {
        return $this->posyandus->paginateForAdmin($filters, config('posyanducare.per_page.admin'));
    }

    /** Pilihan Posyandu untuk dropdown form & filter (id, name). */
    public function options(bool $onlyActive = false): Collection
    {
        return $this->posyandus->options($onlyActive);
    }

    public function create(array $data, ?UploadedFile $photo, User $actor): Posyandu
    {
        return DB::transaction(function () use ($data, $photo, $actor) {
            $data['slug'] = $this->slugs->unique($data['name'], fn (string $s) => $this->posyandus->slugExists($s));

            if ($photo) {
                $data['photo_path'] = $this->images->store($photo, 'posyandu-photos');
            }

            $posyandu = $this->posyandus->create($data);

            $this->activity->record($actor, 'created', 'posyandu', $posyandu->id, "menambahkan {$posyandu->name}", $posyandu->id);

            return $posyandu;
        });
    }

    public function update(Posyandu $posyandu, array $data, ?UploadedFile $photo, bool $removePhoto, User $actor): Posyandu
    {
        return DB::transaction(function () use ($posyandu, $data, $photo, $removePhoto, $actor) {
            $wasActive = $posyandu->is_active;

            if ($data['name'] !== $posyandu->name) {
                $data['slug'] = $this->slugs->unique($data['name'], fn (string $s) => $this->posyandus->slugExists($s, $posyandu->id));
            }

            if ($photo) {
                $data['photo_path'] = $this->images->replace($posyandu->photo_path, $photo, 'posyandu-photos');
            } elseif ($removePhoto) {
                $this->images->delete($posyandu->photo_path);
                $data['photo_path'] = null;
            }

            $this->posyandus->update($posyandu, $data);

            [$action, $verb] = match (true) {
                $wasActive && ! $posyandu->is_active => ['deactivated', 'menonaktifkan'],
                ! $wasActive && $posyandu->is_active => ['activated', 'mengaktifkan'],
                default => ['updated', 'memperbarui data'],
            };
            $this->activity->record($actor, $action, 'posyandu', $posyandu->id, "{$verb} {$posyandu->name}", $posyandu->id);

            return $posyandu;
        });
    }

    /**
     * BR-020: hapus hanya bila tidak ada Kader, jadwal, dan layanan.
     *
     * @throws BusinessRuleException
     */
    public function delete(Posyandu $posyandu, User $actor): void
    {
        if ($this->posyandus->hasDependents($posyandu)) {
            throw new BusinessRuleException(
                "{$posyandu->name} masih memiliki kader, jadwal, atau layanan sehingga tidak dapat dihapus. Nonaktifkan Posyandu ini agar tidak tampil di situs publik."
            );
        }

        DB::transaction(function () use ($posyandu, $actor) {
            $name = $posyandu->name;
            $id = $posyandu->id;
            $photo = $posyandu->photo_path;

            $this->posyandus->delete($posyandu);
            $this->images->delete($photo);

            $this->activity->record($actor, 'deleted', 'posyandu', $id, "menghapus {$name}");
        });
    }
}
