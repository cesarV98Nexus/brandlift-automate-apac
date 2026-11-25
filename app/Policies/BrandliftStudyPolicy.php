<?php

namespace App\Policies;

use App\Models\BrandliftStudy;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class BrandliftStudyPolicy
{
    /**
     * Determine whether the user can view the study details.
     */
    public function view(User $user, BrandliftStudy $brandliftStudy): Response
    {
        return $brandliftStudy->canBeAccessedBy($user)
            ? Response::allow()
            : Response::deny(__('No tienes permisos para ver este Brandlift.'));
    }

    /**
     * Determine whether the user can create studies (and their CM360/Drive resources) in the given market.
     */
    public function create(User $user, ?string $market = null): Response
    {
        return $user->hasMarket($market)
            ? Response::allow()
            : Response::deny(__('No tienes permisos para operar en el mercado seleccionado (:market).', ['market' => $market]));
    }

    /**
     * Determine whether the user can manage (edit, sync, share) the study.
     */
    public function update(User $user, BrandliftStudy $brandliftStudy): Response
    {
        return $brandliftStudy->canBeAccessedBy($user)
            ? Response::allow()
            : Response::deny(__('No tienes permisos para gestionar este Brandlift.'));
    }

    /**
     * Determine whether the user can delete the study and its Google Sheet.
     */
    public function delete(User $user, BrandliftStudy $brandliftStudy): Response
    {
        return $brandliftStudy->canBeAccessedBy($user)
            ? Response::allow()
            : Response::deny(__('No tienes permisos para eliminar este Brandlift.'));
    }
}
