<?php

declare(strict_types=1);

namespace Liberu\CRM\Core;

use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Liberu\CRM\AutomationPack\Models\Workflow;
use Liberu\CRM\AutomationPack\Models\WorkflowAction;
use Liberu\CRM\AutomationPack\Models\WorkflowCondition;
use Liberu\CRM\AutomationPack\Models\WorkflowTrigger;
use Liberu\CRM\ChatAndBots\Models\Chatbot;
use Liberu\CRM\Core\Contracts\RecordRepository;
use Liberu\CRM\Core\Http\Controllers\ReportController;
use Liberu\CRM\Core\Http\Livewire\Dashboard;
use Liberu\CRM\Core\Http\Livewire\ReportCustomizer;
use Liberu\CRM\Core\Http\Livewire\Widgets\Stats;
use Liberu\CRM\Core\Http\Livewire\Widgets\Tasks;
use Liberu\CRM\Core\Models\AuditLog;
use Liberu\CRM\Core\Models\Contact;
use Liberu\CRM\Core\Models\CrmContact;
use Liberu\CRM\Core\Models\CustomField;
use Liberu\CRM\Core\Models\DashboardWidget;
use Liberu\CRM\Core\Models\ReportBuilder;
use Liberu\CRM\Core\Models\Tag;
use Liberu\CRM\Core\Policies\ContactPolicy;
use Liberu\CRM\Core\Services\CrmTeamAuditLogger;
use Liberu\CRM\Core\Services\EloquentRecordRepository;
use Liberu\CRM\EmailProductivity\Models\EmailTemplate;
use Liberu\CRM\Knowledge\Models\KnowledgeBaseArticle;
use Liberu\CRM\SalesPipelines\Models\Pipeline;
use Liberu\CRM\SalesPipelines\Models\Stage;
use Liberu\CRM\WhiteLabel\Models\Menu;
use Liberu\Foundation\Organizations\Contracts\TeamAuditLogger;
use Liberu\Foundation\Organizations\Models\Team;
use Livewire\Livewire;

final class CRMCoreServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(RecordRepository::class, EloquentRecordRepository::class);
        $this->app->bind(TeamAuditLogger::class, CrmTeamAuditLogger::class);

        $aliases = [
            'Liberu\\Analytics\\Core\\Models\\DashboardWidget' => DashboardWidget::class,
            'Liberu\\Analytics\\Core\\Models\\ReportBuilder' => ReportBuilder::class,
            'Liberu\\Analytics\\Core\\Http\\Controllers\\ReportController' => ReportController::class,
            'Liberu\\Analytics\\Core\\Http\\Livewire\\Dashboard' => Dashboard::class,
            'Liberu\\Analytics\\Core\\Http\\Livewire\\ReportCustomizer' => ReportCustomizer::class,
            'Liberu\\Analytics\\Core\\Http\\Livewire\\Widgets\\Stats' => Stats::class,
            'Liberu\\Analytics\\Core\\Http\\Livewire\\Widgets\\Tasks' => Tasks::class,
        ];

        foreach ($aliases as $alias => $target) {
            if (! class_exists($alias, false)) {
                class_alias($target, $alias);
            }
        }
    }

    public function boot(): void
    {
        $this->loadMigrationsFrom(__DIR__.'/../database/migrations');

        Gate::policy(CrmContact::class, ContactPolicy::class);

        if (class_exists(Livewire::class)) {
            Livewire::component('dashboard', Dashboard::class);
            Livewire::component('report-customizer', ReportCustomizer::class);
            Livewire::component('widgets.stats', Stats::class);
            Livewire::component('widgets.tasks', Tasks::class);
        }

        Team::resolveRelationUsing('contacts', fn (Team $team) => $team->hasMany(Contact::class));

        $config = $this->app['config'];

        if ($config->get('organizations-teams.audit_log_model') === null) {
            $config->set('organizations-teams.audit_log_model', AuditLog::class);
        }

        if ($config->get('organizations-teams.cloneable_models', []) === []) {
            $config->set('organizations-teams.cloneable_models', [
                Pipeline::class,
                Stage::class,
                Workflow::class,
                WorkflowAction::class,
                WorkflowCondition::class,
                WorkflowTrigger::class,
                EmailTemplate::class,
                CustomField::class,
                Tag::class,
                KnowledgeBaseArticle::class,
                Chatbot::class,
                ReportBuilder::class,
                Menu::class,
            ]);
        }

        if ($config->get('organizations-teams.clone_fk_edges', []) === []) {
            $config->set('organizations-teams.clone_fk_edges', [
                Stage::class => ['pipeline_id' => Pipeline::class],
                WorkflowAction::class => ['workflow_id' => Workflow::class],
                WorkflowCondition::class => ['workflow_action_id' => WorkflowAction::class],
                WorkflowTrigger::class => ['workflow_id' => Workflow::class],
                Menu::class => ['parent_id' => Menu::class],
            ]);
        }
    }
}
