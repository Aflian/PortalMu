<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\DB;

abstract class TestCase extends BaseTestCase
{
    protected function setUpTraits()
    {
        $driver = DB::connection()->getDriverName();
        $name = (string) DB::connection()->getDatabaseName();

        if ($driver !== 'sqlite' || $name !== ':memory:') {
            self::fail(
                'Tes berjalan dengan basis data nyata ('.$driver.': '.basename($name).') sehingga migrasi tes akan menghapusnya. '
                .'Biasanya karena config cache aktif dan menimpa phpunit.xml. '
                .'Jalankan `php artisan config:clear` lalu ulangi, atau pakai `composer run test`.'
            );
        }

        return parent::setUpTraits();
    }
}
