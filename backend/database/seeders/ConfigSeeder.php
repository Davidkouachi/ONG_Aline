<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ConfigSeeder extends Seeder
{
    public function run(): void
    {

        DB::table('configs')->insert([
            'email' => 'nerosportpro@gmail.com',
            'adresse1' => 'ABIDJAN - Cocody Val Doyen',
            'adresse2' => 'Rue Booker Washington',
            'gps' => 'https://www.google.com/maps?q=5.333370,-4.000335&z=18',
            'gpsIframe' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3972.545188077429!2d-4.002961224950871!3d5.333391035847928!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0xfc1eb007174d969%3A0xfcb4d5f5656ad409!2sNERO%20SPORT%20MANAGEMENT!5e0!3m2!1sfr!2sci!4v1779315112141!5m2!1sfr!2sci',
            'jours_horaire' => 'Lundi – Vendredi : 08h – 18h',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('config_tels')->insert([
            [
                'code' => '+225', 
                'libelle' => '0700120011', 
                'created_at' => now(), 
                'updated_at' => now()
            ],
            [
                'code' => '+225', 
                'libelle' => '0100113131', 
                'created_at' => now(), 
                'updated_at' => now()
            ],
        ]);

        DB::table('config_socials')->insert([
            [
                'lien' => 'https://www.facebook.com/profile.php?id=100032396696635', 
                'libelle' => 'facebook',
                'icon' => 'fab fa-facebook-f',
                'created_at' => now(), 
                'updated_at' => now()
            ],
            [
                'lien' => 'https://www.instagram.com/nero_sport_management/', 
                'libelle' => 'instagram', 
                'icon' => 'fab fa-instagram',
                'created_at' => now(), 
                'updated_at' => now()
            ],
        ]);

        DB::table('type_publications')->insert([
            [
                'libelle' => 'Actualité', 
                'created_at' => now(), 
                'updated_at' => now()],
            [
                'libelle' => 'Conseil', 
                'created_at' => now(), 
                'updated_at' => now()
            ],
        ]);

        DB::table('mode_paiements')->insert([
            [
                'libelle' => 'MTN Money', 
                'lien' => 'https://www.greenpayci.com/img/logo/mtn-momo.png', 
                'created_at' => now(), 
                'updated_at' => now()],
            [
                'libelle' => 'Wave',
                'lien' => 'https://play-lh.googleusercontent.com/NgAdQMq9Mu2NTJredx6COxScVB3tp153h_bVKQTXUt9Aou0Lz1PfffaQt5jFN9jlBfo',
                'created_at' => now(), 
                'updated_at' => now()
            ],
            [
                'libelle' => 'Orange Money', 
                'lien' => 'https://www.wakatsera.com/wp-content/uploads/2018/09/logo-Orange.png', 
                'created_at' => now(), 
                'updated_at' => now()
            ],
            [
                'libelle' => 'Moov Money',
                'lien' => 'https://www.lenouvelliste.ma/wp-content/uploads/2025/11/Moov-Money.jpg',
                'created_at' => now(), 
                'updated_at' => now()
            ],
        ]);
    }
}