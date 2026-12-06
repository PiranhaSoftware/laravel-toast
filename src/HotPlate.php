<?php

declare(strict_types=1);

namespace Piranha\Toast;

use Illuminate\Http\Request;

use function session;

/**
 * Keep deferred toast nice and warm until they can be released.
 */
final class HotPlate
{
    public const string SESSION_KEY = 'piranha-toast-deferred';

    /**
     * @param array{
     *   id: string,
     *   type: string,
     *   icon: ?string,
     *   title: ?string,
     *   message: ?string,
     *   duration: ?int,
     *   dismissible: bool,
     *   params: array<string, mixed>,
     * } $toast
     */
    public function add(array $toast, int $requests = 1, ?string $route = null): void
    {
        session()->push(self::SESSION_KEY, [
            'toast' => $toast,
            'requests' => $requests,
            'route' => $route,
        ]);
    }

    /**
     * @return list<array{
     *   id: string,
     *   type: string,
     *   icon: ?string,
     *   title: ?string,
     *   message: ?string,
     *   duration: ?int,
     *   dismissible: bool,
     *   params: array<string, mixed>,
     * }>
     */
    public function release(Request $request): array
    {
        /**
         * @var list<array{
         *   toast: array{
         *     id: string,
         *     type: string,
         *     icon: ?string,
         *     title: ?string,
         *     message: ?string,
         *     duration: ?int,
         *     dismissible: bool,
         *     params: array<string, mixed>,
         *   },
         *   requests: int,
         *   route: ?string,
         * }> $entries
         */
        $entries = session()->get(self::SESSION_KEY, []);

        if ($entries === []) {
            return [];
        }

        $due = [];
        $pending = [];

        foreach ($entries as $entry) {
            if ($entry['route'] !== null) {
                $isDue = $request->routeIs($entry['route']);
            } else {
                $entry['requests']--;
                $isDue = $entry['requests'] <= 0;
            }

            if ($isDue) {
                $due[] = $entry['toast'];
            } else {
                $pending[] = $entry;
            }
        }

        if ($pending === []) {
            session()->forget(self::SESSION_KEY);
        } else {
            session()->put(self::SESSION_KEY, $pending);
        }

        return $due;
    }
}
