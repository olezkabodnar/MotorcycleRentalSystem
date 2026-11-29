<?php

namespace App\Controller;

use App\Exception\ValidationException;

// MVC Controller for customer pages
class CustomerController
{
    private $customerService;
    private $view;

    public function __construct($customerService, $view)
    {
        $this->customerService = $customerService;
        $this->view = $view;
    }

    // GET /customers (was customers/view_customers.php)
    public function getCustomers()
    {
        $message = null;
        if (isset($_GET['added'])) {
            $message = 'Customer was added.';
        } elseif (isset($_GET['updated'])) {
            $message = 'Customer was updated.';
        } elseif (isset($_GET['deleted'])) {
            $message = 'Customer was deleted.';
        }

        $this->showList($message, null);
    }

    // GET /customers/new (was customers/add_customer.php)
    public function newCustomer()
    {
        $this->showForm(null, ['forename' => '', 'surname' => '', 'email' => '', 'licenceNo' => '', 'status' => 'A'], null);
    }

    // POST /customers (was customers/save_customer.php)
    public function createCustomer()
    {
        try {
            $this->customerService->createCustomer($this->formInput());
        } catch (ValidationException $e) {
            $this->showForm(null, $this->formInput(), $e->getMessage());
            return;
        }

        header('Location: /MotorcycleRentalSystem/public/customers?added=1');
    }

    // GET /customers/{id} (was the form part of customers/update_customer.php)
    public function getCustomerById($id)
    {
        $customer = $this->customerService->getCustomer($id);

        $values = [
            'forename' => $customer->forename,
            'surname' => $customer->surname,
            'email' => $customer->email,
            'licenceNo' => $customer->licenceNo,
            'status' => $customer->status,
        ];
        $this->showForm($customer->id, $values, null);
    }

    // PUT /customers/{id} (was customers/update_customer.php)
    public function updateCustomer($id)
    {
        try {
            $this->customerService->updateCustomer($id, $this->formInput());
        } catch (ValidationException $e) {
            $this->showForm($id, $this->formInput(), $e->getMessage());
            return;
        }

        header('Location: /MotorcycleRentalSystem/public/customers?updated=1');
    }

    // DELETE /customers/{id} (was customers/delete_customer.php)
    public function deleteCustomer($id)
    {
        try {
            $this->customerService->deleteCustomer($id);
        } catch (ValidationException $e) {
            $this->showList(null, $e->getMessage());
            return;
        }

        header('Location: /MotorcycleRentalSystem/public/customers?deleted=1');
    }

    private function showList($message, $error)
    {
        $this->view->render('customers/index', [
            'customers' => $this->customerService->listCustomers(),
            'message' => $message,
            'error' => $error,
        ]);
    }

    // $id is null for a new customer
    private function showForm($id, $values, $error)
    {
        $this->view->render('customers/form', ['id' => $id, 'values' => $values, 'error' => $error]);
    }

    private function formInput()
    {
        $values = [];
        foreach (['forename', 'surname', 'email', 'licenceNo', 'status'] as $field) {
            $values[$field] = isset($_POST[$field]) ? trim($_POST[$field]) : '';
        }
        return $values;
    }
}
