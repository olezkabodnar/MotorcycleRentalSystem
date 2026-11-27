<?php

namespace App\Controller;

// MVC Controller for motorcycle pages
class MotorcycleController
{
    private $motorcycleService;
    private $view;

    public function __construct($motorcycleService, $view)
    {
        $this->motorcycleService = $motorcycleService;
        $this->view = $view;
    }

    // GET /motorcycles (was motorcycles/view_motorcycles.php)
    public function getMotorcycles()
    {
        $this->view->render('motorcycles/index', ['motorcycles' => $this->motorcycleService->listMotorcycles()]);
    }

    // GET /motorcycles/{id} (was motorcycles/motorcycle_details.php)
    public function getMotorcycleById($regNo)
    {
        $regNo = urldecode($regNo);

        $this->view->render('motorcycles/show', [
            'motorcycle' => $this->motorcycleService->getMotorcycle($regNo),
            'history' => $this->motorcycleService->getHistory($regNo),
        ]);
    }
}
