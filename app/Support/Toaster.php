<?php

namespace App\Support;

/**
 * Collects toast notifications in the session. They survive a redirect and are
 * printed once by the layouts.partial.toasts view.
 */
class Toaster
{
    private const KEY = 'toasts';

    public function success(string $message, string $title = ''): void
    {
        $this->add('success', $message, $title);
    }

    public function error(string $message, string $title = ''): void
    {
        $this->add('error', $message, $title);
    }

    public function warning(string $message, string $title = ''): void
    {
        $this->add('warning', $message, $title);
    }

    public function info(string $message, string $title = ''): void
    {
        $this->add('info', $message, $title);
    }

    /**
     * @return array<int, array{type: string, message: string, title: string}>
     */
    public function pull(): array
    {
        return session()->pull(self::KEY, []);
    }

    private function add(string $type, string $message, string $title): void
    {
        session()->push(self::KEY, compact('type', 'message', 'title'));
    }
}
