<?php

namespace App\Service;

use App\Exception\NotFoundException;

// Service Layer: motorcycle inventory and booking history (FR2)
class MotorcycleService
{
    private $motorcycles;
    private $reservations;

    public function __construct($motorcycles, $reservations)
    {
        $this->motorcycles = $motorcycles;
        $this->reservations = $reservations;
    }

    public function listMotorcycles()
    {
        return $this->motorcycles->findAll();
    }

    public function getMotorcycle($regNo)
    {
        $motorcycle = $this->motorcycles->findByRegNo($regNo);
        if (!$motorcycle) {
            throw new NotFoundException('Motorcycle ' . $regNo . ' not found');
        }
        return $motorcycle;
    }

    public function getHistory($regNo)
    {
        return $this->reservations->findByMotorcycle($regNo);
    }
}
