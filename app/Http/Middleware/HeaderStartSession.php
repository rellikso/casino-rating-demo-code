<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Session\SessionManager;
use Illuminate\Support\Facades\DB;

class HeaderStartSession
{
    /**
     * The session manager instance.
     *
     * @var \Illuminate\Session\SessionManager
     */
    protected $sessionManager;

    /**
     * Create a new session middleware instance.
     *
     * @return void
     */
    public function __construct(SessionManager $sessionManager)
    {
        $this->sessionManager = $sessionManager;
    }

    /**
     * Handle an incoming request.
     *
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        // Start the session using the session ID from header or create a new one
        $session = $this->startSession($request);

        // Put the session in the request
        $request->setLaravelSession($session);

        // Track if this is a new session
        $isNewSession = ! $request->hasHeader('X-Session-Id') || ! $this->sessionExists($request->header('X-Session-Id'));

        // Handle locale from header
        $this->handleLocale($request, $session);

        $response = $next($request);

        // Save the session data
        $this->saveSession($request);

        // If this was a new session, add the session ID to the response header
        if ($isNewSession) {
            $response->header('X-Session-Id', $session->getId());
        }

        return $response;
    }

    /**
     * Start the session for the given request.
     *
     * @return \Illuminate\Session\Store
     */
    protected function startSession(Request $request)
    {
        $sessionId = $request->header('X-Session-Id');

        $session = $this->getSession($sessionId);

        $session->start();

        return $session;
    }

    /**
     * Get the session implementation from the manager.
     *
     * @param  string|null  $sessionId
     * @return \Illuminate\Session\Store
     */
    protected function getSession($sessionId = null)
    {
        $session = $this->sessionManager->driver('database');

        // If we have a session ID, check if it exists in the database
        if ($sessionId) {
            // If session exists, use the provided ID
            if ($this->sessionExists($sessionId)) {
                $session->setId($sessionId);
            }
            // If session doesn't exist, we'll create a new one with a generated ID
            // but the provided ID will be discarded
        }

        return $session;
    }

    /**
     * Check if a session ID exists in the sessions table.
     *
     * @param  string  $sessionId
     * @return bool
     */
    protected function sessionExists($sessionId)
    {
        return DB::table('sessions')->where('id', $sessionId)->exists();
    }

    /**
     * Save the session data to storage.
     *
     * @return void
     */
    protected function saveSession(Request $request)
    {
        if (! $request->hasSession()) {
            return;
        }

        $session = $request->session();

        if ($session->isStarted()) {
            $session->save();
        }
    }

    /**
     * Handle locale from request header.
     *
     * @param  \Illuminate\Session\Store  $session
     * @return void
     */
    protected function handleLocale(Request $request, $session)
    {
        // Check for X-Session-Locale header
        $localeHeader = $request->header('X-Session-Locale');

        // Get available languages from config
        $availableLanguages = config('languages');

        // If header is present and value is in available languages, set session locale
        if ($localeHeader && in_array($localeHeader, $availableLanguages)) {
            $session->put('locale', $localeHeader);

            return;
        }

        // If header is missing or not valid and session locale isn't set, use app.locale
        if (! $session->has('locale')) {
            $session->put('locale', config('app.locale'));
        }
    }
}
