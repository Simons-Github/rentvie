<?php

namespace App\Support;

final class PortfolioDemo
{
    public static function registrationEnabled(): bool
    {
        if (! app()->environment(['local', 'testing'])) {
            return false;
        }

        return (bool) config('rentvie.registration_enabled');
    }

    public static function isIndexable(): bool
    {
        return (bool) config('rentvie.indexable');
    }

    public static function usesSampleDocuments(): bool
    {
        if (! app()->environment(['local', 'testing'])) {
            return true;
        }

        $configured = config('rentvie.sample_documents_only');

        if ($configured === null || $configured === '') {
            return false;
        }

        return filter_var($configured, FILTER_VALIDATE_BOOLEAN);
    }

    public static function showsDemoApplicantLogin(): bool
    {
        if (! (bool) config('rentvie.show_demo_accounts')) {
            return false;
        }

        $email = config('rentvie.demo_applicant_email');
        $password = config('rentvie.demo_applicant_password');

        return is_string($email) && $email !== '' && is_string($password) && $password !== '';
    }

    public static function robotsContent(): string
    {
        if (self::isIndexable()) {
            return "User-agent: *\nDisallow:\n";
        }

        return "User-agent: *\nDisallow: /\n";
    }
}
