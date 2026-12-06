<?php

declare(strict_types=1);

namespace Piranha\Toast\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Piranha\Toast\HotPlate;
use Piranha\Toast\ToastRack;
use Symfony\Component\HttpFoundation\Response;

use function app;
use function session;

final class ServeToast
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($this->isPageRequest($request)) {
            $this->releaseDeferred($request);
        }

        /** @var Response $response */
        $response = $next($request);

        if ($request->hasHeader('X-Livewire') || !$request->hasSession() || !$response->isRedirection()) {
            return $response;
        }

        app(ToastRack::class)->flashToSession();

        return $response;
    }

    private function isPageRequest(Request $request): bool
    {
        return (
            $request->hasSession()
            && $request->isMethodSafe()
            && !$request->hasHeader('X-Livewire')
            && !$request->ajax()
            && !$request->prefetch()
        );
    }

    private function releaseDeferred(Request $request): void
    {
        $due = app(HotPlate::class)->release($request);

        if ($due === []) {
            return;
        }

        session()->now(ToastRack::SESSION_KEY, [
            // @mago-expect analysis:invalid-array-element
            ...session()->get(ToastRack::SESSION_KEY, []),
            ...$due,
        ]);
    }
}
