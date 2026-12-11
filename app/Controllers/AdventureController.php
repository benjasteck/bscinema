<?php

class AdventureController
{
    private $packageRepository;
    private $planRepository;

    public function __construct($packageRepository, $planRepository)
    {
        $this->packageRepository = $packageRepository;
        $this->planRepository = $planRepository;
    }

    public function index()
    {
        $packages = $this->packageRepository->getAllPackages();

        foreach ($packages as $package) {
            $package->setTimeline($this->packageRepository->getPackageTimeline(
                $package->getPackageId()
            ));
        }

        $organiserPlans = [];

        if (isset($_SESSION['user_id'])) {
            $organiserPlans = $this->planRepository->getOrganiserOpenPlans(
                (int) $_SESSION['user_id']
            );
        }

        return [
            'packages' => $packages,
            'organiserPlans' => $organiserPlans
        ];
    }
}
