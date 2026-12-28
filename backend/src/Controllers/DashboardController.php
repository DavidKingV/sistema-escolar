<?php
namespace Vendor\Schoolarsystem\Controllers;

use DateTimeImmutable;
use DateTimeZone;
use Vendor\Schoolarsystem\auth;
use Vendor\Schoolarsystem\Core\Response;
use Vendor\Schoolarsystem\DBConnection;
use Vendor\Schoolarsystem\Models\DashboardModel;
use Vendor\Schoolarsystem\PermissionHelper;

class DashboardController
{
    private const UPCOMING_DAYS = 60;
    private const UPCOMING_LIMIT = 7;

    private DashboardModel $dashboard;

    public function __construct()
    {
        $this->dashboard = new DashboardModel(DBConnection::getInstance());
    }

    public function getSummary(): array
    {
        $summary = $this->dashboard->getSummary();

        if (!$summary['success']) {
            return $summary;
        }

        $today = new DateTimeImmutable('today', new DateTimeZone('America/Monterrey'));
        $todayText = $today->format('Y-m-d');
        $month = $this->events($today->modify('first day of this month')->format('Y-m-d'), $today->modify('last day of this month')->format('Y-m-d'));
        $upcoming = $this->events($todayText, $today->modify('+' . self::UPCOMING_DAYS . ' days')->format('Y-m-d'));

        if (!$month['success'] || !$upcoming['success']) {
            return !$month['success'] ? $month : $upcoming;
        }

        $classes = array_filter($month['data'], static fn (array $event): bool => $event['type'] === 'academico');
        $isToday = static fn (array $event): bool => $event['date'] === $todayText;

        return [
            'success' => true,
            'data' => $summary['data'] + [
                'canViewClasses' => $this->canViewClasses(),
                'classes' => count($classes),
                'classGroups' => count(array_unique(array_column($classes, 'groupId'))),
                'today' => array_values(array_filter($upcoming['data'], $isToday)),
                'upcoming' => array_slice(array_values(array_filter($upcoming['data'], static fn (array $event): bool => !$isToday($event))), 0, self::UPCOMING_LIMIT),
            ],
        ];
    }

    /** Eventos para FullCalendar, que envía el rango visible en start y end (end no se incluye). */
    public function getEvents(string $start, string $end): array|Response
    {
        $from = $this->parseDate($start);
        $to = $this->parseDate($end);

        if (!$from || !$to || $to <= $from || $from->diff($to)->days > 366) {
            return Response::json(['success' => false, 'message' => 'El rango de fechas no es válido.'], 422);
        }

        return $this->events($from->format('Y-m-d'), $to->modify('-1 day')->format('Y-m-d'));
    }

    private function events(string $from, string $to): array
    {
        $practices = $this->dashboard->getPractices($from, $to);
        $classes = $this->canViewClasses() ? $this->dashboard->getClasses($from, $to) : ['success' => true, 'data' => []];

        if (!$practices['success'] || !$classes['success']) {
            return !$practices['success'] ? $practices : $classes;
        }

        $events = array_merge(
            array_map(static fn (array $event): array => $event + ['type' => 'practica'], $practices['data']),
            array_map(static fn (array $event): array => $event + ['type' => 'academico'], $classes['data'])
        );
        usort($events, static fn (array $a, array $b): int => [$a['date'], $a['start']] <=> [$b['date'], $b['start']]);

        return ['success' => true, 'data' => $events];
    }

    private function canViewClasses(): bool
    {
        $user = auth::user();

        return PermissionHelper::canAccess(['manage_groups'], $user['permissions'] ?? [], $user['isAdmin'] ?? false);
    }

    private function parseDate(string $value): ?DateTimeImmutable
    {
        $text = substr($value, 0, 10);
        $date = DateTimeImmutable::createFromFormat('!Y-m-d', $text);

        return $date && $date->format('Y-m-d') === $text ? $date : null;
    }
}
