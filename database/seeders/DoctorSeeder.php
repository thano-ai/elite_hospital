<?php

namespace Database\Seeders;

use App\Models\Doctor;
use Illuminate\Database\Seeder;

class DoctorSeeder extends Seeder
{
    public function run(): void
    {
        $doctors = [
            ['name_ar' => 'د. أحمد المنصور', 'specialty_ar' => 'استشاري قلب', 'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuBZkA8bgLgIZImaz2468Ck8wN9UmEhAhm-de64cXVk-gxhz1_98TbodbOIg2UV0x95mUJfMAM4xvE1ty4Enteb_zCW8lZWjZ_2OWTWbKYTHJLr2AyEReHjplM_chfWoMQVtBVH2B23YHQaruiLe3MzhnIRVtRxeRQ6W3mvCutAbuin6DapW8uUZ--fSmOH0ELlXIJgglW_W5QpB_JeznIB7SSbwIutucN0Coorfjb0446ybsUgjyITXYAmGt2uOxFidqIRfa0hPVZ4', 'sort_order' => 1],
            ['name_ar' => 'د. ليلى العلي', 'specialty_ar' => 'أخصائية أطفال', 'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuDZO0JS4qA43e60YxC-zU7hYQDID15d5RCzjK4Y_pzB_iaDEOSOrmoa21HeSXOrL8cQ0tUG6Hvwj3Wr9IaQqAHMQnF2lgGvLbwb1JoB-fSE4J6pR7SJ8tHxkRFKggEVL4ZI-4Q2kvKhlJrsOliUVx8Dwk3ya6I3sP2takJ8atz8dR8lmyzIOzSmV2YG4MP-GfoSyNk34ziXxSVQcpWXm19V7Z4mPBIvaJXP9W8Z6BmA1GyUO4dxTMyjEmlKvnlrRvSFQfpUGD5gm6Y', 'sort_order' => 2],
            ['name_ar' => 'د. خالد السعيد', 'specialty_ar' => 'جراحة عامة', 'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuA8ZLpCEs5jRfhcCd2fXvnHEfY334Th_CAuuEnvwbYs9OcF4WBQK4YqR6bVXh8nYWPVNT2uLITGNprHOJJ2933YOt8nwOEJQL6a4PKM5AsUwkdV3AD5aPivwOP8_-z1w_1f14PLvbo5I2uVEEaAySoqSa6M24RTe1XtjYTBTNM1xkt2-1vIEwugg35lbnkbV-tpQRXYclI8zDS6ZitdaGhyC0MM-gXBmye-ul4m0SLqXDRNJvJaDSr5MYxEr5u5b3RfBzLZkiqo1fw', 'sort_order' => 3],
            ['name_ar' => 'د. نورة فهد', 'specialty_ar' => 'طب الأسرة', 'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuDQCagn9xFi5Qw1FXcH0-lw9jVLA1HJeA4arTgt1AflU14oLblFCW_7eNJryjJx2Xc7ree77joBFuWKyTHQ16ktlD2wSPnHP5pDOhIvVm7TjFExelaWIDfu21Cd_ugnVfv7lsmwSdT2IEFloAtRIhKDUqJor_j6LL6NRKi_cKQ4ER5-LSwtp2vxwiUhFGu2zGORzui6LtqWu9Rsqv2orxHAWtb32mo0UaF3nKZG0tSXjho-m0fgHaKvFJd4ZbBK3VcrBtMi8TX10l8', 'sort_order' => 4],
        ];

        foreach ($doctors as $d) {
            Doctor::create($d);
        }
    }
}
