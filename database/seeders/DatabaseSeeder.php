<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Company;
use App\Models\Applicant;
use App\Models\JobCategory;
use App\Models\Job;
use App\Models\Application;
use App\Models\Bookmark;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        /*
        |--------------------------------------------------------------------------
        | Admin User
        |--------------------------------------------------------------------------
        */

        User::create([
            'name' => 'Admin CareerHub',
            'email' => 'admin@careerhub.test',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        /*
        |-----------------------------
        
        ---------------------------------------------
        | Job Categories
        |--------------------------------------------------------------------------
        */

        $categories = [
            'Information Technology',
            'Marketing',
            'Finance',
            'Design',
            'Human Resource',
        ];

        foreach ($categories as $category) {
            JobCategory::create([
                'name' => $category,
                'slug' => Str::slug($category),
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Company Users + Company Profiles
        |--------------------------------------------------------------------------
        */

        $companyData = [
            [
                'user_name' => 'TechNova Indonesia',
                'user_email' => 'company1@careerhub.test',
                'company_name' => 'TechNova Indonesia',
                'phone' => '081234567801',
                'address' => 'Yogyakarta',
                'website' => 'https://technova.test',
                'description' => 'Perusahaan teknologi yang bergerak pada pengembangan aplikasi web, mobile, dan sistem informasi.',
                'logo_url' => 'https://placehold.co/200x200?text=TechNova',
                'verification_status' => 'approved',
            ],
            [
                'user_name' => 'Kreativa Digital',
                'user_email' => 'company2@careerhub.test',
                'company_name' => 'Kreativa Digital',
                'phone' => '081234567802',
                'address' => 'Sleman',
                'website' => 'https://kreativa.test',
                'description' => 'Agensi digital kreatif yang fokus pada branding, social media management, dan desain visual.',
                'logo_url' => 'https://placehold.co/200x200?text=Kreativa',
                'verification_status' => 'pending',
            ],
            [
                'user_name' => 'Nusantara Finance Group',
                'user_email' => 'company3@careerhub.test',
                'company_name' => 'Nusantara Finance Group',
                'phone' => '081234567803',
                'address' => 'Jakarta',
                'website' => 'https://nusantarafinance.test',
                'description' => 'Perusahaan jasa keuangan yang menyediakan layanan pembiayaan, analisis keuangan, dan konsultasi bisnis.',
                'logo_url' => 'https://placehold.co/200x200?text=NFG',
                'verification_status' => 'approved',
            ],
        ];

        $companies = collect();

        foreach ($companyData as $data) {
            $user = User::create([
                'name' => $data['user_name'],
                'email' => $data['user_email'],
                'password' => Hash::make('password'),
                'role' => 'company',
            ]);

            $company = Company::create([
                'user_id' => $user->id,
                'name' => $data['company_name'],
                'email' => $data['user_email'],
                'phone' => $data['phone'],
                'address' => $data['address'],
                'website' => $data['website'],
                'description' => $data['description'],
                'logo_url' => $data['logo_url'],
                'verification_status' => $data['verification_status'],
            ]);

            $companies->push($company);
        }

        /*
        |--------------------------------------------------------------------------
        | Applicant Users + Applicant Profiles
        |--------------------------------------------------------------------------
        */

        $applicantData = [
            [
                'name' => 'Andi Pratama',
                'email' => 'applicant1@careerhub.test',
                'phone' => '082111111101',
                'address' => 'Yogyakarta',
                'education' => 'S1 Sistem Informasi',
                'skills' => 'Laravel, MySQL, HTML, CSS, Git',
                'experience' => 'Pernah membuat aplikasi event kampus menggunakan Laravel.',
                'cv_url' => 'https://placehold.co/600x800?text=CV+Andi',
            ],
            [
                'name' => 'Sinta Maharani',
                'email' => 'applicant2@careerhub.test',
                'phone' => '082111111102',
                'address' => 'Bantul',
                'education' => 'S1 Informatika',
                'skills' => 'UI Design, Figma, Canva, Adobe Illustrator',
                'experience' => 'Aktif membuat desain konten untuk organisasi kampus.',
                'cv_url' => 'https://placehold.co/600x800?text=CV+Sinta',
            ],
            [
                'name' => 'Bima Saputra',
                'email' => 'applicant3@careerhub.test',
                'phone' => '082111111103',
                'address' => 'Sleman',
                'education' => 'D3 Manajemen Informatika',
                'skills' => 'PHP, Laravel, JavaScript, Bootstrap',
                'experience' => 'Magang sebagai junior web developer selama 3 bulan.',
                'cv_url' => 'https://placehold.co/600x800?text=CV+Bima',
            ],
            [
                'name' => 'Dewi Lestari',
                'email' => 'applicant4@careerhub.test',
                'phone' => '082111111104',
                'address' => 'Magelang',
                'education' => 'S1 Manajemen',
                'skills' => 'Digital Marketing, Copywriting, SEO, Meta Ads',
                'experience' => 'Mengelola akun media sosial UMKM lokal.',
                'cv_url' => 'https://placehold.co/600x800?text=CV+Dewi',
            ],
            [
                'name' => 'Rizky Ramadhan',
                'email' => 'applicant5@careerhub.test',
                'phone' => '082111111105',
                'address' => 'Solo',
                'education' => 'S1 Akuntansi',
                'skills' => 'Excel, Accounting, Financial Report, Data Entry',
                'experience' => 'Membantu pembukuan sederhana untuk bisnis keluarga.',
                'cv_url' => 'https://placehold.co/600x800?text=CV+Rizky',
            ],
            [
                'name' => 'Nabila Putri',
                'email' => 'applicant6@careerhub.test',
                'phone' => '082111111106',
                'address' => 'Semarang',
                'education' => 'S1 Psikologi',
                'skills' => 'Recruitment, Interview, HR Administration, Communication',
                'experience' => 'Menjadi panitia rekrutmen organisasi kampus.',
                'cv_url' => 'https://placehold.co/600x800?text=CV+Nabila',
            ],
        ];

        $applicants = collect();

        foreach ($applicantData as $data) {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make('password'),
                'role' => 'applicant',
            ]);

            $applicant = Applicant::create([
                'user_id' => $user->id,
                'name' => $data['name'],
                'phone' => $data['phone'],
                'address' => $data['address'],
                'education' => $data['education'],
                'skills' => $data['skills'],
                'experience' => $data['experience'],
                'cv_url' => $data['cv_url'],
            ]);

            $applicants->push($applicant);
        }

        /*
        |--------------------------------------------------------------------------
        | Jobs
        |--------------------------------------------------------------------------
        */

        $categoryIds = JobCategory::pluck('id', 'slug');

        $jobData = [
            [
                'company_id' => $companies[0]->id,
                'job_category_id' => $categoryIds['information-technology'],
                'title' => 'Junior Laravel Developer',
                'description' => 'Membantu tim dalam mengembangkan aplikasi web berbasis Laravel untuk kebutuhan bisnis dan operasional.',
                'requirements' => 'Memahami PHP, Laravel, MySQL, Blade, dan dasar Git.',
                'location' => 'Yogyakarta',
                'employment_type' => 'full-time',
                'salary_min' => 3500000,
                'salary_max' => 6000000,
                'deadline' => now()->addDays(30)->toDateString(),
                'status' => 'active',
            ],
            [
                'company_id' => $companies[0]->id,
                'job_category_id' => $categoryIds['information-technology'],
                'title' => 'Frontend Developer Intern',
                'description' => 'Mengerjakan tampilan website menggunakan HTML, CSS, Tailwind CSS, dan JavaScript.',
                'requirements' => 'Memahami HTML, CSS, JavaScript, responsive design, dan dasar UI.',
                'location' => 'Yogyakarta',
                'employment_type' => 'internship',
                'salary_min' => 1000000,
                'salary_max' => 2000000,
                'deadline' => now()->addDays(25)->toDateString(),
                'status' => 'active',
            ],
            [
                'company_id' => $companies[0]->id,
                'job_category_id' => $categoryIds['information-technology'],
                'title' => 'IT Support Specialist',
                'description' => 'Menangani troubleshooting perangkat, jaringan dasar, dan kebutuhan teknis internal perusahaan.',
                'requirements' => 'Memahami hardware komputer, jaringan dasar, instalasi software, dan komunikasi teknis.',
                'location' => 'Sleman',
                'employment_type' => 'contract',
                'salary_min' => 3000000,
                'salary_max' => 4500000,
                'deadline' => now()->addDays(20)->toDateString(),
                'status' => 'active',
            ],
            [
                'company_id' => $companies[1]->id,
                'job_category_id' => $categoryIds['design'],
                'title' => 'UI UX Designer',
                'description' => 'Membuat desain antarmuka aplikasi web dan mobile yang modern, bersih, dan mudah digunakan.',
                'requirements' => 'Menguasai Figma, design system, wireframe, prototype, dan user flow.',
                'location' => 'Yogyakarta',
                'employment_type' => 'full-time',
                'salary_min' => 3500000,
                'salary_max' => 5500000,
                'deadline' => now()->addDays(35)->toDateString(),
                'status' => 'active',
            ],
            [
                'company_id' => $companies[1]->id,
                'job_category_id' => $categoryIds['marketing'],
                'title' => 'Social Media Specialist',
                'description' => 'Mengelola konten media sosial, membuat kalender konten, dan meningkatkan engagement brand.',
                'requirements' => 'Memahami Instagram, TikTok, copywriting, content planning, dan analisis insight.',
                'location' => 'Sleman',
                'employment_type' => 'part-time',
                'salary_min' => 2000000,
                'salary_max' => 3500000,
                'deadline' => now()->addDays(28)->toDateString(),
                'status' => 'active',
            ],
            [
                'company_id' => $companies[1]->id,
                'job_category_id' => $categoryIds['marketing'],
                'title' => 'Digital Marketing Intern',
                'description' => 'Membantu campaign digital, riset konten, optimasi SEO sederhana, dan laporan performa konten.',
                'requirements' => 'Tertarik pada digital marketing, mampu menulis caption, dan memahami tren media sosial.',
                'location' => 'Remote',
                'employment_type' => 'internship',
                'salary_min' => 800000,
                'salary_max' => 1500000,
                'deadline' => now()->addDays(18)->toDateString(),
                'status' => 'active',
            ],
            [
                'company_id' => $companies[2]->id,
                'job_category_id' => $categoryIds['finance'],
                'title' => 'Finance Staff',
                'description' => 'Membantu pencatatan transaksi, penyusunan laporan keuangan, dan administrasi keuangan perusahaan.',
                'requirements' => 'Memahami akuntansi dasar, Microsoft Excel, dan laporan keuangan.',
                'location' => 'Jakarta',
                'employment_type' => 'full-time',
                'salary_min' => 4000000,
                'salary_max' => 6500000,
                'deadline' => now()->addDays(40)->toDateString(),
                'status' => 'active',
            ],
            [
                'company_id' => $companies[2]->id,
                'job_category_id' => $categoryIds['finance'],
                'title' => 'Data Entry Finance',
                'description' => 'Menginput data transaksi keuangan dan memastikan dokumen administrasi tersusun rapi.',
                'requirements' => 'Teliti, menguasai Excel, mampu bekerja dengan data angka, dan bertanggung jawab.',
                'location' => 'Jakarta',
                'employment_type' => 'contract',
                'salary_min' => 3000000,
                'salary_max' => 4500000,
                'deadline' => now()->addDays(22)->toDateString(),
                'status' => 'active',
            ],
            [
                'company_id' => $companies[2]->id,
                'job_category_id' => $categoryIds['human-resource'],
                'title' => 'HR Recruitment Officer',
                'description' => 'Mengelola proses rekrutmen, screening CV, interview awal, dan administrasi kandidat.',
                'requirements' => 'Memahami proses rekrutmen, komunikasi baik, teliti, dan mampu bekerja dengan target.',
                'location' => 'Jakarta',
                'employment_type' => 'full-time',
                'salary_min' => 4500000,
                'salary_max' => 7000000,
                'deadline' => now()->addDays(32)->toDateString(),
                'status' => 'active',
            ],
            [
                'company_id' => $companies[0]->id,
                'job_category_id' => $categoryIds['design'],
                'title' => 'Graphic Designer Freelance',
                'description' => 'Membuat desain poster, banner digital, dan kebutuhan visual untuk campaign perusahaan.',
                'requirements' => 'Menguasai Canva, Photoshop, Illustrator, dan memiliki portofolio desain.',
                'location' => 'Remote',
                'employment_type' => 'freelance',
                'salary_min' => 1500000,
                'salary_max' => 3000000,
                'deadline' => now()->addDays(15)->toDateString(),
                'status' => 'active',
            ],
            [
                'company_id' => $companies[1]->id,
                'job_category_id' => $categoryIds['marketing'],
                'title' => 'Content Creator',
                'description' => 'Membuat ide konten, menulis script pendek, dan membantu produksi konten video.',
                'requirements' => 'Kreatif, mengikuti tren TikTok dan Instagram, percaya diri di depan kamera menjadi nilai tambah.',
                'location' => 'Yogyakarta',
                'employment_type' => 'part-time',
                'salary_min' => 1500000,
                'salary_max' => 3000000,
                'deadline' => now()->addDays(12)->toDateString(),
                'status' => 'inactive',
            ],
            [
                'company_id' => $companies[2]->id,
                'job_category_id' => $categoryIds['human-resource'],
                'title' => 'HR Admin Intern',
                'description' => 'Membantu administrasi HR, pengarsipan dokumen, dan pendataan kandidat.',
                'requirements' => 'Mahasiswa akhir diperbolehkan, teliti, komunikatif, dan mampu menggunakan Google Workspace.',
                'location' => 'Jakarta',
                'employment_type' => 'internship',
                'salary_min' => 1000000,
                'salary_max' => 1800000,
                'deadline' => now()->subDays(5)->toDateString(),
                'status' => 'closed',
            ],
        ];

        $jobs = collect();

        foreach ($jobData as $index => $data) {
            $job = Job::create([
                'company_id' => $data['company_id'],
                'job_category_id' => $data['job_category_id'],
                'title' => $data['title'],
                'slug' => Str::slug($data['title']) . '-' . ($index + 1),
                'description' => $data['description'],
                'requirements' => $data['requirements'],
                'location' => $data['location'],
                'employment_type' => $data['employment_type'],
                'salary_min' => $data['salary_min'],
                'salary_max' => $data['salary_max'],
                'deadline' => $data['deadline'],
                'status' => $data['status'],
            ]);

            $jobs->push($job);
        }

        /*
        |--------------------------------------------------------------------------
        | Applications
        |--------------------------------------------------------------------------
        */

        $applicationData = [
            [
                'job_id' => $jobs[0]->id,
                'applicant_id' => $applicants[0]->id,
                'cover_letter' => 'Saya tertarik dengan posisi Junior Laravel Developer karena memiliki pengalaman membuat project Laravel untuk tugas kuliah.',
                'status' => 'submitted',
            ],
            [
                'job_id' => $jobs[0]->id,
                'applicant_id' => $applicants[2]->id,
                'cover_letter' => 'Saya memiliki pengalaman magang sebagai web developer dan ingin berkembang bersama TechNova.',
                'status' => 'reviewed',
            ],
            [
                'job_id' => $jobs[1]->id,
                'applicant_id' => $applicants[1]->id,
                'cover_letter' => 'Saya ingin belajar lebih dalam tentang frontend development dan responsive design.',
                'status' => 'interview',
            ],
            [
                'job_id' => $jobs[3]->id,
                'applicant_id' => $applicants[1]->id,
                'cover_letter' => 'Saya memiliki minat kuat di bidang UI UX dan terbiasa menggunakan Figma.',
                'status' => 'submitted',
            ],
            [
                'job_id' => $jobs[4]->id,
                'applicant_id' => $applicants[3]->id,
                'cover_letter' => 'Saya memiliki pengalaman mengelola media sosial UMKM dan memahami content planning.',
                'status' => 'accepted',
            ],
            [
                'job_id' => $jobs[6]->id,
                'applicant_id' => $applicants[4]->id,
                'cover_letter' => 'Saya tertarik pada posisi Finance Staff karena sesuai dengan latar belakang pendidikan saya.',
                'status' => 'reviewed',
            ],
            [
                'job_id' => $jobs[8]->id,
                'applicant_id' => $applicants[5]->id,
                'cover_letter' => 'Saya memiliki pengalaman dalam proses rekrutmen organisasi kampus dan tertarik bekerja di bidang HR.',
                'status' => 'interview',
            ],
            [
                'job_id' => $jobs[9]->id,
                'applicant_id' => $applicants[1]->id,
                'cover_letter' => 'Saya ingin mengambil project freelance desain untuk menambah portofolio.',
                'status' => 'submitted',
            ],
            [
                'job_id' => $jobs[2]->id,
                'applicant_id' => $applicants[0]->id,
                'cover_letter' => 'Saya memahami troubleshooting komputer dasar dan jaringan sederhana.',
                'status' => 'rejected',
            ],
            [
                'job_id' => $jobs[7]->id,
                'applicant_id' => $applicants[4]->id,
                'cover_letter' => 'Saya teliti dalam mengelola data dan terbiasa menggunakan Excel.',
                'status' => 'submitted',
            ],
        ];

        foreach ($applicationData as $data) {
            Application::create($data);
        }

        /*
        |--------------------------------------------------------------------------
        | Bookmarks
        |--------------------------------------------------------------------------
        */

        $bookmarkData = [
            [
                'job_id' => $jobs[0]->id,
                'applicant_id' => $applicants[1]->id,
            ],
            [
                'job_id' => $jobs[1]->id,
                'applicant_id' => $applicants[0]->id,
            ],
            [
                'job_id' => $jobs[3]->id,
                'applicant_id' => $applicants[2]->id,
            ],
            [
                'job_id' => $jobs[4]->id,
                'applicant_id' => $applicants[3]->id,
            ],
            [
                'job_id' => $jobs[6]->id,
                'applicant_id' => $applicants[4]->id,
            ],
            [
                'job_id' => $jobs[8]->id,
                'applicant_id' => $applicants[5]->id,
            ],
            [
                'job_id' => $jobs[9]->id,
                'applicant_id' => $applicants[1]->id,
            ],
            [
                'job_id' => $jobs[10]->id,
                'applicant_id' => $applicants[3]->id,
            ],
        ];

        foreach ($bookmarkData as $data) {
            Bookmark::create($data);
        }
    }
}