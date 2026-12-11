<?php

class AboutController
{
    private $companyRepository;
    private $hallRepository;

    public function __construct(CompanyRepository $companyRepository, HallRepository $hallRepository)
    {
        $this->companyRepository = $companyRepository;
        $this->hallRepository = $hallRepository;
    }

    public function index()
    {
        return [
            'companyInfo' => $this->companyRepository->getCompanyInfo(),
            'cinemaStats' => $this->hallRepository->getCinemaStats(),
            'halls' => $this->hallRepository->getAllHalls()
        ];
    }
}
