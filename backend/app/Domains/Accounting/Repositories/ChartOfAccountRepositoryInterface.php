<?php

namespace App\Domains\Accounting\Repositories;

use App\Domains\Accounting\Models\ChartOfAccount;
use Illuminate\Database\Eloquent\Collection;

interface ChartOfAccountRepositoryInterface
{
    public function getAll(array $filters = []): Collection;
    public function findById(int $id): ?ChartOfAccount;
    public function findByCode(string $code): ?ChartOfAccount;
    public function findBySystemName(string $systemName): ?ChartOfAccount;
    public function create(array $data): ChartOfAccount;
    public function update(int $id, array $data): ChartOfAccount;
    public function delete(int $id): bool;
    public function getTree(): array;
    public function getActiveAccounts(): Collection;
    public function getAccountsByType(string $type): Collection;
}