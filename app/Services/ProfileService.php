<?php

namespace App\Services;

use App\Models\User;
use App\Support\ImageStorage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

/**
 * Profil & password milik akun yang login (UC-16, BR-010, BR-025).
 */
class ProfileService
{
    public function __construct(private readonly ImageStorage $images) {}

    /**
     * Kader hanya dapat mengubah nama & foto. Email hanya dapat diubah Admin untuk akunnya sendiri.
     */
    public function updateProfile(User $user, array $data, ?UploadedFile $avatar, bool $removeAvatar): User
    {
        $attributes = ['name' => $data['name']];

        if ($user->isAdmin() && isset($data['email'])) {
            $attributes['email'] = Str::lower(trim($data['email']));
        }

        if ($avatar) {
            $attributes['avatar_path'] = $this->images->replace($user->avatar_path, $avatar, 'avatars');
        } elseif ($removeAvatar) {
            $this->images->delete($user->avatar_path);
            $attributes['avatar_path'] = null;
        }

        $user->fill($attributes)->save();

        return $user;
    }

    public function updatePassword(User $user, string $newPassword): void
    {
        $user->forceFill(['password' => $newPassword])->save();
    }
}
