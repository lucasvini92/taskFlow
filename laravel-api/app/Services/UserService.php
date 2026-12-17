<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

class UserService
{
    /**
     * @return Collection<int, User>
     */
    public function list(): Collection
    {
        return User::query()->orderBy('id')->get();
    }

    /**
     * @param array{name: string, email: string, password: string} $data
     */
    public function create(array $data): User
    {
        return User::query()->create($data);
    }

    /**
     * @param array{name?: string, email?: string, password?: string} $data
     */
    public function update(int $id, array $data): User
    {
        $user = User::query()->findOrFail($id);
        $user->fill($data);
        $user->save();

        return $user->refresh();
    }

    public function delete(int $id): void
    {
        User::query()->findOrFail($id)->delete();
    }
}
