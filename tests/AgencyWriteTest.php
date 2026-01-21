<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;
use App\Models\Agency;

final class AgencyWriteTest extends TestCase
{
    private PDO $pdo;

    /** @var int[] */
    private array $createdAgencyIds = [];

    protected function setUp(): void
    {
        $this->pdo = new PDO(
            'mysql:host=127.0.0.1;dbname=carpooling;charset=utf8',
            'root',
            ''
        );
        $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }

    protected function tearDown(): void
    {
        foreach ($this->createdAgencyIds as $id) {
            $stmt = $this->pdo->prepare('DELETE FROM agencies WHERE id = :id');
            $stmt->execute(['id' => $id]);
        }
    }

    public function testCreateUpdateDeleteAgency(): void
    {
        $city = 'TEST_CITY_' . uniqid();
        $ok = Agency::create(['city' => $city]);
        $this->assertTrue($ok);

        $stmt = $this->pdo->prepare("SELECT id FROM agencies WHERE city = :city ORDER BY id DESC LIMIT 1");
        $stmt->execute(['city' => $city]);
        $id = (int)$stmt->fetchColumn();

        $this->assertGreaterThan(0, $id);
        $this->createdAgencyIds[] = $id;

        $newCity = $city . '_EDIT';
        $okUpdate = Agency::update($id, ['city' => $newCity]);
        $this->assertTrue($okUpdate);

        $stmt = $this->pdo->prepare("SELECT city FROM agencies WHERE id = :id");
        $stmt->execute(['id' => $id]);
        $this->assertSame($newCity, (string)$stmt->fetchColumn());

        $okDelete = Agency::delete($id);
        $this->assertTrue($okDelete);

        $this->createdAgencyIds = array_values(array_filter($this->createdAgencyIds, fn($x) => $x !== $id));
    }
}
