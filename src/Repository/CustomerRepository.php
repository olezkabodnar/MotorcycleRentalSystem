<?php

namespace App\Repository;

use App\Model\Customer;

// Repository: all SQL for the customer table
// REFACTORED: Duplicated Code - SQL was repeated across the legacy customers/*.php pages
class CustomerRepository
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }
 
    public function findAll()
    {
        $stmt = $this->pdo->query('SELECT * FROM customer ORDER BY CustNo');

        $customers = [];
        foreach ($stmt->fetchAll() as $row) {
            $customers[] = new Customer($row);
        }
        return $customers;
    }

    // returns false when there is no such customer
    public function findById($custNo)
    {
        $stmt = $this->pdo->prepare('SELECT * FROM customer WHERE CustNo = :custNo');
        $stmt->execute(['custNo' => $custNo]);

        $row = $stmt->fetch();
        if (!$row) {
            return false;
        }
        return new Customer($row);
    }

    public function insert($data)
    {
        $sql = 'INSERT INTO customer (Forename, Surname, Email, LicenceNo, Status)
                VALUES (:forename, :surname, :email, :licenceNo, :status)';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($data);

        return (int) $this->pdo->lastInsertId();
    }

    public function update($custNo, $data)
    {
        $sql = 'UPDATE customer
                SET Forename = :forename, Surname = :surname, Email = :email, LicenceNo = :licenceNo, Status = :status
                WHERE CustNo = :custNo';
        $data['custNo'] = $custNo;
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($data);
    }

    public function delete($custNo)
    {
        $stmt = $this->pdo->prepare('DELETE FROM customer WHERE CustNo = :custNo');
        $stmt->execute(['custNo' => $custNo]);
    }

    public function countReservations($custNo)
    {
        $stmt = $this->pdo->prepare('SELECT COUNT(*) FROM reservation WHERE CustNo = :custNo');
        $stmt->execute(['custNo' => $custNo]);

        return (int) $stmt->fetchColumn();
    }

    // email and licence number are unique; the customer being edited is ignored
    public function isTaken($email, $licenceNo, $exceptCustNo)
    {
        $sql = 'SELECT COUNT(*) FROM customer
                WHERE (Email = :email OR LicenceNo = :licenceNo) AND CustNo <> :custNo';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['email' => $email, 'licenceNo' => $licenceNo, 'custNo' => $exceptCustNo]);

        return $stmt->fetchColumn() > 0;
    }
}
