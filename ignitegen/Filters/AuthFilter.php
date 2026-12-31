<?php

namespace IgniteGen\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Exceptions\PageNotFoundException;

/**
 * IgniteGen Auth Filter
 *
 * Guards every route in the IgniteGen UI group.
 *
 * - When the UI is disabled (env ignitegen.enabled = false) the routes
 *   disappear behind a 404.
 * - When no admin key is configured the UI stays open (local development
 *   default; set ignitegen.adminKey to lock it down).
 * - Otherwise the request must either already carry the authenticated
 *   session flag, or present the admin key once via the
 *   X-IgniteGen-Key header or the ?key= query parameter.
 */
class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $enabled = env('ignitegen.enabled', true);

        if ($enabled !== true && filter_var($enabled, FILTER_VALIDATE_BOOLEAN) === false) {
            throw PageNotFoundException::forPageNotFound();
        }

        $adminKey = $this->adminKey();

        if ($adminKey === '') {
            return;
        }

        $session = session();

        if ($session->get('ignitegen_authenticated') === true) {
            return;
        }

        $presented = $request->getHeaderLine('X-IgniteGen-Key');

        if ($presented === '') {
            $presented = (string) ($request->getGet('key') ?? '');
        }

        if ($presented !== '' && hash_equals($adminKey, $presented)) {
            $session->set('ignitegen_authenticated', true);

            return;
        }

        return service('response')->redirect(site_url('ignitegen/login'));
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }

    /**
     * Configured admin key (env value wins), normalized without whitespace.
     */
    private function adminKey(): string
    {
        $key = (string) env('ignitegen.adminKey', '');

        if ($key === '') {
            $key = (string) (config('IgniteGen')->adminKey ?? '');
        }

        $key = trim($key);

        return ($key === '' || $key === 'CHANGE_ME_BEFORE_USE') ? '' : $key;
    }
}
