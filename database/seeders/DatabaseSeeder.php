<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
       
        
        
          DB::table('utenti')->insert([
            ['nome' => 'Admin', 'cognome' => 'Admin', 'data_di_nascita' => '1901/01/01', 'genere' => 'm', 'indirizzo' => 'via rupoli', 'telefono' => '2948473848347', 'email' => 'aaaaaaaaa@gmail.com', 'username' => 'adminadmin', 'password' => Hash::make('COruCOru'), 'ruolo' => 'amministratore'],
            
            ['nome' => 'clin', 'cognome' => 'clin', 'data_di_nascita' => '1901/01/01', 'genere' => 'm', 'indirizzo' => 'via rupoli', 'telefono' => '2948473848347', 'email' => 'bbbbbbbbb@gmail.com', 'username' => 'clinclin', 'password' => Hash::make('COruCOru'), 'ruolo' => 'medico'],
            
            ['nome' => 'pazi', 'cognome' => 'pazi', 'data_di_nascita' => '1901/01/01', 'genere' => 'm', 'indirizzo' => 'via rupoli', 'telefono' => '2948473848347', 'email' => 'dddddddddd@gmail.com', 'username' => 'pazipazi', 'password' => Hash::make('COruCOru'), 'ruolo' => 'paziente'],
            
            
        ]);
        
        
        DB::table('pazienti')->insert([
            ['id_utente' =>3],
        ]);
        
        DB::table('medici')->insert([
            ['id_utente' =>2, 'ruolo' => 'ruolo1', 'specializzazione' => 'spec1'],
        ]);
        
        DB::table('pazienti_medici')->insert([
            ['id_paziente' =>1, 'id_medico' =>1],
        ]);
       /* 
        DB::table('disturbi')->insert([
            ['nome' => 'disturbo muscolare', 'descrizione' => 'disturbo dei muscoli'],
            ['nome' => 'disturbo articolare', 'descrizione' => 'disturbo delle articolazioni'],
            ['nome' => 'disturbo osseo', 'descrizione' => 'disturbo delle ossa'],
        ]);
        
        DB::table('disturbi_paziente')->insert([
            ['id_paziente' =>1, 'id_disturbo' =>1],
           
        ]); */
    }
}
