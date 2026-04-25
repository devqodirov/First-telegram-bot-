<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Telegram\Bot\Api;

class TelegramController extends Controller
{
    private $token;
    private $apiUrl;

    public function __construct()
    {
        $this->token  = env('TELEGRAM_BOT_TOKEN');
        $this->apiUrl = "https://api.telegram.org/bot{$this->token}";
    }

    public function handle(Request $request)
    {
        try {
            $data = $request->all();

            // Callback query (inline tugmalar)
            if (isset($data['callback_query'])) {
                $this->handleCallback($data['callback_query']);
                return response()->json(['ok' => true]);
            }

            $message = $data['message'] ?? null;
            if (!$message) return response()->json(['ok' => true]);

            $chatId    = $message['chat']['id'];
            $text      = $message['text'] ?? '';
            $firstName = $message['from']['first_name'] ?? 'Foydalanuvchi';

            // Foydalanuvchini saqlash
            $this->saveUser($message);

            // Kontakt yuborilganda
            if (isset($message['contact'])) {
                $this->handleRegistration($chatId, '', $message);
                return response()->json(['ok' => true]);
            }

            // Komandalar
            switch ($text) {
                case '/start':
                    $this->sendWelcome($chatId, $firstName);
                    break;
                case '📚 Kurslar':
                    $this->sendCourses($chatId);
                    break;
                case '💰 Narxlar':
                    $this->sendPrices($chatId);
                    break;
                case '📅 Jadval':
                    $this->sendSchedule($chatId);
                    break;
                case "📝 Ro'yxatdan o'tish":
                    $this->sendRegistration($chatId);
                    break;
                case '📞 Aloqa':
                    $this->sendContact($chatId);
                    break;
                case '❓ Yordam':
                    $this->sendHelp($chatId);
                    break;
                default:
                    $this->handleRegistration($chatId, $text, $message);
                    break;
            }

            // Xabarni saqlash
            if ($text) {
                $this->saveMessage($chatId, $text);
            }

        } catch (\Exception $e) {
            Log::error('Telegram bot error: ' . $e->getMessage());
        }

        return response()->json(['ok' => true]);
    }

    // =====================
    // WELCOME
    // =====================
    private function sendWelcome($chatId, $firstName)
    {
        $text  = "👋 Assalomu alaykum, *{$firstName}*!";
        $text .= "🏫 *SmartCode Academy* botiga xush kelibsiz!";
        $text .= "Quyidagi bo'limlardan birini tanlang:";
        $this->sendMessage($chatId, $text, $this->mainKeyboard());
    }

    // =====================
    // KURSLAR
    // =====================
    private function sendCourses($chatId)
    {
        $courses = DB::table('courses')->where('is_active', true)->get();

        if ($courses->isEmpty()) {
            $this->sendMessage($chatId, "📚 Hozircha kurslar yo'q.", $this->mainKeyboard());
            return;
        }

        $buttons = [];
        $row = [];
        foreach ($courses as $course) {
            $row[] = ['text' => $course->emoji . ' ' . $course->name, 'callback_data' => 'course_' . $course->id];
            if (count($row) == 2) { $buttons[] = $row; $row = []; }
        }
        if ($row) $buttons[] = $row;
        $buttons[] = [['text' => '🔙 Orqaga', 'callback_data' => 'back_main']];

        $this->sendMessage($chatId, "📚 *Bizning kurslar:* Bitta kursni tanlang:", null, ['inline_keyboard' => $buttons]);
    }

    // =====================
    // NARXLAR
    // =====================
    private function sendPrices($chatId)
    {
        $courses = DB::table('courses')->where('is_active', true)->get();
        $text = "💰 *Kurs narxlari:*";
        foreach ($courses as $course) {
            $text .= "{$course->emoji} *{$course->name}* — {$course->price} so'm/oy";
        }
        $text .= "\n✅ Birinchi dars *bepul!*";
        $text .= "📞 Batafsil: +998 90 123 45 67";

        $keyboard = ['inline_keyboard' => [
            [['text' => "📝 Ro'yxatdan o'tish", 'callback_data' => 'register']],
            [['text' => '🔙 Orqaga', 'callback_data' => 'back_main']],
        ]];
        $this->sendMessage($chatId, $text, null, $keyboard);
    }

    // =====================
    // JADVAL
    // =====================
    private function sendSchedule($chatId)
    {
        $schedules = DB::table('schedules')->where('is_active', true)->get();
        $text = "📅 *Dars jadvali:*";
        foreach ($schedules as $s) {
            $text .= "🕐 *{$s->time_slot}* — {$s->description}";
        }
        $text .= "📆 Darslar: *Dushanba - Shanba*";

        $keyboard = ['inline_keyboard' => [
            [['text' => "📝 Ro'yxatdan o'tish", 'callback_data' => 'register']],
            [['text' => '🔙 Orqaga', 'callback_data' => 'back_main']],
        ]];
        $this->sendMessage($chatId, $text, null, $keyboard);
    }

    // =====================
    // RO'YXATDAN O'TISH
    // =====================
    private function sendRegistration($chatId)
    {
        cache()->put("reg_{$chatId}", ['step' => 'name'], now()->addMinutes(30));
        $this->sendMessage($chatId, "📝 *Ro'yxatdan o'tish*👤 Ismingizni kiriting:");
    }

    private function handleRegistration($chatId, $text, $message)
    {
        $session = cache()->get("reg_{$chatId}");

        if (!$session) {
            if ($text) {
                $this->sendMessage($chatId, "❓ Tushunmadim. Menyudan tanlang:", $this->mainKeyboard());
            }
            return;
        }

        switch ($session['step']) {
            case 'name':
                if (!$text) return;
                cache()->put("reg_{$chatId}", ['step' => 'phone', 'name' => $text], now()->addMinutes(30));
                $keyboard = [
                    'keyboard' => [[['text' => '📱 Raqamni yuborish', 'request_contact' => true]]],
                    'resize_keyboard' => true,
                    'one_time_keyboard' => true
                ];
                $this->sendMessage($chatId, "📱 Telefon raqamingizni yuboring:", null, $keyboard);
                break;

            case 'phone':
                $phone = $message['contact']['phone_number'] ?? $text;
                $data  = cache()->get("reg_{$chatId}");
                $data['phone'] = $phone;
                $data['step']  = 'course';
                cache()->put("reg_{$chatId}", $data, now()->addMinutes(30));

                $courses = DB::table('courses')->where('is_active', true)->get();
                $buttons = [];
                $row = [];
                foreach ($courses as $course) {
                    $row[] = ['text' => $course->emoji . ' ' . $course->name, 'callback_data' => 'reg_course_' . $course->id];
                    if (count($row) == 2) { $buttons[] = $row; $row = []; }
                }
                if ($row) $buttons[] = $row;
                $this->sendMessage($chatId, "📚 Qaysi kursga yozilmoqchisiz?", null, ['inline_keyboard' => $buttons]);
                break;
        }
    }

    // =====================
    // ALOQA
    // =====================
    private function sendContact($chatId)
    {
        $text  = "📞 *Aloqa ma'lumotlari:*";
        $text .= "📱 Tel: +998 90 123 45 67";
        $text .= "💬 Telegram: education_admin";
        $text .= "📍 Manzil: Andijon sh";
        $text .= "🕐 Ish vaqti: 09:00 - 20:00";

        $keyboard = ['inline_keyboard' => [
            [['text' => "💬 Admin bilan bog'lanish", 'url' => 'https://t.me/education_admin']],
            [['text' => '🔙 Orqaga', 'callback_data' => 'back_main']],
        ]];
        $this->sendMessage($chatId, $text, null, $keyboard);
    }

    // =====================
    // YORDAM
    // =====================
    private function sendHelp($chatId)
    {
        $text  = "❓ *Yordam:*";
        $text .= "📚 Kurslar — kurslar ro'yxati";
        $text .= "💰 Narxlar — kurs narxlari";
        $text .= "📅 Jadval — dars jadvali";
        $text .= "📝 Ro'yxatdan o'tish — ariza topshirish";
        $text .= "📞 Aloqa — bog'lanish";
        $text .= "Savollar uchun: @smartcode_admin";
        $this->sendMessage($chatId, $text, $this->mainKeyboard());
    }

    // =====================
    // CALLBACK HANDLER
    // =====================
    private function handleCallback($callback)
    {
        $chatId    = $callback['message']['chat']['id'];
        $data      = $callback['data'];
        $firstName = $callback['from']['first_name'] ?? '';

        $this->answerCallback($callback['id']);

        if ($data === 'back_main') {
            $this->sendWelcome($chatId, $firstName);

        } elseif ($data === 'back_courses') {
            $this->sendCourses($chatId);

        } elseif ($data === 'register') {
            $this->sendRegistration($chatId);

        } elseif (str_starts_with($data, 'course_')) {
            $id     = str_replace('course_', '', $data);
            $course = DB::table('courses')->find($id);
            if ($course) {
                $text  = "*{$course->emoji} {$course->name}*";
                $text .= "📝 {$course->description}";
                $text .= "⏱ Muddat: {$course->duration}";
                $text .= "💰 Narx: {$course->price} so'm/oy";
                $keyboard = ['inline_keyboard' => [
                    [['text' => "📝 Ro'yxatdan o'tish", 'callback_data' => 'register']],
                    [['text' => '🔙 Orqaga', 'callback_data' => 'back_courses']],
                ]];
                $this->sendMessage($chatId, $text, null, $keyboard);
            }

        } elseif (str_starts_with($data, 'reg_course_')) {
            $courseId = str_replace('reg_course_', '', $data);
            $course   = DB::table('courses')->find($courseId);
            $session  = cache()->get("reg_{$chatId}");

            if ($session && $course) {
                DB::table('registrations')->insert([
                    'telegram_id' => $chatId,
                    'name'        => $session['name'],
                    'phone'       => $session['phone'],
                    'course'      => $course->name,
                    'status'      => 'new',
                    'created_at'  => now(),
                    'updated_at'  => now(),
                ]);
                cache()->forget("reg_{$chatId}");

                $text  = "✅ *Ro'yxatdan o'tdingiz!*";
                $text .= "👤 Ism: {$session['name']}";
                $text .= "📱 Tel: {$session['phone']}";
                $text .= "📚 Kurs: {$course->name}";
                $text .= "📞 Tez orada admin siz bilan bog'lanadi!";
                $this->sendMessage($chatId, $text, $this->mainKeyboard());

                // Adminga xabar
                $adminId = env('TELEGRAM_ADMIN_ID');
                if ($adminId) {
                    $adminText  = "🔔 *Yangi ariza!*";
                    $adminText .= "👤 Ism: {$session['name']}";
                    $adminText .= "📱 Tel: {$session['phone']}";
                    $adminText .= "📚 Kurs: {$course->name}";
                    $this->sendMessage($adminId, $adminText);
                }
            }
        }
    }

    // =====================
    // SAVE USER
    // =====================
    private function saveUser($message)
    {
        DB::table('bot_users')->updateOrInsert(
            ['telegram_id' => $message['from']['id']],
            [
                'first_name' => $message['from']['first_name'] ?? null,
                'last_name'  => $message['from']['last_name'] ?? null,
                'username'   => $message['from']['username'] ?? null,
                'phone'   => $message['from']['phone'] ?? null,
                'updated_at' => now(),
                'created_at' => now(),
            ]
        );
    }

    // =====================
    // SAVE MESSAGE
    // =====================
    private function saveMessage($chatId, $text)
    {
        DB::table('bot_messages')->insert([
            'telegram_id' => $chatId,
            'message'     => $text,
            'created_at'  => now(),
            'updated_at'  => now(),
        ]);
    }

    // =====================
    // MAIN KEYBOARD
    // =====================
    private function mainKeyboard()
    {
        return [
            'keyboard' => [
                [['text' => '📚 Kurslar'],          ['text' => '💰 Narxlar']],
                [['text' => '📅 Jadval'],            ['text' => "📝 Ro'yxatdan o'tish"]],
                [['text' => '📞 Aloqa'],             ['text' => '❓ Yordam']],
            ],
            'resize_keyboard' => true,
        ];
    }

    // =====================
    // SEND MESSAGE
    // =====================
    private function sendMessage($chatId, $text, $replyMarkup = null, $inlineMarkup = null)
    {
        $params = [
            'chat_id'    => $chatId,
            'text'       => $text,
            'parse_mode' => 'Markdown',
        ];
        if ($replyMarkup)  $params['reply_markup'] = json_encode($replyMarkup);
        if ($inlineMarkup) $params['reply_markup'] = json_encode($inlineMarkup);

        Http::post("{$this->apiUrl}/sendMessage", $params);
    }

    private function answerCallback($callbackId)
    {
        Http::post("{$this->apiUrl}/answerCallbackQuery", [
            'callback_query_id' => $callbackId,
        ]);
    }
}
