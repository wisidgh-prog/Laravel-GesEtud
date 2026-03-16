<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Matiere;
use App\Models\Note;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Monolog\Handler\RollbarHandler;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        //creer un utilisateur admin avec nom email password et role admin

        User::create([
            'name' => 'Administrateur',
            'email' => 'admin@example.com',
            'password'=> Hash::make('password'),
            'role' => 'admin',
        ]);
       //creer des etudiant fictif avec nom email et les stocker dans Etudiant
        $Etudiant = [
            ['name' =>'ODg Karim','email'=>'odg.karim@example.com'],
            ['name' =>'Moussaoui Yassine','email'=>'moussaoui.yassine@example.com'],
            ['name' =>'Bouzid Amine','email'=>'bouzid.amine@example.com'],
        ];
        //avec les donnee de etudiant ,creer utilisateur avec role etudaint
        foreach ($Etudiant as $data) {
            User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make('password'),
                'role' => 'etudiant',
            ]);
        }

        //creer les matieres
        $matiere =['Maths','Physique','Informatique'];
        foreach($matiere as $nom){
            Matiere::create(['nom'=>$nom]);
        }

    }
}
