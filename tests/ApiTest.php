<?php
use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../api.php';

class ApiTest extends TestCase
{
    // Test Case 1: File Exist
    public function testFileExist(): void
    {
        $this->assertFileExists(__DIR__ . '/../index.php', 'File index.php tidak ditemukan');
        $this->assertFileExists(__DIR__ . '/../config.php', 'File config.php tidak ditemukan');
        $this->assertFileExists(__DIR__ . '/../api.php', 'File api.php tidak ditemukan');
    }

    // Test Case 2: Valid Syntax
    public function testValidSyntax(): void
    {
        $files = ['index.php', 'config.php', 'api.php'];
        foreach ($files as $file) {
            $path = escapeshellarg(__DIR__ . '/../' . $file);
            exec("php -l {$path}", $output, $returnCode);
            $this->assertEquals(0, $returnCode, "Syntax error ditemukan pada file {$file}");
        }
    }

    // Test Case 3: API Key Tidak Boleh Kosong
    public function testApiKeyTidakBolehKosong(): void
    {
        $this->assertNotEmpty(RAWG_API_KEY, 'RAWG_API_KEY tidak boleh kosong');
    }

    // Test Case 4: Valid JSON Response
    public function testValidJsonResponse(): void
    {
        $response = fetchGames('', 5);
        $this->assertNotEmpty($response['raw'], 'Respons mentah dari API kosong');

        json_decode($response['raw'], true);
        $this->assertEquals(JSON_ERROR_NONE, json_last_error(), 'Respons API bukan format JSON yang valid');
        $this->assertArrayHasKey('results', $response['data'], 'Key results tidak ditemukan dalam JSON');
    }

    // Test Case 5: Response Code Harus 200
    public function testResponseCodeHarus200(): void
    {
        $response = fetchGames('', 5);
        $this->assertEquals(200, $response['status_code'], 'HTTP Response Code harus 200 OK');
    }
}