<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FoodItemsAdditionalSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            // ファミレス・居酒屋（追加）
            ['category' => 'ファミレス・居酒屋', 'name' => 'サンチュ巻き（カルビ1枚）', 'unit' => '1枚', 'calories' => 150],
            ['category' => 'ファミレス・居酒屋', 'name' => '冷麺（焼肉店）', 'unit' => '1人前', 'calories' => 400],
            ['category' => 'ファミレス・居酒屋', 'name' => 'だし巻き卵（居酒屋）', 'unit' => '1人前', 'calories' => 150],
            ['category' => 'ファミレス・居酒屋', 'name' => '刺身盛り合わせ（居酒屋）', 'unit' => '1人前', 'calories' => 190],
            // プロテイン・補食（追加）
            ['category' => 'プロテイン・補食', 'name' => 'プロテインドリンク（高カロリー系）', 'unit' => '1本', 'calories' => 240],
            ['category' => 'プロテイン・補食', 'name' => 'エネルギーゼリー（ハイカロリー）', 'unit' => '1個', 'calories' => 200],
            ['category' => 'プロテイン・補食', 'name' => 'スポーツようかん', 'unit' => '1本40g', 'calories' => 113],
            ['category' => 'プロテイン・補食', 'name' => 'ミニ羊羹', 'unit' => '1本58g', 'calories' => 165],
            ['category' => 'プロテイン・補食', 'name' => 'あんぱん', 'unit' => '1個', 'calories' => 280],
            ['category' => 'プロテイン・補食', 'name' => 'カステラ', 'unit' => '1切れ50g', 'calories' => 180],
            ['category' => 'プロテイン・補食', 'name' => '無脂肪ギリシャヨーグルト', 'unit' => '100g', 'calories' => 65],
            ['category' => 'プロテイン・補食', 'name' => 'カッテージチーズ', 'unit' => '100g', 'calories' => 105],
            ['category' => 'プロテイン・補食', 'name' => 'スキムミルク', 'unit' => '大さじ1・6g', 'calories' => 22],
            // 和食（追加）
            ['category' => '和食', 'name' => 'さば味噌煮定食', 'unit' => '1人前', 'calories' => 650],
            ['category' => '和食', 'name' => '鶏唐揚げ定食', 'unit' => '1人前', 'calories' => 750],
            ['category' => '和食', 'name' => 'とんかつ定食', 'unit' => '1人前', 'calories' => 850],
            ['category' => '和食', 'name' => '煮魚定食', 'unit' => '1人前', 'calories' => 550],
            ['category' => '和食', 'name' => '冷奴・納豆・焼き魚の一汁三菜', 'unit' => '1人前', 'calories' => 450],
            ['category' => '和食', 'name' => '菜の花のからし和え', 'unit' => '1人前', 'calories' => 35],
            ['category' => '和食', 'name' => 'ごぼうサラダ（マヨ和え）', 'unit' => '1人前', 'calories' => 130],
            ['category' => '和食', 'name' => 'たたきごぼう', 'unit' => '1人前', 'calories' => 75],
            ['category' => '和食', 'name' => '白和え', 'unit' => '1人前', 'calories' => 100],
            ['category' => '和食', 'name' => '卵焼き（甘め）', 'unit' => '2切れ', 'calories' => 110],
            ['category' => '和食', 'name' => 'たくあん・漬物', 'unit' => '少量', 'calories' => 15],
            ['category' => '和食', 'name' => 'なめたけ', 'unit' => '大さじ1', 'calories' => 15],
            ['category' => '和食', 'name' => '天丼', 'unit' => '1人前', 'calories' => 750],
            ['category' => '和食', 'name' => 'かつ丼', 'unit' => '1人前', 'calories' => 800],
            ['category' => '和食', 'name' => 'うな丼', 'unit' => '1人前', 'calories' => 800],
            ['category' => '和食', 'name' => '鮭茶漬け', 'unit' => '1杯', 'calories' => 200],
            ['category' => '和食', 'name' => '冷やしそば', 'unit' => '1人前', 'calories' => 350],
            ['category' => '和食', 'name' => '鍋焼きうどん', 'unit' => '1人前', 'calories' => 450],
            ['category' => '和食', 'name' => '炊き込みご飯', 'unit' => '1杯150g', 'calories' => 220],
            ['category' => '和食', 'name' => '抹茶アイス', 'unit' => '1スクープ', 'calories' => 120],
            ['category' => '和食', 'name' => '黒蜜きな粉かけ豆腐', 'unit' => '1人前', 'calories' => 130],
            ['category' => '和食', 'name' => '抹茶ぜんざい', 'unit' => '1人前', 'calories' => 220],
            // 洋食（追加）
            ['category' => '洋食', 'name' => 'ハンバーグ定食', 'unit' => '1人前', 'calories' => 800],
            ['category' => '洋食', 'name' => 'チキン南蛮定食', 'unit' => '1人前', 'calories' => 800],
            ['category' => '洋食', 'name' => 'エビフライ定食', 'unit' => '1人前', 'calories' => 800],
            ['category' => '洋食', 'name' => 'クリームコロッケ定食', 'unit' => '1人前', 'calories' => 750],
            ['category' => '洋食', 'name' => '白身魚のムニエル', 'unit' => '1人前', 'calories' => 240],
            ['category' => '洋食', 'name' => 'サーモンのソテー', 'unit' => '1人前', 'calories' => 280],
            ['category' => '洋食', 'name' => 'カプレーゼ', 'unit' => '1人前', 'calories' => 165],
            ['category' => '洋食', 'name' => 'ブルスケッタ', 'unit' => '2枚', 'calories' => 145],
            ['category' => '洋食', 'name' => 'マッシュポテト', 'unit' => '1人前', 'calories' => 165],
            ['category' => '洋食', 'name' => 'コールスロー', 'unit' => '1人前', 'calories' => 105],
            ['category' => '洋食', 'name' => 'スモークサーモンのサラダ', 'unit' => '1人前', 'calories' => 130],
            ['category' => '洋食', 'name' => 'アヒージョ（えび・きのこ）', 'unit' => '1人前', 'calories' => 240],
            ['category' => '洋食', 'name' => 'スパゲッティ（アラビアータ）', 'unit' => '1人前', 'calories' => 500],
            ['category' => '洋食', 'name' => 'スパゲッティ（たらこ）', 'unit' => '1人前', 'calories' => 550],
            ['category' => '洋食', 'name' => 'リゾット（きのこ）', 'unit' => '1人前', 'calories' => 450],
            ['category' => '洋食', 'name' => 'パエリア', 'unit' => '1人前', 'calories' => 600],
            ['category' => '洋食', 'name' => 'クリームシチュー', 'unit' => '1人前', 'calories' => 280],
            ['category' => '洋食', 'name' => 'クレープ（生クリーム・フルーツ）', 'unit' => '1枚', 'calories' => 280],
            ['category' => '洋食', 'name' => 'ガトーショコラ', 'unit' => '1ピース', 'calories' => 315],
            ['category' => '洋食', 'name' => 'レアチーズケーキ', 'unit' => '1ピース', 'calories' => 280],
            ['category' => '洋食', 'name' => 'ムース（チョコ）', 'unit' => '1個', 'calories' => 165],
            ['category' => '洋食', 'name' => 'マカロン', 'unit' => '1個', 'calories' => 80],
            ['category' => '洋食', 'name' => 'エクレア', 'unit' => '1個', 'calories' => 200],
            // 中華（追加）
            ['category' => '中華', 'name' => '麻婆豆腐定食', 'unit' => '1人前', 'calories' => 700],
            ['category' => '中華', 'name' => '回鍋肉定食', 'unit' => '1人前', 'calories' => 700],
            ['category' => '中華', 'name' => 'エビチリ定食', 'unit' => '1人前', 'calories' => 650],
            ['category' => '中華', 'name' => '酢豚定食', 'unit' => '1人前', 'calories' => 750],
            ['category' => '中華', 'name' => '八宝菜', 'unit' => '1人前', 'calories' => 165],
            ['category' => '中華', 'name' => '青椒肉絲定食', 'unit' => '1人前', 'calories' => 650],
            ['category' => '中華', 'name' => 'バンバンジーサラダ', 'unit' => '1人前', 'calories' => 145],
            ['category' => '中華', 'name' => '皮蛋豆腐', 'unit' => '1人前', 'calories' => 105],
            ['category' => '中華', 'name' => 'ザーサイ', 'unit' => '小鉢', 'calories' => 15],
            ['category' => '中華', 'name' => 'よだれ鶏', 'unit' => '1人前', 'calories' => 220],
            ['category' => '中華', 'name' => '蒸し鶏ときゅうりの和え物', 'unit' => '1人前', 'calories' => 105],
            ['category' => '中華', 'name' => '揚げワンタン', 'unit' => '5個', 'calories' => 165],
            ['category' => '中華', 'name' => '蒸し餃子', 'unit' => '5個', 'calories' => 130],
            ['category' => '中華', 'name' => '天津飯', 'unit' => '1人前', 'calories' => 600],
            ['category' => '中華', 'name' => '五目チャーハン', 'unit' => '1人前', 'calories' => 650],
            ['category' => '中華', 'name' => 'タンメン', 'unit' => '1人前', 'calories' => 500],
            ['category' => '中華', 'name' => '担々麺', 'unit' => '1人前', 'calories' => 650],
            ['category' => '中華', 'name' => 'ワンタン麺', 'unit' => '1人前', 'calories' => 450],
            ['category' => '中華', 'name' => '焼きそば', 'unit' => '1人前', 'calories' => 450],
            ['category' => '中華', 'name' => '杏仁豆腐', 'unit' => '1人前', 'calories' => 105],
            ['category' => '中華', 'name' => 'ごま団子', 'unit' => '2個', 'calories' => 200],
            ['category' => '中華', 'name' => 'マンゴープリン', 'unit' => '1個', 'calories' => 130],
            ['category' => '中華', 'name' => 'タピオカミルクティー', 'unit' => '1杯500ml', 'calories' => 280],
            ['category' => '中華', 'name' => '月餅', 'unit' => '1個', 'calories' => 280],
        ];

        foreach ($items as $item) {
            // 重複チェック：同じカテゴリ・品名がなければ追加
            $exists = \DB::table('food_items')
                ->where('category', $item['category'])
                ->where('name', $item['name'])
                ->exists();
            if (!$exists) {
                \DB::table('food_items')->insert($item);
            }
        }
    }
}