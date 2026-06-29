<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Commune;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Admin par défaut
        User::create([
            'username' => 'admin',
            'fullname' => 'Administrateur Général',
            'password' => Hash::make('1234'),
            'role'     => 'Admin',
            'commune'  => 'National',
        ]);

        // Communes initiales
        $communes = [
            ['name' => 'Casablanca',   'region' => 'Casablanca-Settat',             'mosques' => 120, 'hospitals' => 35, 'ports' => 2],
            ['name' => 'Mohammédia',   'region' => 'Casablanca-Settat',             'mosques' => 34,  'hospitals' => 6,  'ports' => 1],
            ['name' => 'El Jadida',    'region' => 'Casablanca-Settat',             'mosques' => 42,  'hospitals' => 8,  'ports' => 1],
            ['name' => 'Khouribga',    'region' => 'Casablanca-Settat',             'mosques' => 38,  'hospitals' => 5,  'ports' => 0],
            ['name' => 'Settat',       'region' => 'Casablanca-Settat',             'mosques' => 29,  'hospitals' => 4,  'ports' => 0],
            ['name' => 'Rabat',        'region' => 'Rabat-Salé-Kénitra',           'mosques' => 85,  'hospitals' => 22, 'ports' => 0],
            ['name' => 'Salé',         'region' => 'Rabat-Salé-Kénitra',           'mosques' => 74,  'hospitals' => 9,  'ports' => 0],
            ['name' => 'Kénitra',      'region' => 'Rabat-Salé-Kénitra',           'mosques' => 55,  'hospitals' => 11, 'ports' => 1],
            ['name' => 'Tanger',       'region' => 'Tanger-Tétouan-Al Hoceïma',   'mosques' => 90,  'hospitals' => 18, 'ports' => 3],
            ['name' => 'Tétouan',      'region' => 'Tanger-Tétouan-Al Hoceïma',   'mosques' => 48,  'hospitals' => 8,  'ports' => 0],
            ['name' => 'Al Hoceïma',   'region' => 'Tanger-Tétouan-Al Hoceïma',   'mosques' => 22,  'hospitals' => 4,  'ports' => 1],
            ['name' => 'Fès',          'region' => 'Fès-Meknès',                   'mosques' => 110, 'hospitals' => 19, 'ports' => 0],
            ['name' => 'Meknès',       'region' => 'Fès-Meknès',                   'mosques' => 80,  'hospitals' => 14, 'ports' => 0],
            ['name' => 'Taza',         'region' => 'Fès-Meknès',                   'mosques' => 31,  'hospitals' => 5,  'ports' => 0],
            ['name' => 'Marrakech',    'region' => 'Marrakech-Safi',               'mosques' => 115, 'hospitals' => 24, 'ports' => 0],
            ['name' => 'Safi',         'region' => 'Marrakech-Safi',               'mosques' => 46,  'hospitals' => 7,  'ports' => 2],
            ['name' => 'Essaouira',    'region' => 'Marrakech-Safi',               'mosques' => 25,  'hospitals' => 3,  'ports' => 1],
            ['name' => 'Agadir',       'region' => 'Souss-Massa',                  'mosques' => 68,  'hospitals' => 15, 'ports' => 2],
            ['name' => 'Taroudant',    'region' => 'Souss-Massa',                  'mosques' => 35,  'hospitals' => 4,  'ports' => 0],
            ['name' => 'Tiznit',       'region' => 'Souss-Massa',                  'mosques' => 24,  'hospitals' => 3,  'ports' => 0],
            ['name' => 'Béni Mellal',  'region' => 'Béni Mellal-Khénifra',        'mosques' => 45,  'hospitals' => 8,  'ports' => 0],
            ['name' => 'Khénifra',     'region' => 'Béni Mellal-Khénifra',        'mosques' => 28,  'hospitals' => 4,  'ports' => 0],
            ['name' => 'Oujda',        'region' => 'L\'Oriental',                  'mosques' => 62,  'hospitals' => 12, 'ports' => 0],
            ['name' => 'Nador',        'region' => 'L\'Oriental',                  'mosques' => 40,  'hospitals' => 6,  'ports' => 2],
            ['name' => 'Errachidia',   'region' => 'Drâa-Tafilalet',              'mosques' => 33,  'hospitals' => 5,  'ports' => 0],
            ['name' => 'Ouarzazate',   'region' => 'Drâa-Tafilalet',              'mosques' => 26,  'hospitals' => 4,  'ports' => 0],
            ['name' => 'Guelmim',      'region' => 'Guelmim-Oued Noun',            'mosques' => 28,  'hospitals' => 4,  'ports' => 0],
            ['name' => 'Laâyoune',     'region' => 'Laâyoune-Sakia El Hamra',     'mosques' => 35,  'hospitals' => 7,  'ports' => 1],
            ['name' => 'Dakhla',       'region' => 'Dakhla-Oued Ed-Dahab',        'mosques' => 20,  'hospitals' => 3,  'ports' => 2],
        ];

        foreach ($communes as $c) {
            Commune::create($c);
        }
    }
}
