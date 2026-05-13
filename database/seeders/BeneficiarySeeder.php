<?php
namespace Database\Seeders;

use App\Models\Beneficiary;
use App\Models\User;
use Illuminate\Database\Seeder;

class BeneficiarySeeder extends Seeder
{
    protected array $names = [
        'Juan Dela Cruz', 'Maria Santos', 'Jose Rizal', 'Ana Gonzales', 'Pedro Reyes',
        'Luisa Mercado', 'Carlos Garcia', 'Sofia Lopez', 'Antonio Rivera', 'Isabella Cruz',
        'Manuel Ramos', 'Angela Flores', 'Francisco Torres', 'Carmen Mendoza', 'Ramon Villanueva',
        'Teresa Castro', 'Emilio Navarro', 'Lourdes Fernandez', 'Victor Jimenez', 'Gloria Morales',
        'Ricardo Alvarez', 'Mercedes Ortega', 'Fernando Guzman', 'Consuelo Delgado', 'Enrique Silva',
        'Esperanza Romero', 'Alberto Vasquez', 'Rosa Herrera', 'Eduardo Pena', 'Natividad Bautista',
        'Rogelio Delos Santos', 'Aurora Manalo', 'Domingo Villarosa', 'Perlita Agustin', 'Gregorio Javier',
        'Milagros Cunanan', 'Hilario David', 'Corazon Gonzaga', 'Bernardo Laxa', 'Rosario Verano',
        'Celestino Pingol', 'Leonila Manansala', 'Felipe Dizon', 'Salvacion Hizon', 'Nicanor Adriano',
        'Felicitas Pineda', 'Teodoro Quinto', 'Luzviminda Biscocho', 'Renato Layug', 'Imelda Pangilinan',
        'Rodolfo Suarez', 'Nenita Tuazon', 'Danilo Aragon', 'Rufina Canlas', 'Rolando Bunag',
        'Apolonia Magpantay', 'Arsenio Macaraeg', 'Leticia Paras', 'Generoso Villanueva', 'Jovita Laureano',
        'Santiago Guevarra', 'Maxima Bautista', 'Isidro Dumaual', 'Lilian Paguio', 'Froilan Francisco',
        'Cristina Santiago', 'Alberto Paulino', 'Concepcion Arce', 'Reynaldo Tibayan', 'Visitacion Gamboa',
        'Tomas Banal', 'Teresita Lacsamana', 'Melchor Salazar', 'Belen Adamos', 'Leopoldo Sarmiento',
        'Gregoria Laborte', 'Danilo Abella', 'Avelina Pureza', 'Roberto Clemente', 'Rosalinda Asuncion',
        'Amado Dimagiba', 'Hilaria Mercader', 'Nestor Cabrera', 'Remedios Ocampo', 'Rufo Catacutan',
        'Brigida Tumang', 'Oscar Belmonte', 'Nieves Tolentino', 'Bienvenido Paez', 'Fe Carreon',
        'Servando Macaspac', 'Andrea Tiangco', 'Laureano Vergara', 'Marilyn Lucido', 'Mario Roldan',
        'Virginia Carpio', 'Ernesto Magtanggol', 'Celestina Apolinario', 'Crispin Valdez', 'Asuncion Rivera',
    ];

    protected array $barangays = [
        'Barangay Poblacion', 'Barangay San Jose', 'Barangay Santo Niño', 'Barangay San Miguel',
        'Barangay San Roque', 'Barangay San Isidro', 'Barangay San Antonio', 'Barangay San Vicente',
        'Barangay San Pedro', 'Barangay San Juan',
    ];

    protected array $cities = [
        'Manila', 'Quezon City', 'Caloocan', 'Pasig', 'Makati',
        'Taguig', 'Mandaluyong', 'Marikina', 'Pasay', 'Parañaque',
    ];

    protected array $incomeSources = [
        'Self-Employed', 'Laborer', 'Vendor', 'Driver', 'Domestic Helper',
        'Construction Worker', 'Utility Worker', 'None', 'Tricycle Driver', 'Gardener',
    ];

    protected array $occupations = [
        'None', 'Street Vendor', 'Construction Worker', 'Tricycle Driver', 'Housekeeper',
        'Janitor', 'Security Guard', 'Farmer', 'Fisherman', 'Utility Worker',
    ];

    public function run(): void
    {
        $categories = [
            'Senior Citizen' => 30,
            'PWD' => 20,
            'Single Parent' => 25,
            'Unemployed' => 15,
            'Disaster Victim' => 10,
        ];

        $counter = 0;
        foreach ($categories as $category => $count) {
            for ($i = 0; $i < $count; $i++) {
                $name = $this->names[$counter];
                $barangay = $this->barangays[$counter % count($this->barangays)];
                $city = $this->cities[$counter % count($this->cities)];
                $incomeSource = $this->incomeSources[array_rand($this->incomeSources)];
                $occupation = $this->occupations[array_rand($this->occupations)];
                $isActive = $counter < 85 ? 'active' : ($counter < 95 ? 'pending_verification' : 'inactive');

                $user = User::create([
                    'name' => $name,
                    'email' => 'beneficiary' . ($counter + 1) . '@example.com',
                    'password' => bcrypt('password'),
                    'role' => 'beneficiary',
                    'email_verified_at' => now(),
                    'is_active' => $isActive === 'active',
                ]);

                Beneficiary::create([
                    'user_id' => $user->id,
                    'date_of_birth' => now()->subYears(rand(20, 80))->subDays(rand(0, 365)),
                    'gender' => $counter % 2 === 0 ? 'Male' : 'Female',
                    'civil_status' => ['Single', 'Married', 'Widowed', 'Separated'][array_rand(['Single', 'Married', 'Widowed', 'Separated'])],
                    'blood_type' => ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'][array_rand(['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'])],
                    'phone' => '09' . rand(10, 99) . rand(1000000, 9999999),
                    'address_street' => rand(1, 999) . ' ' . ['Rizal St.', 'Mabini St.', 'Aguinaldo St.', 'Bonifacio St.', 'Luna St.'][array_rand(['Rizal St.', 'Mabini St.', 'Aguinaldo St.', 'Bonifacio St.', 'Luna St.'])],
                    'address_barangay' => $barangay,
                    'city' => $city,
                    'province' => 'Metro Manila',
                    'zip_code' => (string) rand(1000, 9999),
                    'social_pension_id' => $category === 'Senior Citizen' ? 'SPN-' . str_pad($counter + 1, 6, '0', STR_PAD_LEFT) : null,
                    'pwd_id' => $category === 'PWD' ? 'PWD-' . str_pad($counter + 1, 6, '0', STR_PAD_LEFT) : null,
                    'philhealth_number' => rand(0, 1) ? (string) rand(100000000000, 999999999999) : null,
                    'national_id' => rand(0, 1) ? (string) rand(1000000000000, 9999999999999) : null,
                    'household_size' => rand(1, 10),
                    'dependents_count' => rand(0, 6),
                    'monthly_income' => rand(1000, 50000),
                    'income_source' => $incomeSource,
                    'occupation' => $occupation,
                    'beneficiary_category' => $category,
                    'medical_conditions' => rand(0, 1) ? ['None', 'Hypertension', 'Diabetes', 'Asthma', 'Heart Disease', 'Arthritis'][array_rand(['None', 'Hypertension', 'Diabetes', 'Asthma', 'Heart Disease', 'Arthritis'])] : null,
                    'emergency_contact_name' => $this->names[array_rand($this->names)],
                    'emergency_contact_phone' => '09' . rand(10, 99) . rand(1000000, 9999999),
                    'emergency_contact_relationship' => ['Spouse', 'Child', 'Parent', 'Sibling', 'Relative'][array_rand(['Spouse', 'Child', 'Parent', 'Sibling', 'Relative'])],
                    'status' => $isActive,
                ]);

                $counter++;
            }
        }
    }
}
