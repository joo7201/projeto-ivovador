<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Patient;
use App\Models\Dentist;
use App\Models\Procedure;
use App\Models\Appointment;
use App\Models\Treatment;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Pacientes fictícios
        Patient::insert([
            [
                'name' => 'Ana Silva Santos',
                'cpf' => '111.111.111-11',
                'birth_date' => '1985-04-12',
                'phone' => '(11) 98765-4321',
                'email' => 'ana.silva@email.com',
                'address' => 'Rua das Flores, 123, São Paulo - SP',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Carlos Eduardo Pereira',
                'cpf' => '222.222.222-22',
                'birth_date' => '1978-09-23',
                'phone' => '(11) 91234-5678',
                'email' => 'carlos.pereira@email.com',
                'address' => 'Av. Paulista, 456, São Paulo - SP',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Mariana Costa Lima',
                'cpf' => '333.333.333-33',
                'birth_date' => '1992-01-30',
                'phone' => '(11) 99887-7665',
                'email' => 'mariana.lima@email.com',
                'address' => 'Rua Oscar Freire, 789, São Paulo - SP',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // Dentistas fictícios
        Dentist::insert([
            [
                'name' => 'Dr. Roberto Almeida',
                'cro' => 'SP-12.345',
                'specialty' => 'Clínico Geral',
                'phone' => '(11) 93333-4444',
                'email' => 'roberto.almeida@consultorio.com',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Dra. Fernanda Souza',
                'cro' => 'SP-54.321',
                'specialty' => 'Ortodontia',
                'phone' => '(11) 95555-6666',
                'email' => 'fernanda.souza@consultorio.com',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Dr. Lucas Oliveira',
                'cro' => 'SP-98.765',
                'specialty' => 'Implodontia',
                'phone' => '(11) 97777-8888',
                'email' => 'lucas.oliveira@consultorio.com',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // Procedimentos fictícios
        Procedure::insert([
            [
                'name' => 'Limpeza dentária',
                'description' => 'Profilaxia e remoção de tártaro',
                'value' => 150.00,
                'estimated_time' => 40,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Restauração',
                'description' => 'Obturação de cárie com resina composta',
                'value' => 300.00,
                'estimated_time' => 50,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Clareamento',
                'description' => 'Clareamento dental a laser',
                'value' => 800.00,
                'estimated_time' => 90,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Extração',
                'description' => 'Extração de dente siso ou danificado',
                'value' => 250.00,
                'estimated_time' => 45,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Avaliação odontológica',
                'description' => 'Consulta de check-up e diagnóstico',
                'value' => 100.00,
                'estimated_time' => 30,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
