<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use LogicException;

class OrderNumberGenerator
{
    public const PREFIX = 'BK-';

    /**
     * Must run inside the transaction that saves the order. The UPDATE locks the
     * counter row until that transaction ends, so two orders placed at the same
     * moment queue up here, and a failed order gives its number back.
     */
    public function next(): string
    {
        if (DB::transactionLevel() === 0) {
            throw new LogicException('Order numbers must be generated inside a transaction.');
        }

        DB::table('sequences')->where('name', 'orders')->increment('value');

        return self::PREFIX.DB::table('sequences')->where('name', 'orders')->value('value');
    }
}
