<?php

namespace PortaDesign;

use League\Csv\Exception;
use League\Csv\UnavailableStream;

class UsersRepository
{
    private string $csvPath;
    private string $jsonPath;

    public function __construct(string $csvPath, string $jsonPath)
    {
        $this->csvPath = $csvPath;
        $this->jsonPath = $jsonPath;
    }

    /**
     * @return void
     * @throws Exception
     * @throws UnavailableStream
     */
    public function processUsers()
    {
        $csv = new CsvReader($this->csvPath);
        $writer = new JsonWriter($this->jsonPath);

        $writer->write($csv->getUsers());
    }
}