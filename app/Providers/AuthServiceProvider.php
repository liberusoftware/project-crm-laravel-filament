<?php

declare(strict_types=1);

namespace App\Providers;

use App\Models\User;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;
use Liberu\CRM\Core\Models\CrmContact;
use Liberu\CRM\Core\Policies\ContactPolicy;
use Liberu\CRM\Core\Policies\LeadPolicy;
use Liberu\CRM\LeadCapture\Models\Lead;
use Liberu\Foundation\Organizations\Models\Team;
use Liberu\Foundation\Organizations\Policies\TeamPolicy;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        CrmContact::class => ContactPolicy::class,
        Lead::class => LeadPolicy::class,
        Team::class => TeamPolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        Gate::before(fn (User $user): ?bool => $user->isSuperAdmin() ? true : null);
    }
}
