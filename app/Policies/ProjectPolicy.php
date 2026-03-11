<?php

namespace App\Policies;

use App\Models\Project;
use App\Models\User;

class ProjectPolicy
{
    /**
     * Only admins can approve/reject projects.
     */
    public function approve(User $user, Project $project): bool
    {
        return $user->isAdmin();
    }

    /**
     * Bulk actions are admin-only.
     */
    public function bulkAction(User $user): bool
    {
        return $user->isAdmin();
    }

    /**
     * Users can view their own projects; admins can view all.
     */
    public function view(User $user, Project $project): bool
    {
        return $user->isAdmin() || $project->user_id === $user->id;
    }

    /**
     * Any authenticated user can submit.
     */
    public function create(User $user): bool
    {
        return true;
    }
}
