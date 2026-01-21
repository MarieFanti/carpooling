<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;
use App\Models\Trip;

final class TripWriteTest extends TestCase
{
    private PDO $pdo;

    /** @var int[] */
    private array $createdTripIds = [];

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
        // Nettoyage trips créés
        foreach ($this->createdTripIds as $id) {
            $stmt = $this->pdo->prepare('DELETE FROM trips WHERE id = :id');
            $stmt->execute(['id' => $id]);
        }

        // Nettoyage agencies créées
        foreach ($this->createdAgencyIds as $id) {
            $stmt = $this->pdo->prepare('DELETE FROM agencies WHERE id = :id');
            $stmt->execute(['id' => $id]);
        }
    }

    private function getEmployeeId(): int
    {
        $id = (int)$this->pdo->query('SELECT id FROM employees ORDER BY id ASC LIMIT 1')->fetchColumn();
        if ($id <= 0) {
            $this->markTestSkipped('Aucun employee en base : impossible de tester Trip::create (contact_person_id).');
        }
        return $id;
    }

    /**
     * @return array{0:int,1:int}
     */
    private function getTwoAgencyIds(): array
    {
        $rows = $this->pdo->query('SELECT id FROM agencies ORDER BY id ASC LIMIT 2')->fetchAll(PDO::FETCH_ASSOC);

        if (count($rows) >= 2) {
            return [(int)$rows[0]['id'], (int)$rows[1]['id']];
        }

        // Sinon, on crée 2 agences de test
        $a1 = 'TEST_DEP_' . uniqid();
        $a2 = 'TEST_ARR_' . uniqid();

        $stmt = $this->pdo->prepare('INSERT INTO agencies (city) VALUES (:city)');
        $stmt->execute(['city' => $a1]);
        $id1 = (int)$this->pdo->lastInsertId();
        $this->createdAgencyIds[] = $id1;

        $stmt->execute(['city' => $a2]);
        $id2 = (int)$this->pdo->lastInsertId();
        $this->createdAgencyIds[] = $id2;

        return [$id1, $id2];
    }

    public function testCreateUpdateDeleteTrip(): void
    {
        $employeeId = $this->getEmployeeId();
        [$depAgencyId, $arrAgencyId] = $this->getTwoAgencyIds();

        // Datetimes uniques pour retrouver le trajet
        $dep = '2026-02-10 10:00:00';
        $arr = '2026-02-10 10:00:00'; // égalité autorisée

        $ok = Trip::create([
            'departure_agency_id' => $depAgencyId,
            'arrival_agency_id'   => $arrAgencyId,
            'departure_datetime'  => $dep,
            'arrival_datetime'    => $arr,
            'total_seats'         => 3,
            'available_seats'     => 3,
            'contact_person_id'   => $employeeId,
            'author_id'           => $employeeId,
        ]);

        $this->assertTrue($ok);

        // Récupère l’ID du dernier trajet créé par cet auteur à cette date
        $stmt = $this->pdo->prepare("
            SELECT id FROM trips
            WHERE author_id = :author_id
              AND departure_datetime = :dep
              AND arrival_datetime = :arr
            ORDER BY id DESC
            LIMIT 1
        ");
        $stmt->execute(['author_id' => $employeeId, 'dep' => $dep, 'arr' => $arr]);
        $tripId = (int)$stmt->fetchColumn();

        $this->assertGreaterThan(0, $tripId);
        $this->createdTripIds[] = $tripId;

        // UPDATE
        $newDep = '2026-02-10 11:00:00';
        $newArr = '2026-02-10 11:00:00';

        $okUpdate = Trip::update($tripId, [
            'departure_agency_id' => $depAgencyId,
            'arrival_agency_id'   => $arrAgencyId,
            'departure_datetime'  => $newDep,
            'arrival_datetime'    => $newArr,
            'total_seats'         => 5,
        ]);

        $this->assertTrue($okUpdate);

        $stmt = $this->pdo->prepare("SELECT departure_datetime, total_seats FROM trips WHERE id = :id");
        $stmt->execute(['id' => $tripId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        $this->assertSame($newDep, $row['departure_datetime']);
        $this->assertSame(5, (int)$row['total_seats']);

        // DELETE
        $okDelete = Trip::delete($tripId);
        $this->assertTrue($okDelete);

        // On retire de la liste de cleanup (déjà supprimé)
        $this->createdTripIds = array_values(array_filter($this->createdTripIds, fn($id) => $id !== $tripId));

        $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM trips WHERE id = :id");
        $stmt->execute(['id' => $tripId]);
        $this->assertSame(0, (int)$stmt->fetchColumn());
    }
}
