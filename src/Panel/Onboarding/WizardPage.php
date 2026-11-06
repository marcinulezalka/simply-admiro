<?php

declare(strict_types=1);

/**
 * This file is part of simplysmart/admiro.
 *
 * Copyright (c) 2026 Marcin Ulezalka <marcin.ulezalka@simplysmart.pl>
 *
 * Licensed under the Simplysmart Restricted Source License 1.0.
 * See the LICENSE file distributed with this source code.
 */

namespace Simplysmart\Admiro\Panel\Onboarding;

use Carbon\CarbonImmutable;
use Simplysmart\Admiro\Panel\Enums\OnboardingStep;
use Simplysmart\Admiro\Panel\Enums\OnboardingStepState;
use Simplysmart\Admiro\Panel\Http\AdminContext;
use Simplysmart\Admiro\Panel\Http\AdmiroNavigation;
use Simplysmart\Admiro\View\Navigation\NavigationItem;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

/**
 * Wspólna część strony zadania w obszarze ustawień (widok `admiro::panel.onboarding.show`): zadania, które administrator
 * może oglądać (OnboardingStep::viewPermission()), lista zadań z postępem, akcje „+” zadania i następne zadanie. Używa
 * jej OnboardingController i kontrolery zadań z własną trasą (OnboardingStep::OWN_ROUTES), które dokładają treść
 * zadania (`embed`: partial widoku). Wejście w zadanie z OnboardingStep::CLOSED_ON_OPENING zapisuje jego postęp — tylko
 * administratorowi, który może je wykonać (OnboardingStep::permission()).
 */
final readonly class WizardPage
{
    public function __construct(
        private AdminContext $context,
        private OnboardingProgress $progress,
    ) {}

    /**
     * @return list<OnboardingStep>
     */
    public function steps(): array
    {
        return OnboardingStep::permittedFor($this->context);
    }

    /**
     * @throws NotFoundHttpException Gdy zadanie jest nieznane albo poza uprawnieniami.
     */
    public function step(string $value): OnboardingStep
    {
        $step = OnboardingStep::tryFrom($value);

        return $step !== null && in_array($step, $this->steps(), true) ? $step : throw new NotFoundHttpException();
    }

    /**
     * Dane widoku zadania (bez treści samego zadania). Nawigację podaje kontroler z bieżącego żądania (wstrzyknięta do
     * metody, nie do konstruktora — instancja kontrolera żyje na obiekcie trasy dłużej niż jedno żądanie).
     *
     * @return array{wizardActions: list<NavigationItem>, checklist: list<array{step: OnboardingStep, number: int, state: OnboardingStepState, done: bool, completedAt: CarbonImmutable|null}>, current: OnboardingStep, next: ?OnboardingStep}
     *
     * @throws NotFoundHttpException Gdy zadanie jest poza uprawnieniami.
     */
    public function data(OnboardingStep $current, AdmiroNavigation $navigation): array
    {
        $steps = $this->steps();

        if (! in_array($current, $steps, true)) {
            throw new NotFoundHttpException();
        }

        if (in_array($current, OnboardingStep::CLOSED_ON_OPENING, true) && $this->context->can($current->permission())) {
            $this->progress->mark($current->value);
        }

        return [
            'wizardActions' => $navigation->wizardActions($current),
            'checklist' => $this->progress->checklist($steps),
            'current' => $current,
            'next' => $current->next($steps),
        ];
    }
}
