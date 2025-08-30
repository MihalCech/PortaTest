<?php

namespace PortaDesign;


use Iterator;
use League\Csv\Exception;
use League\Csv\Reader;
use League\Csv\UnavailableStream;

class CsvReader
{
    private string $filePath;

    public function __construct(string $filePath)
    {
        $this->filePath = $filePath;
    }

    /**
     * @return Iterator
     * @throws Exception
     * @throws UnavailableStream
     */
    public function getUsers()
    {
        $csv = Reader::createFromPath($this->filePath, 'r');
        $csv->setHeaderOffset(0);

        foreach ($csv->getRecords() as $record) {
            yield new User(...array_values($record));
        }
    }
}