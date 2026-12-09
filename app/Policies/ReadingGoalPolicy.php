<?php

namespace App\Policies;

use App\Models\ReadingGoal;
use App\Models\User;

class ReadingGoalPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, ReadingGoal $readingGoal): bool
    {
        return $user->id === $readingGoal->user_id;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, ReadingGoal $readingGoal): bool
    {
        return $user->id === $readingGoal->user_id;
    }

    public function delete(User $user, ReadingGoal $readingGoal): bool
    {
        return $user->id === $readingGoal->user_id;
    }
}