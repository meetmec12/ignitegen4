<?php

namespace IgniteGen\Controllers;

use CodeIgniter\Controller;

/**
 * Auth Controller
 *
 * Key-entry form for the IgniteGen web UI. Sets the session flag the
 * ignitegen_auth filter looks for.
 */
class Auth extends Controller
{
    public function login(): \CodeIgniter\HTTP\ResponseInterface
    {
        if (session()->get('ignitegen_authenticated') === true) {
            return redirect()->to(site_url('ignitegen'));
        }

        return $this->response->setBody(view('IgniteGen\Views\pages\login', [
            'title' => 'Sign In',
        ]));
    }

    public function attemptLogin(): \CodeIgniter\HTTP\RedirectResponse
    {
        $key = (string) env('ignitegen.adminKey', '');

        if ($key === '') {
            $key = (string) (config('IgniteGen')->adminKey ?? '');
        }

        $key = trim($key);

        $presented = (string) ($this->request->getPost('admin_key') ?? '');

        if ($key === '' || $presented === '' || ! hash_equals($key, $presented)) {
            return redirect()->to(site_url('ignitegen/login'))->with('error', 'Invalid access key.');
        }

        session()->set('ignitegen_authenticated', true);

        return redirect()->to(site_url('ignitegen'));
    }

    public function logout(): \CodeIgniter\HTTP\RedirectResponse
    {
        session()->remove('ignitegen_authenticated');

        return redirect()->to(site_url('ignitegen/login'));
    }
}
