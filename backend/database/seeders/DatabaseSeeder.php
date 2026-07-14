<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 默认灌入「上海中侨同高」资料（来自 docs/）
        $this->call(ZhongqiaoSeeder::class);
    }
}
