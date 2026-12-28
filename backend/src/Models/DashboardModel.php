<?php
namespace Vendor\Schoolarsystem\Models;

use Vendor\Schoolarsystem\Core\DatabaseHelper;
use Vendor\Schoolarsystem\DBConnection;

class DashboardModel
{
    private $connection;

    public function __construct(DBConnection $dbConnection)
    {
        $this->connection = $dbConnection->getConnection();
    }

    public function getSummary(): array
    {
        $result = DatabaseHelper::selectOne(
            $this->connection,
            "
                SELECT
                    (SELECT COUNT(*) FROM students) AS students,
                    (SELECT COUNT(*) FROM students WHERE academical_status = 1) AS activeStudents,
                    (SELECT COUNT(*) FROM teachers) AS teachers,
                    (SELECT COUNT(*) FROM login_teachers WHERE status = 'Activo') AS teacherUsers;
            ",
            "",
            []
        );

        if ($result['success']) {
            $result['data'] = array_map('intval', $result['data']);
        }

        return $result;
    }

    /** Prácticas agendadas (sin las canceladas) entre dos fechas, incluidas ambas. */
    public function getPractices(string $from, string $to): array
    {
        return DatabaseHelper::selectAll(
            $this->connection,
            "
                SELECT s.nombre AS title, h.date, LEFT(h.start, 5) AS start, LEFT(h.end, 5) AS end
                FROM practical_hours h
                INNER JOIN students s ON s.id = h.id_student
                WHERE h.date BETWEEN ? AND ?
                    AND (h.status_id IS NULL OR h.status_id = 1)
                ORDER BY h.date, h.start;
            ",
            "ss",
            [$from, $to]
        );
    }

    /** Clases de los grupos entre dos fechas, incluidas ambas. */
    public function getClasses(string $from, string $to): array
    {
        return DatabaseHelper::selectAll(
            $this->connection,
            "
                SELECT c.title, c.id_group AS groupId, g.nombre AS groupName,
                    c.date, LEFT(c.start, 5) AS start, LEFT(c.end, 5) AS end
                FROM schedules c
                INNER JOIN `groups` g ON g.id = c.id_group
                WHERE c.date BETWEEN ? AND ?
                ORDER BY c.date, c.start;
            ",
            "ss",
            [$from, $to]
        );
    }
}
