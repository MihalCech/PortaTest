<?php

namespace PortaDesign;

class JsonWriter
{
    private string $filePath;

    public function __construct(string $filePath)
    {
        $this->filePath = $filePath;
    }

    public function write(iterable $users): void
    {
        $dir = dirname($this->filePath);
        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }

        $fp = fopen($this->filePath, 'w');
        fwrite($fp, "[\n");

        $first = true;
        foreach ($users as $user) {
            if (!$first) {
                fwrite($fp, ",\n");
            }
            $json = json_encode($user->toArray(), JSON_PRETTY_PRINT);
            $indented = implode("\n", array_map(fn($ln) => "  " . $ln, explode("\n", $json)));
            fwrite($fp, $indented);
            $first = false;
        }

        fwrite($fp, "\n]\n");
        fclose($fp);
    }
}