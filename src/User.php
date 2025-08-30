<?php

namespace PortaDesign;

class User
{
    private string $id;
    private string $firstName;
    private string $lastName;
    private string $email;
    private string $password;
    private int $status;

    public function __construct(
        string $ID,
        string $FirstName,
        string $LastName,
        string $email,
        string $password,
        int|string $status = 0
    ) {
        $this->id = $ID;
        $this->firstName = $FirstName;
        $this->lastName = $LastName;
        $this->email = $email;
        $this->password = password_hash($password, PASSWORD_BCRYPT, ['cost' => 8]);
        $this->status = (int)$status;
    }

    public function getFullName(): string
    {
        return trim($this->firstName . ' ' . $this->lastName);
    }

    public function getStatusText(): string
    {
        return $this->status === 1 ? 'ACTIVE' : 'INACTIVE';
    }

    public function setPassword(string $password)
    {
        $this->password = $password;
    }

    public function toArray(): array
    {
        return [
            'ID' => $this->id,
            'full_name' => $this->getFullName(),
            'email' => $this->email,
            'password' => $this->password,
            'status' => $this->getStatusText(),
        ];
    }
}