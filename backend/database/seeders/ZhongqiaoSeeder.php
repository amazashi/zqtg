<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Banner;
use App\Models\Channel;
use App\Models\FriendLink;
use App\Models\SiteConfig;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * 上海中侨同高站点数据（docs/ 资料）
 * 课程三大板块：国内 / 国际 / 素质教育
 * 全站文案避免使用「留学」字样
 *
 * php artisan db:seed --class=ZhongqiaoSeeder --force
 */
class ZhongqiaoSeeder extends Seeder
{
    public function run(): void
    {
        Article::query()->delete();
        Banner::query()->delete();
        FriendLink::query()->delete();
        Channel::query()->delete();

        if (!User::where('username', 'admin')->exists()) {
            User::create([
                'name' => '系统管理员',
                'username' => 'admin',
                'email' => 'admin@zhongqiao.local',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
            ]);
        }

        SiteConfig::setMany([
            'site_name' => '上海中侨同高',
            'site_name_en' => 'Shanghai Zhongqiao Tonggao High School',
            'motto' => '多元升学 · 大学直属高中',
            'motto_en' => 'Multiple Pathways · University-affiliated High School',
            'logo' => '/static/images/logo.png',
            'brand_banner' => '/static/images/top.jpg',
            'header_bg' => '/static/images/top.jpg',
            'page_banner' => '/static/campus/campus_08.jpg',
            'address' => '上海市（金山 / 浦东双校区）',
            'address_en' => 'Shanghai (Jinshan & Pudong Campuses)',
            'phone' => '',
            'email' => '',
            'icp' => '',
            'organizer' => '上海中侨同高',
            'organizer_en' => 'Shanghai Zhongqiao Tonggao High School',
            'tech_support' => '演示站点',
            'tech_support_en' => 'Demo Site',
            'qrcode' => '/static/images/ewm.jpg',
            'office_url' => '#',
            'seo_keywords' => '上海中侨同高,中侨同高,大学直属高中,国际课程,艺考,高考,素质教育',
            'seo_keywords_en' => 'Zhongqiao Tonggao, university high school, international curriculum',
            'seo_desc' => '上海中侨同高：多元升学的大学直属高中。国内课程、国际课程、素质教育三大板块，依托中侨职业技术大学优质资源。',
            'seo_desc_en' => 'Shanghai Zhongqiao Tonggao High School — multiple pathways under Zhongqiao Vocational University.',
            'theme_primary' => '#8b1e1e',
            'theme_primary_dark' => '#6b1414',
            'theme_secondary' => '#1a3a5c',
            'theme_secondary_soft' => '#2a5580',
            'theme_accent' => '#c9a227',
            'mod_hero' => '1',
            'mod_focus_news' => '1',
            'mod_about' => '1',
            'mod_advantages' => '1',
            'mod_courses' => '1',
            'mod_shortcuts' => '1',
            'mod_campus' => '1',
            'mod_links' => '0',
            'home_about_title' => '学校简介',
            'home_about_title_en' => 'About Us',
            'home_about_body' => '上海中侨同高2017年正式创办，为上海开放大学附属高级中学中侨教学点，直属上海中侨职业技术大学，是沪上稀缺的本科高校直属非营利高中。开设金山、浦东两大校区，542亩花园式大学校园资源对全体学生开放。依托高校完整的教学、场地资源，打造兼顾国内升学与国际升学的一体化培养平台。',
            'home_about_body_en' => 'Founded in 2017, Shanghai Zhongqiao Tonggao is a non-profit high school directly affiliated with Shanghai Zhongqiao Vocational University, with Jinshan and Pudong campuses sharing a 542-mu university garden campus.',
            'home_about_link' => '/channel/xuexiao-jianjie',
            'home_advantage_title' => '学校优势',
            'home_advantage_title_en' => 'Our Strengths',
            'home_course_title' => '课程设置',
            'home_course_title_en' => 'Curriculum',
        ]);

        // —— 主导航 ——
        $nav = [
            ['走进中侨', 'zoujin', 1, 10],
            ['课程设置', 'kecheng', 1, 20],
            ['学校优势', 'youshi', 2, 30],
            ['招生信息', 'zhaosheng', 1, 40],
            ['校园生活', 'shenghuo', 1, 50],
            ['新闻动态', 'xinwen', 2, 60],
            ['通知公告', 'tongzhi', 2, 70],
        ];
        $navIds = [];
        foreach ($nav as [$name, $slug, $type, $sort]) {
            $c = Channel::create([
                'parent_id' => 0, 'name' => $name, 'slug' => $slug,
                'type' => $type, 'sort' => $sort, 'is_nav' => true, 'is_show' => true,
            ]);
            $navIds[$slug] = $c->id;
        }

        // 走进中侨
        $zj = [
            ['学校简介', 'xuexiao-jianjie', 3],
            ['大学依托', 'daxue-yituo', 3],
            ['校园环境', 'xiaoyuan-huanjing', 2],
            ['寄宿管理', 'jisu-guanli', 3],
        ];
        $zjIds = [];
        foreach ($zj as $i => [$name, $slug, $type]) {
            $c = Channel::create([
                'parent_id' => $navIds['zoujin'], 'name' => $name, 'slug' => $slug,
                'type' => $type, 'sort' => ($i + 1) * 10, 'is_show' => true,
            ]);
            $zjIds[$slug] = $c->id;
        }

        // 课程设置：三大板块
        $kc = [
            // 国内
            ['国内课程', 'guonei-kecheng', 1, 10],
            // 国际
            ['国际课程', 'guoji-kecheng', 1, 20],
            // 素质教育
            ['素质教育', 'suzhi-jiaoyu', 1, 30],
        ];
        $kcIds = [];
        foreach ($kc as [$name, $slug, $type, $sort]) {
            $c = Channel::create([
                'parent_id' => $navIds['kecheng'], 'name' => $name, 'slug' => $slug,
                'type' => $type, 'sort' => $sort, 'is_show' => true,
            ]);
            $kcIds[$slug] = $c->id;
        }

        // 国内子栏目
        $gn = [
            ['普通高考班', 'putong-gaokao', 3],
            ['艺术艺考班', 'yishu-yikao', 3],
            ['3+3贯通班', 'santong-ban', 3],
            ['五年贯通班', 'wunian-guantong', 3],
        ];
        $gnIds = [];
        foreach ($gn as $i => [$name, $slug, $type]) {
            $c = Channel::create([
                'parent_id' => $kcIds['guonei-kecheng'], 'name' => $name, 'slug' => $slug,
                'type' => $type, 'sort' => ($i + 1) * 10, 'is_show' => true,
            ]);
            $gnIds[$slug] = $c->id;
        }

        // 国际子栏目（资料：日高 / 韩国延世 / 中英）
        $gj = [
            ['日高班', 'rigaoban', 3],
            ['韩国延世班', 'hanguo-yanshi', 3],
            ['中英班', 'zhongying-ban', 3],
        ];
        $gjIds = [];
        foreach ($gj as $i => [$name, $slug, $type]) {
            $c = Channel::create([
                'parent_id' => $kcIds['guoji-kecheng'], 'name' => $name, 'slug' => $slug,
                'type' => $type, 'sort' => ($i + 1) * 10, 'is_show' => true,
            ]);
            $gjIds[$slug] = $c->id;
        }

        // 素质教育子栏目
        $sz = [
            ['职业素养拓展', 'zhiye-suzhi', 3],
            ['艺术素养', 'yishu-suzhi', 3],
            ['文化实践', 'wenhua-shijian', 3],
            ['生活与习惯养成', 'shenghuo-yangcheng', 3],
        ];
        $szIds = [];
        foreach ($sz as $i => [$name, $slug, $type]) {
            $c = Channel::create([
                'parent_id' => $kcIds['suzhi-jiaoyu'], 'name' => $name, 'slug' => $slug,
                'type' => $type, 'sort' => ($i + 1) * 10, 'is_show' => true,
            ]);
            $szIds[$slug] = $c->id;
        }

        // 招生 / 校园生活
        foreach ([['招生简章', 'zhaosheng-jianzhang', 2], ['报名须知', 'baoming-xuzhi', 2], ['常见问题', 'faq', 2]] as $i => [$name, $slug, $type]) {
            Channel::create([
                'parent_id' => $navIds['zhaosheng'], 'name' => $name, 'slug' => $slug,
                'type' => $type, 'sort' => ($i + 1) * 10, 'is_show' => true,
            ]);
        }
        foreach ([['宿舍环境', 'sushe', 2], ['设施配套', 'sheshi', 2], ['学生活动', 'huodong', 2]] as $i => [$name, $slug, $type]) {
            Channel::create([
                'parent_id' => $navIds['shenghuo'], 'name' => $name, 'slug' => $slug,
                'type' => $type, 'sort' => ($i + 1) * 10, 'is_show' => true,
            ]);
        }

        $newsId = $navIds['xinwen'];
        $noticeId = $navIds['tongzhi'];

        // —— 简介类文章 ——
        Article::create([
            'channel_id' => $zjIds['xuexiao-jianjie'],
            'title' => '上海中侨同高简介',
            'content' => $this->p([
                '上海中侨同高2017年正式创办，为上海开放大学附属高级中学中侨教学点，直属上海中侨职业技术大学，是沪上稀缺的本科高校直属非营利高中。',
                '学校开设金山、浦东两大校区，542亩花园式大学校园资源对全体学生开放，办学资质正规，依托高校完整的教学、场地资源，打造兼顾国内升学与国际升学的一体化培养平台。',
                '学校搭建国内课程、国际课程、素质教育三大板块，最大特色在于升学路径可灵活规划，帮助家庭选择适合孩子的成长方案。',
                '招生层面学校包容性强，不限上海户籍，不设严苛中考分数线，面向全国初中毕业生招生，为希望稳妥升学的学生提供畅通通道。',
            ]),
            'source' => '学校办公室',
            'status' => 1,
            'published_at' => now()->subDays(30),
            'created_by' => 1,
            'is_top' => true,
        ]);

        Article::create([
            'channel_id' => $zjIds['daxue-yituo'],
            'title' => '依托中侨职业技术大学办学',
            'content' => $this->p([
                '上海中侨职业技术大学创建于1993年，2002年经教育部批准纳入国家统一招生计划，是一所非营利性民办本科高校，也是上海市唯一一所进入全国本科层次职业教育试点大学。',
                '2019年12月经教育部批准升格为本科，2020年6月更名为上海中侨职业技术大学（简称“中侨大学”），2022年5月成为学士学位授予单位。',
                '学校愿景是创办成为中国领先、国际知名的现代职业技术大学。全国制造业500强企业——致达集团以“科教兴企，产业报国”为己任，为学校发展提供坚实后盾。',
                '中侨大学获批全国健康学校，荣获“上海市五一劳动奖状”“上海市文明单位”“上海市安全文明校园”等称号。与日本、韩国、英国、德国、新西兰、澳洲、芬兰、印尼等近20所海外优质高校开展交流与合作。',
                '上海中侨同高依托上海中侨职业技术大学优质的教育资源，采用多元化的教育体系，帮助每一个孩子走向适合自己的成功出路。',
            ]),
            'status' => 1,
            'published_at' => now()->subDays(29),
            'created_by' => 1,
        ]);

        Article::create([
            'channel_id' => $zjIds['jisu-guanli'],
            'title' => '全封闭寄宿与双师管理',
            'content' => $this->p([
                '校园实行全封闭寄宿管理，4人间智慧宿舍配备独立卫浴、空调与洗护设备。',
                '采用班主任加升学导师双师模式，精细化管控日常学习，适合需要规范引导的初高中毕业生。',
                '学生可共享大学图书馆、AI实验室、专业画室、恒温泳池、标准运动场等全套硬件，教学配套完善且稳定。',
            ]),
            'status' => 1,
            'published_at' => now()->subDays(28),
            'created_by' => 1,
        ]);

        // —— 学校优势（无「留学」）——
        $advantages = [
            ['本科大学直属办学', '依托本科大学办学是学校最核心的竞争力。就读学生可共享大学图书馆、AI实验室、专业画室、恒温泳池、标准运动场等全套硬件，区别于小型民办培训机构，教学配套完善且稳定。'],
            ['三大板块 · 路径可规划', '学校搭建国内课程、国际课程、素质教育三大板块，升学路径可按学生情况灵活规划。国内班对标上海普高教学大纲，艺考配备专业美术师资；国际方向覆盖日本、韩国及中英课程路线。'],
            ['国际教学配套完善', '校内设有J.TEST日语官方考点，学生在校就能完成语言等级考核，省去外出赶考的奔波；零基础语言学生也能循序渐进学习。'],
            ['学费亲民 · 非营利办学', '相较沪上同类院校，学校国际课程班学费仅8.5-8.6万元/年，非营利办学无额外溢价，同时设立学业、升学专项奖学金，预算有限的工薪家庭也可负担。'],
            ['招生包容 · 一站式服务', '不限上海户籍，不设严苛中考分数线，面向全国初中毕业生招生。一站式提供择校规划、申请辅导与全程服务，以高校资源、多元赛道、亲民预算三大优势，成为上海初升高择校的优质选择。'],
        ];
        foreach ($advantages as $i => [$title, $body]) {
            Article::create([
                'channel_id' => $navIds['youshi'],
                'title' => $title,
                'summary' => $body,
                'content' => $this->p([$body]),
                'status' => 1,
                'is_top' => $i === 0,
                'published_at' => now()->subDays(20 - $i),
                'created_by' => 1,
            ]);
        }

        // —— 国内课程 ——
        Article::create([
            'channel_id' => $kcIds['guonei-kecheng'],
            'title' => '国内课程体系',
            'content' => $this->p([
                '国内课程全部采用沪教版普通高中文化课教材，同步上海学业水平考试标准，包含普通高考班、艺术艺考班、3+3贯通、五年贯通四大班型。',
                '依托本校本科大学资源办学，半军事化寄宿管理，不限户籍招生。',
            ]),
            'status' => 1,
            'published_at' => now()->subDays(18),
            'created_by' => 1,
        ]);
        Article::create([
            'channel_id' => $gnIds['putong-gaokao'],
            'title' => '普通高考班',
            'content' => $this->p([
                '依据上海高中文化课教材，配套分层补差、模考等，适配文化课基础尚可、目标参加国内统招高考冲刺本科的学生。',
                '课程增设无人机、机器人、烘焙等职业素养拓展课，兼顾应试与综合能力。',
            ]),
            'status' => 1,
            'published_at' => now()->subDays(17),
            'created_by' => 1,
        ]);
        Article::create([
            'channel_id' => $gnIds['yishu-yikao'],
            'title' => '艺术艺考班',
            'content' => $this->p([
                '文化课+专业课双线并行，文化课降低艺考生应试压力，开设美术（素描、速写、色彩）。',
                '校内配套独立画室，无需外出报校外集训。学生可正常参加上海美术联考、各大院校校考，依靠艺术降分政策冲刺本科。',
            ]),
            'status' => 1,
            'published_at' => now()->subDays(16),
            'created_by' => 1,
        ]);
        Article::create([
            'channel_id' => $gnIds['santong-ban'],
            'title' => '3+3贯通班',
            'content' => $this->p([
                '前3年在校完成高中文化课，通过春考进入大专院校。',
                '适合希望稳妥拿到大专学历、减轻统招高考压力的学生。',
            ]),
            'status' => 1,
            'published_at' => now()->subDays(15),
            'created_by' => 1,
        ]);
        Article::create([
            'channel_id' => $gnIds['wunian-guantong'],
            'title' => '五年贯通班',
            'content' => $this->p([
                '针对非上海户籍的学生，一体化长周期培养。',
                '前2年高中阶段夯实文化课基础，后3年直接衔接本校专科专业，全程连贯教学。',
            ]),
            'status' => 1,
            'published_at' => now()->subDays(14),
            'created_by' => 1,
        ]);

        // —— 国际课程 ——
        Article::create([
            'channel_id' => $kcIds['guoji-kecheng'],
            'title' => '国际课程总览',
            'content' => $this->p([
                '国际课程分日高班、韩国延世班、中英班三大板块，配备全职教师与专属升学规划导师，在读期间可按学生发展需要调整培养方向。',
                '校内设有J.TEST日语官方考点，无需外出报考语言证书。',
            ]),
            'status' => 1,
            'published_at' => now()->subDays(13),
            'created_by' => 1,
        ]);
        Article::create([
            'channel_id' => $gjIds['rigaoban'],
            'title' => '日高班',
            'content' => $this->p([
                '采用分层日语零基础教学，课程分为国内高中基础文化课、阶梯日语、EJU留考全科（日语、文/理综、数学），搭配动漫、茶道等日式特色实践课。',
                '学制灵活，可选3+0、3+0.5、2.5+1等多种学制，国内完成语言与学术备考后赴日读预科升本科，零基础学生也能稳步通关语言考试。',
            ]),
            'status' => 1,
            'published_at' => now()->subDays(12),
            'created_by' => 1,
        ]);
        Article::create([
            'channel_id' => $gjIds['hanguo-yanshi'],
            'title' => '韩国延世班',
            'content' => $this->p([
                '对接延世、汉阳、成均馆等韩国顶尖综合院校，分层韩语教学。',
                '课程包含高中文化课、韩语TOPIK考级课程、韩国文化课、韩国大学入学面试专项辅导。国内阶段夯实语言，毕业对接韩国本科，专业选择覆盖传媒、设计、商科等热门方向。',
                '管理上实行双师共管，配备班主任+专属韩国升学顾问，全封闭寄宿，严控手机使用。课后开设韩语补差、韩语演讲等特色课程。',
            ]),
            'status' => 1,
            'published_at' => now()->subDays(11),
            'created_by' => 1,
        ]);
        Article::create([
            'channel_id' => $gjIds['zhongying-ban'],
            'title' => '中英班',
            'content' => $this->p([
                '核心开设AP国际先修课程+国内高中文化课程，课程认可度覆盖英国、澳洲、新加坡、马来西亚等多国高校。',
                '开设心理学、物理、历史、计算机等学科，适配多国本科专业申请标准。同步落地校内雅思全程教学，零基础分层授课，闭环式攻克语言难点。',
            ]),
            'status' => 1,
            'published_at' => now()->subDays(10),
            'created_by' => 1,
        ]);

        // —— 素质教育 ——
        Article::create([
            'channel_id' => $kcIds['suzhi-jiaoyu'],
            'title' => '素质教育总览',
            'content' => $this->p([
                '素质教育与国内、国际课程相互支撑，围绕职业素养、艺术素养、文化实践与生活习惯养成展开，帮助学生在升学准备之外形成综合能力与健全人格。',
                '学校依托大学场地与师资，开展无人机、机器人、烘焙、美术、茶道、演讲等拓展与实践活动。',
            ]),
            'status' => 1,
            'published_at' => now()->subDays(9),
            'created_by' => 1,
        ]);
        Article::create([
            'channel_id' => $szIds['zhiye-suzhi'],
            'title' => '职业素养拓展',
            'content' => $this->p([
                '在普通高考班等国内课程中增设无人机、机器人、烘焙等职业素养拓展课，让学生在文化课之外接触现代技术与生活技能。',
                '依托中侨大学产教融合资源，强化动手能力与团队协作，为未来专业选择与职业认知打下基础。',
            ]),
            'status' => 1,
            'published_at' => now()->subDays(8),
            'created_by' => 1,
        ]);
        Article::create([
            'channel_id' => $szIds['yishu-suzhi'],
            'title' => '艺术素养',
            'content' => $this->p([
                '艺术艺考方向开设美术（素描、速写、色彩），校内配套独立画室，无需外出参加校外集训。',
                '既服务冲刺艺考的学生，也为全体学生提供审美与创造能力的素质教育场景。',
            ]),
            'status' => 1,
            'published_at' => now()->subDays(7),
            'created_by' => 1,
        ]);
        Article::create([
            'channel_id' => $szIds['wenhua-shijian'],
            'title' => '文化实践',
            'content' => $this->p([
                '日高班搭配动漫、茶道等日式特色实践课；韩国方向开设韩国文化课、韩语演讲等特色课程。',
                '通过沉浸式文化活动提升语言应用能力与跨文化理解，让课堂学习与实践体验相互促进。',
            ]),
            'status' => 1,
            'published_at' => now()->subDays(6),
            'created_by' => 1,
        ]);
        Article::create([
            'channel_id' => $szIds['shenghuo-yangcheng'],
            'title' => '生活与习惯养成',
            'content' => $this->p([
                '校园实行全封闭寄宿管理，4人间智慧宿舍配备独立卫浴、空调与洗护设备。',
                '班主任与升学导师双师共管，精细化引导作息、学习与手机使用，帮助学生养成自律、规范的生活与学习习惯。',
            ]),
            'status' => 1,
            'published_at' => now()->subDays(5),
            'created_by' => 1,
        ]);

        // —— 新闻 / 通知（无「留学」）——
        $news = [
            '上海中侨同高开放日：走进542亩大学校园',
            '三轨升学说明会圆满举办，家长反响热烈',
            '日高班学生参加J.TEST校内考试纪实',
            '艺术艺考班画室开放周活动回顾',
            '中侨同高与中侨大学开展升学衔接交流',
            '寄宿生活：智慧宿舍与双师伴学日常',
            '国际课程班多国升学成果分享会',
        ];
        foreach ($news as $i => $title) {
            Article::create([
                'channel_id' => $newsId,
                'title' => $title,
                'content' => $this->p([
                    $title.'。',
                    '学校将继续依托中侨职业技术大学资源，坚持国内课程、国际课程与素质教育协同发展，为每一位学生提供适合的成长方案。',
                ]),
                'source' => '中侨同高',
                'is_top' => $i === 0,
                'is_slide' => $i < 4,
                'status' => 1,
                'published_at' => now()->subDays($i + 1),
                'hits' => random_int(80, 1200),
                'created_by' => 1,
                'cover' => '/static/campus/campus_0'.(($i % 8) + 1).'.jpg',
            ]);
        }

        $notices = [
            '2026年秋季招生报名须知',
            '开放日预约通道开启公告',
            '寄宿生报到与物品清单',
            '国际课程班学费与奖学金说明',
            '不限户籍招生政策解读',
        ];
        foreach ($notices as $i => $title) {
            Article::create([
                'channel_id' => $noticeId,
                'title' => $title,
                'content' => $this->p([
                    $title.'。',
                    '详情请咨询招生老师，或关注学校后续通知。学校面向全国初中毕业生招生，不限上海户籍。',
                ]),
                'status' => 1,
                'is_top' => $i === 0,
                'published_at' => now()->subDays($i + 2),
                'created_by' => 1,
            ]);
        }

        // —— 首页轮播 ——
        $heroes = [
            ['多元升学的大学直属高中', '/static/images/top.jpg', '/channel/xuexiao-jianjie'],
            ['542亩花园式大学校园', '/static/campus/campus_08.jpg', '/channel/xiaoyuan-huanjing'],
            ['国内 · 国际 · 素质教育', '/static/campus/campus_02.jpg', '/channel/kecheng'],
            ['共享大学图书馆与实验室', '/static/campus/campus_04.jpg', '/channel/youshi'],
        ];
        foreach ($heroes as $i => [$title, $img, $link]) {
            Banner::create([
                'title' => $title,
                'image' => $img,
                'link' => $link,
                'position' => 'home_banner',
                'sort' => $i,
                'status' => true,
            ]);
        }

        // 焦点
        $focus = [
            ['本科高校直属 · 资源共享', '/static/campus/campus_02.jpg', '/channel/daxue-yituo'],
            ['国内高考班 · 冲刺本科', '/static/campus/campus_07.jpg', '/channel/putong-gaokao'],
            ['国际课程 · 多国升学', '/static/campus/campus_01.jpg', '/channel/guoji-kecheng'],
            ['素质教育 · 全面发展', '/static/campus/campus_12.jpg', '/channel/suzhi-jiaoyu'],
        ];
        foreach ($focus as $i => [$title, $img, $link]) {
            Banner::create([
                'title' => $title,
                'image' => $img,
                'link' => $link,
                'position' => 'home_focus',
                'sort' => $i,
                'status' => true,
            ]);
        }

        // 校园风光
        $campusTitles = [
            '国际交流教室', '图书馆', '图书馆内部', '阅览空间',
            '图文信息楼', '信息楼外观', '多功能教室', '学校大门',
            '校园正门', '校园风景', '校园全景', '智慧宿舍',
            '宿舍环境', '生活配套',
        ];
        for ($i = 1; $i <= 14; $i++) {
            Banner::create([
                'title' => $campusTitles[$i - 1] ?? ('校园风光'.$i),
                'image' => sprintf('/static/campus/campus_%02d.jpg', $i),
                'link' => '/channel/xiaoyuan-huanjing',
                'position' => 'campus_photo',
                'sort' => $i,
                'status' => true,
            ]);
        }

        // 快捷入口
        $shortcuts = [
            ['学校简介', '/channel/xuexiao-jianjie'],
            ['国内课程', '/channel/guonei-kecheng'],
            ['国际课程', '/channel/guoji-kecheng'],
            ['素质教育', '/channel/suzhi-jiaoyu'],
            ['学校优势', '/channel/youshi'],
            ['招生信息', '/channel/zhaosheng'],
        ];
        foreach ($shortcuts as $i => [$title, $link]) {
            Banner::create([
                'title' => $title,
                'image' => sprintf('/static/campus/campus_%02d.jpg', $i + 1),
                'link' => $link,
                'position' => 'shortcut',
                'sort' => $i,
                'status' => true,
            ]);
        }

        FriendLink::create([
            'group_code' => 'school',
            'title' => '上海中侨职业技术大学',
            'url' => 'https://www.shzq.edu.cn/',
            'sort' => 0,
            'status' => true,
        ]);
    }

    private function p(array $paragraphs): string
    {
        return collect($paragraphs)
            ->map(fn ($t) => '<p>　　'.e($t).'</p>')
            ->implode('');
    }
}
