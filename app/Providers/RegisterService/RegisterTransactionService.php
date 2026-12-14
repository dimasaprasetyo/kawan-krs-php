<?php

namespace App\Providers\RegisterService;

use App\Services\Transaction\AdvisingNote\StoreAdvisingNoteService;
use App\Services\Transaction\ApproveStudyPlanService;
use App\Services\Transaction\CreateAdvisingNoteService;
use App\Services\Transaction\CreateGradeHistoryService;
use App\Services\Transaction\FinalizeStudyPlanService;
use App\Services\Transaction\GradeHistory\DeleteGradeHistoryService;
use App\Services\Transaction\GradeHistory\StoreGradeHistoryService;
use App\Services\Transaction\RemoveGradeHistoryService;
use App\Services\Transaction\SelectStudyPlanService;
use App\Services\Transaction\StudyPlan\StoreStudyPlanService;
use App\Services\Transaction\StudyPlan\UpdateStudyPlanService;
use App\Services\Transaction\StudyPlanItem\AddStudyPlanItemService;
use App\Services\Transaction\StudyPlanItem\RemoveStudyPlanItemService;
use Illuminate\Support\ServiceProvider;

class RegisterTransactionService extends ServiceProvider
{
    public function register(): void
    {
        $services = [
            StoreGradeHistoryService::class,
            DeleteGradeHistoryService::class,
            StoreStudyPlanService::class,
            UpdateStudyPlanService::class,
            AddStudyPlanItemService::class,
            RemoveStudyPlanItemService::class,
            StoreAdvisingNoteService::class,
            CreateGradeHistoryService::class,
            RemoveGradeHistoryService::class,
            SelectStudyPlanService::class,
            FinalizeStudyPlanService::class,
            ApproveStudyPlanService::class,
            CreateAdvisingNoteService::class,
        ];

        foreach ($services as $service) {
            $this->app->singleton($service, fn () => new $service);
        }
    }
}
