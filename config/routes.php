<?php
//https://dev.to/xxzeroxx/php-design-patterns-front-controller-jjo


$routes = [
    //Customer controller routes
    'GET /customers' => ['controller' => 'CustomerController', 'action' => 'getCustomers'],
    'GET /customers/new' => ['controller' => 'CustomerController', 'action' => 'newCustomer'],
    'GET /customers/{id}' => ['controller' => 'CustomerController', 'action' => 'getCustomerById'],
    'POST /customers' => ['controller' => 'CustomerController', 'action' => 'createCustomer'],
    'PUT /customers/{id}' => ['controller' => 'CustomerController', 'action' => 'updateCustomer'],
    'DELETE /customers/{id}' => ['controller' => 'CustomerController', 'action' => 'deleteCustomer'],

    //Reservation controller routes
    'GET /reservations' => ['controller' => 'ReservationController', 'action' => 'getReservations'],
    'GET /reservations/new' => ['controller' => 'ReservationController', 'action' => 'newReservation'],
    'POST /reservations/preview' => ['controller' => 'ReservationController', 'action' => 'previewReservation'],
    'POST /reservations' => ['controller' => 'ReservationController', 'action' => 'createReservation'],
    'GET /reservations/{id}' => ['controller' => 'ReservationController', 'action' => 'getReservationById'],
    'DELETE /reservations/{id}' => ['controller' => 'ReservationController', 'action' => 'cancelReservation'],

    //Motorcycle controller routes
    'GET /motorcycles' => ['controller' => 'MotorcycleController', 'action' => 'getMotorcycles'],
    'GET /motorcycles/{id}' => ['controller' => 'MotorcycleController', 'action' => 'getMotorcycleById'],
];
