<?php

declare(strict_types=1);

namespace App\Services;

/**
 * Coaster Problem Checker Service
 * 
 * Centralized service for checking and logging coaster problems
 * Extracted from CoasterService and WagonService to follow DRY principles
 * 
 * @package App\Services
 */
class CoasterProblemChecker
{
    private readonly ProblemLogService $problemLogService;
    private readonly StatisticsService $statisticsService;

    public function __construct()
    {
        $this->problemLogService = new ProblemLogService();
        $this->statisticsService = new StatisticsService();
    }

    /**
     * Check for problems with specific coaster and log them
     * 
     * @param string $coasterId
     * @return void
     */
    public function checkAndLogCoasterProblems(string $coasterId): void
    {
        try {
            $coasterStats = $this->statisticsService->getCoasterStatistics($coasterId);
            
            if ($coasterStats && !empty($coasterStats['problems'])) {
                $this->problemLogService->logCoasterProblems(
                    $coasterStats['name'],
                    $coasterStats['problems'],
                    $coasterId
                );
            }
        } catch (\Exception $e) {
            log_message('error', 'CoasterProblemChecker::checkAndLogCoasterProblems failed: ' . $e->getMessage());
        }
    }
}