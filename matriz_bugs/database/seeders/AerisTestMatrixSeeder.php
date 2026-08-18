<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AerisTestMatrixSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Apagamos las llaves foráneas para poder limpiar las tablas sin errores
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        // 2. Limpiamos las tablas en el orden correcto
        DB::table('test_cases')->truncate();
        DB::table('modules')->truncate();
        DB::table('devices')->truncate();

        // 3. Inyectamos tu código SQL nativo
        $sql = <<<SQL
            -- Dispositivos
            INSERT INTO devices (code, name, platform, profile) VALUES
              ('RPI',    'Raspberry Pi',             'Raspbian / openNDS',    NULL),
              ('RUT2M',  'Teltonika RUT2M / RUT241', 'RutOS / CoovaChilli',   'rut2m-wifi'),
              ('RUT9M',  'Teltonika RUT956 / RUT9M', 'RutOS / CoovaChilli',   'rut9m-wifi'),
              ('RUTX09', 'Teltonika RUTX09',         'RutOS / CoovaChilli',   'rutx09-vlan'),
              ('PEP',    'Peplink BR1 Mini',         'InControl 2',           'br1-mini'),
              ('UNF',    'UniFi',                    'Cloud Connector / API', NULL);

            -- Módulos
            INSERT INTO modules (device_id, name) VALUES
              (1, 'Setup'), (1, 'Adopción'), (1, 'Portal cautivo'), (1, 'Firewall'),
              (1, 'Config Sync'), (1, 'Session Tiers'), (1, 'Telemetría'), 
              (1, 'API Local'), (1, 'Cron'), (1, 'Seguridad'),
              (2, 'Provisioning'), (2, 'Portal cautivo'), (2, 'Agente'), (2, 'Conectividad'), (2, 'Seguridad'),
              (3, 'Provisioning'), (3, 'Portal cautivo'), (3, 'Agente'), (3, 'Seguridad'),
              (4, 'Provisioning'), (4, 'Firewall'), (4, 'Portal cautivo'), (4, 'Agente'), (4, 'Regresión'), (4, 'Seguridad'),
              (5, 'Provisioning'), (5, 'Seguridad'),
              (6, 'Provisioning'), (6, 'Idempotencia'), (6, 'Seguridad');
SQL;

        // Ejecutamos la primera parte (Catálogos)
        DB::unprepared($sql);

        // 4. Te sugiero pegar aquí el resto de tus INSERT INTO test_cases de tu archivo SQL original
        // usando la misma función DB::unprepared($sql_test_cases); para mantener el código ordenado.

        // 5. Encendemos las llaves foráneas de nuevo
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }
}