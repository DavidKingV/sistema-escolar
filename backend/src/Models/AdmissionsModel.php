<?php
namespace Vendor\Schoolarsystem\Models;

use GuzzleHttp\Client;
use GuzzleHttp\ClientInterface;
use Vendor\Schoolarsystem\DBConnection;
use Vendor\Schoolarsystem\Core\DatabaseHelper;

class AdmissionsModel
{
    private const APPROVE_WEBHOOK = 'https://n8n.aiethereus.com/webhook/admissionNewStudent';

    private $connection;
    private ClientInterface $http;

    public function __construct(DBConnection $dbConnection, ?ClientInterface $http = null)
    {
        $this->http = $http ?? new Client();
        $this->connection = $dbConnection->getConnection();
    }

    public function getAllNewAdmissions(): array
    {
        return DatabaseHelper::selectAll(
            $this->connection,
            "
                SELECT *
                FROM registrationApplications
                WHERE approved=0;
            "
        );
    }

    // n8n da de alta al alumno; los datos salen de la base, no del navegador.
    public function approveAdmission(int $id, string $controlNo): array
    {
        $token = $_ENV['N8N_WEBTOKEN'] ?? '';

        if ($token === '') {
            error_log('Aprobar admisión: falta N8N_WEBTOKEN en .env');
            return [
                'success' => false,
                'message' => 'La aprobación de solicitudes no está configurada.'
            ];
        }

        $admission = DatabaseHelper::selectOne(
            $this->connection,
            "
                SELECT *
                FROM registrationApplications
                WHERE id = ? AND approved = 0;
            ",
            "i",
            [$id]
        );

        if (!$admission['success']) {
            return [
                'success' => false,
                'message' => 'La solicitud no existe o ya fue aprobada.'
            ];
        }

        try {
            $response = $this->http->request('POST', self::APPROVE_WEBHOOK, [
                'headers' => ['Authorization' => "Bearer $token"],
                'json' => [
                    'action' => 'approveAdmission',
                    'id' => $id,
                    'data' => ['controlNo' => $controlNo] + $admission['data']
                ],
                'http_errors' => false,
                'connect_timeout' => 10,
                'timeout' => 60
            ]);
        } catch (\Throwable $error) {
            error_log('Aprobar admisión: ' . $error->getMessage());
            return [
                'success' => false,
                'message' => 'No hubo respuesta al aprobar. Actualiza la lista antes de volver a intentarlo.'
            ];
        }

        $status = $response->getStatusCode();
        $result = json_decode((string) $response->getBody(), true);

        if ($status >= 200 && $status < 300 && ($result['success'] ?? false)) {
            return ['success' => true, 'message' => 'Solicitud aprobada con éxito.'];
        }

        error_log("Aprobar admisión: n8n respondió $status");

        return [
            'success' => false,
            'message' => is_string($result['error'] ?? null)
                ? $result['error']
                : 'No fue posible aprobar la solicitud.'
        ];
    }

    public function deleteAdmission(int $id): array
    {
        return DatabaseHelper::delete(
            $this->connection,
            "
                DELETE
                FROM registrationApplications
                WHERE id = ?;
            ",
            "i",
            [$id]
        );
    }

}