<?php

namespace App\Service;

use App\Exception\NotFoundException;
use App\Exception\ValidationException;

// Service Layer: business rules for customers (FR1)
class CustomerService
{
    private $customers;

    public function __construct($customers)
    {
        $this->customers = $customers;
    }

    public function listCustomers()
    {
        return $this->customers->findAll();
    }

    public function getCustomer($custNo)
    {
        $customer = $this->customers->findById($custNo);
        if (!$customer) {
            throw new NotFoundException('Customer ' . $custNo . ' not found');
        }
        return $customer;
    }

    public function createCustomer($input)
    {
        $data = $this->validate($input, 0);

        return $this->customers->insert($data);
    }

    public function updateCustomer($custNo, $input)
    {
        $this->getCustomer($custNo);
        $data = $this->validate($input, $custNo);

        $this->customers->update($custNo, $data);
    }

    // FR1: a customer who has reservations cannot be deleted
    public function deleteCustomer($custNo)
    {
        $this->getCustomer($custNo);

        $count = $this->customers->countReservations($custNo);
        if ($count > 0) {
            throw new ValidationException('This customer has ' . $count . ' reservation(s) and cannot be deleted.');
        }

        $this->customers->delete($custNo);
    }

    // REFACTORED: Duplicated Code - add and update pages each had their own (incomplete) checks
    private function validate($input, $custNo)
    {
        $data = [
            'forename' => trim($input['forename']),
            'surname' => trim($input['surname']),
            'email' => trim($input['email']),
            'licenceNo' => trim($input['licenceNo']),
            'status' => $input['status'] == 'I' ? 'I' : 'A',
        ];

        if ($data['forename'] == '' || $data['surname'] == '' || $data['email'] == '' || $data['licenceNo'] == '') {
            throw new ValidationException('All fields are required.');
        }
        if (strlen($data['forename']) > 20 || strlen($data['surname']) > 20) {
            throw new ValidationException('Forename and surname can be at most 20 characters.');
        }
        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL) || strlen($data['email']) > 50) {
            throw new ValidationException('Please enter a valid email address.');
        }
        if (!ctype_digit($data['licenceNo']) || strlen($data['licenceNo']) > 9) {
            throw new ValidationException('Licence number must be digits only (at most 9).');
        }
        if ($this->customers->isTaken($data['email'], $data['licenceNo'], $custNo)) {
            throw new ValidationException('Another customer already has this email or licence number.');
        }

        return $data;
    }
}
