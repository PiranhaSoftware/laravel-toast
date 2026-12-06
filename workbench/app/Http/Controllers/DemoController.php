<?php

declare(strict_types=1);

namespace Workbench\App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

use function abort_unless;
use function array_key_exists;
use function redirect;
use function route;
use function toast;
use function view;

final class DemoController
{
    private const string STAR = '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l3 7h7l-5.5 4.5L18.5 21 12 17l-6.5 4 2-7.5L2 9h7z"/></svg>';

    public const string THEME_SESSION_KEY = 'demo-theme';

    public const string DEFAULT_THEME = 'daisyui';

    /**
     * @var array<string, array{label: string, view: string}>
     */
    public const array THEMES = [
        'daisyui' => ['label' => 'daisyUI', 'view' => 'piranha-toast::theme.daisyui'],
        'tailwind' => ['label' => 'Tailwind CSS', 'view' => 'piranha-toast::theme.tailwind'],
        'flux' => ['label' => 'Flux', 'view' => 'piranha-toast::theme.flux'],
        'bootstrap' => ['label' => 'Bootstrap', 'view' => 'piranha-toast::theme.bootstrap'],
    ];

    /**
     * @var array<string, array{label: string, class: string, code: string}>
     */
    public const array ACTIONS = [
        'success' => [
            'label' => 'Success',
            'class' => 'btn-success',
            'code' => "toast()->success('Your changes were saved.');",
        ],
        'error' => [
            'label' => 'Error',
            'class' => 'btn-error',
            'code' => "toast()->error('Something went wrong.');",
        ],
        'warning' => [
            'label' => 'Warning',
            'class' => 'btn-warning',
            'code' => "toast()->warning('Your trial ends soon.');",
        ],
        'info' => [
            'label' => 'Info',
            'class' => 'btn-info',
            'code' => "toast()->info('A new version is available.');",
        ],
        'default' => [
            'label' => 'Default (helper with a message)',
            'class' => 'btn-neutral',
            'code' => "toast('A plain toast.');",
        ],
        'titled' => [
            'label' => 'Title and message',
            'class' => 'btn-success btn-outline',
            'code' => "toast()->success('The post is live.')->title('Published');",
        ],
        'canned' => [
            'label' => 'Canned success',
            'class' => 'btn-success btn-outline',
            'code' => "toast()->success()->canned(actioned: 'saved', resource: 'post');",
        ],
        'canned-error' => [
            'label' => 'Canned error',
            'class' => 'btn-error btn-outline',
            'code' => "toast()->error()->canned(actioning: 'saving', resource: 'post');",
        ],
        'slow' => [
            'label' => 'Stays for 15 seconds',
            'class' => 'btn-info btn-outline',
            'code' => "toast()->info('Take your time.')->for(15);",
        ],
        'sticky' => [
            'label' => 'Stays until dismissed',
            'class' => 'btn-warning btn-outline',
            'code' => "toast()->warning('Dismiss me yourself.')->for(0);",
        ],
        'many' => [
            'label' => 'Several at once',
            'class' => 'btn-neutral btn-outline',
            'code' => "toast()->success('One');\ntoast()->warning('Two');\ntoast()->error('Three');",
        ],
        'emoji' => [
            'label' => 'Emoji icon',
            'class' => 'btn-success btn-outline',
            'code' => "toast()->success('Party time')->icon('🎉');",
        ],
        'svg' => [
            'label' => 'Inline SVG icon',
            'class' => 'btn-info btn-outline',
            'code' => "toast()->info('Starred')->icon('<svg viewBox=\"0 0 24 24\">…</svg>');",
        ],
        'view' => [
            'label' => 'Bundled icon by name',
            'class' => 'btn-warning btn-outline',
            'code' => "toast()->info('Heads up')->icon('exclamation-circle');",
        ],
        'no-icon' => [
            'label' => 'No icon',
            'class' => 'btn-neutral btn-outline',
            'code' => "toast()->success('Quiet')->icon('');",
        ],
        'persistent' => [
            'label' => 'Not dismissible',
            'class' => 'btn-error btn-outline',
            'code' => "toast()->error('No close button.')->dismissible(false)->for(8);",
        ],
        'params' => [
            'label' => 'Custom params',
            'class' => 'btn-primary btn-outline',
            'code' => "toast()->info('Styled by a param.')->params(['class' => 'border-4 border-primary']);",
        ],
        'toaster' => [
            'label' => 'Toaster-level options',
            'class' => 'btn-secondary btn-outline',
            'code' => "\$toaster = toast()->icon('🔒')->dismissible(false);\n\$toaster->info('Locked one');\n\$toaster->warning('Locked two');",
        ],
    ];

    /**
     * @var array<string, array{label: string, class: string, code: string, hint: string}>
     */
    public const array DEFERRALS = [
        'next' => [
            'label' => 'Next page',
            'class' => 'btn-primary',
            'code' => "toast()->info('Deferred to the next page.')->pushToNextPage();",
            'hint' => 'Redirects to the target page, which is the next page request, so it shows straight away.',
        ],
        'three' => [
            'label' => 'Third page request',
            'class' => 'btn-secondary',
            'code' => "toast()->info('Deferred by three requests.')->pushTo(3);",
            'hint' => 'Redirects back here (request 1). Reload this page twice more and it appears on request 3.',
        ],
        'route' => [
            'label' => 'When a route is visited',
            'class' => 'btn-accent',
            'code' => "toast()->info('Waiting for the target page.')->pushToRoute('demo.deferred.target');",
            'hint' => 'Redirects back here. Reload as often as you like; it only appears on the target page.',
        ],
        'wildcard' => [
            'label' => 'Route wildcard',
            'class' => 'btn-neutral',
            'code' => "toast()->info('Waiting for any Livewire demo.')->pushToRoute('demo.livewire*');",
            'hint' => 'Redirects back here. It appears when you open the Livewire demo.',
        ],
    ];

    public function controller(): View
    {
        return view('demo.controller', ['actions' => self::ACTIONS]);
    }

    public function defer(string $kind): RedirectResponse
    {
        abort_unless(array_key_exists($kind, self::DEFERRALS), 404);

        match ($kind) {
            'next' => toast()->info('Deferred to the next page.')->pushToNextPage(),
            'three' => toast()->info('Deferred by three requests.')->pushTo(3),
            'route' => toast()->info('Waiting for the target page.')->pushToRoute('demo.deferred.target'),
            'wildcard' => toast()->info('Waiting for any Livewire demo.')->pushToRoute('demo.livewire*'),
        };

        return $kind === 'next' ? redirect()->route('demo.deferred.target') : redirect()->route('demo.deferred');
    }

    public function deferred(): View
    {
        return view('demo.deferred', ['deferrals' => self::DEFERRALS]);
    }

    public function deferredTarget(): View
    {
        return view('demo.deferred-target');
    }

    public function index(): View
    {
        return view('demo.index');
    }

    /**
     * Toasts created while rendering are shown by the container directly, with no redirect.
     */
    public function now(): View
    {
        toast()->info('Shown on this response, no redirect needed.');

        return $this->controller();
    }

    public function theme(Request $request, string $theme): RedirectResponse
    {
        abort_unless(array_key_exists($theme, self::THEMES), 404);

        $request->session()->put(self::THEME_SESSION_KEY, $theme);

        return redirect()->back(fallback: route('demo.index'));
    }

    public function trigger(string $kind): RedirectResponse
    {
        abort_unless(array_key_exists($kind, self::ACTIONS), 404);

        match ($kind) {
            'success' => toast()->success('Your changes were saved.'),
            'error' => toast()->error('Something went wrong.'),
            'warning' => toast()->warning('Your trial ends soon.'),
            'info' => toast()->info('A new version is available.'),
            'default' => toast('A plain toast.'),
            'titled' => toast()->success('The post is live.')->title('Published'),
            'canned' => toast()->success()->canned(actioned: 'saved', resource: 'post'),
            'canned-error' => toast()->error()->canned(actioning: 'saving', resource: 'post'),
            'slow' => toast()->info('Take your time.')->for(15),
            'sticky' => toast()->warning('Dismiss me yourself.')->for(0),
            'many' => $this->many(),
            'emoji' => toast()->success('Party time')->icon('🎉'),
            'svg' => toast()->info('Starred')->icon(self::STAR),
            'view' => toast()->info('Heads up')->icon('exclamation-circle'),
            'no-icon' => toast()->success('Quiet')->icon(''),
            'persistent' => toast()->error('No close button.')->dismissible(false)->for(8),
            'params' => toast()->info('Styled by a param.')->params(['class' => 'border-4 border-primary']),
            'toaster' => $this->locked(),
        };

        return redirect()->route('demo.controller');
    }

    private function locked(): void
    {
        $toaster = toast()->icon('🔒')->dismissible(false);

        $toaster->info('Locked one')->for(8);
        $toaster->warning('Locked two')->for(8);
    }

    private function many(): void
    {
        toast()->success('One');
        toast()->warning('Two');
        toast()->error('Three');
    }
}

