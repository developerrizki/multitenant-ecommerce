<?php
// app/Console/Commands/CreateTenantCommand.php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Tenant;
use Illuminate\Support\Str;

class CreateTenantCommand extends Command
{
    protected $signature = 'tenant:create {name} {email} {domain}';
    protected $description = 'Create a new tenant with database and domain';

    public function handle()
    {
        $name = $this->argument('name');
        $email = $this->argument('email');
        $domain = $this->argument('domain');

        // Validate email format
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->error('Invalid email format');
            return 1;
        }

        // Check if email already exists
        if (Tenant::where('email', $email)->exists()) {
            $this->error('Email already exists');
            return 1;
        }

        // Check if domain already exists
        if (\App\Models\Domain::where('domain', $domain)->exists()) {
            $this->error('Domain already exists');
            return 1;
        }

        try {
            $tenant = Tenant::create([
                'id' => Str::uuid(),
                'name' => $name,
                'email' => $email,
            ]);

            $tenant->domains()->create([
                'domain' => $domain,
            ]);

            $this->info("Tenant created successfully!");
            $this->info("ID: {$tenant->id}");
            $this->info("Name: {$tenant->name}");
            $this->info("Email: {$tenant->email}");
            $this->info("Domain: {$domain}");

            return 0;
        } catch (\Exception $e) {
            $this->error("Error creating tenant: {$e->getMessage()}");
            return 1;
        }
    }
}